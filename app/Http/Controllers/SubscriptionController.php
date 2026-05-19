<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\SubscriptionPlan;
use App\Models\CustomerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    // عرض صفحة بيع اشتراك جديد
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('days')->get();
        return view('subscriptions.create', compact('customers', 'plans'));
    }

    // حفظ اشتراك جديد
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|in:cash,transfer,balance',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $customer = Customer::findOrFail($request->customer_id);
            $plan = SubscriptionPlan::findOrFail($request->plan_id);

            // حساب تواريخ الاشتراك
            $startDate = now();
            $endDate = now()->addDays($plan->days);

            // التحقق من الرصيد إذا كان الدفع من الرصيد
            if ($request->payment_method == 'balance' && $customer->balance < $plan->price) {
                return back()->with('error', '⚠️ رصيد العميل غير كافٍ');
            }

            // إنشاء الاشتراك
            $subscription = CustomerSubscription::create([
                'customer_id' => $customer->id,
                'subscription_plan_id' => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'paid_amount' => $plan->price,
                'payment_method' => $request->payment_method,
                'status' => 'active',
                'invoice_number' => CustomerSubscription::generateInvoiceNumber(),
                'notes' => $request->notes,
            ]);

            // خصم من الرصيد إذا كان الدفع من الرصيد
            if ($request->payment_method == 'balance') {
                $customer->balance -= $plan->price;
                $customer->save();
            }

            DB::commit();

            return redirect()->route('subscriptions.receipt', $subscription->id)
                ->with('success', '✅ تم بيع اشتراك ' . $plan->name . ' للعميل ' . $customer->name . ' بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    // عرض إيصال الاشتراك
    public function receipt($id)
    {
        $subscription = CustomerSubscription::with(['customer', 'plan'])->findOrFail($id);
        return view('subscriptions.receipt', compact('subscription'));
    }

    // عرض قائمة العملاء
    public function customers()
    {
        $customers = Customer::orderBy('name')->get();
        return view('subscriptions.customers', compact('customers'));
    }

    // عرض صفحة إضافة عميل جديد
    public function createCustomer()
    {
        return view('subscriptions.create-customer');
    }

    // إضافة عميل جديد
    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone',
            'address' => 'nullable|string',
            'router_mac' => 'nullable|string',
            'identity_number' => 'nullable|string',
            'ip_address' => 'nullable|string',
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'router_mac' => $request->router_mac,
            'identity_number' => $request->identity_number,
            'ip_address' => $request->ip_address,
            'balance' => 0,
            'is_active' => true,
        ]);

        return redirect()->route('subscriptions.customers')
            ->with('success', '✅ تم إضافة العميل ' . $customer->name . ' بنجاح');
    }

    // عرض صفحة تعديل عميل
    public function editCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        return view('subscriptions.edit-customer', compact('customer'));
    }

    // تحديث بيانات عميل
    public function updateCustomer(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone,' . $id,
            'address' => 'nullable|string',
            'router_mac' => 'nullable|string',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('subscriptions.customers')
            ->with('success', '✅ تم تحديث بيانات العميل ' . $customer->name . ' بنجاح');
    }

    // حذف عميل
    public function deleteCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        $name = $customer->name;
        
        // التحقق من وجود اشتراكات نشطة
        $hasActiveSubscription = CustomerSubscription::where('customer_id', $id)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->exists();
        
        if ($hasActiveSubscription) {
            return redirect()->route('subscriptions.customers')
                ->with('error', '⚠️ لا يمكن حذف العميل ' . $name . '因为他 لديه اشتراكات نشطة');
        }
        
        $customer->delete();
        
        return redirect()->route('subscriptions.customers')
            ->with('success', '✅ تم حذف العميل ' . $name . ' بنجاح');
    }

    // تقرير الاشتراكات
    public function report(Request $request)
    {
        $query = CustomerSubscription::with(['customer', 'plan'])->orderBy('created_at', 'desc');

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->plan_id) {
            $query->where('subscription_plan_id', $request->plan_id);
        }

        $subscriptions = $query->paginate(20);
        $totalAmount = $query->sum('paid_amount');
        $totalCount = $query->count();

        $customers = Customer::orderBy('name')->get();
        $plans = SubscriptionPlan::orderBy('name')->get();

        return view('subscriptions.report', compact('subscriptions', 'totalAmount', 'totalCount', 'customers', 'plans'));
    }

    // العملاء المنتهية اشتراكاتهم
    public function expired()
    {
        $expiredSubscriptions = CustomerSubscription::with(['customer', 'plan'])
            ->where('status', 'active')
            ->where('end_date', '<', now())
            ->get();

        return view('subscriptions.expired', compact('expiredSubscriptions'));
    }

    // تجديد اشتراك
    public function renew($id)
    {
        $oldSubscription = CustomerSubscription::with(['customer', 'plan'])->findOrFail($id);
        
        // إنشاء اشتراك جديد
        $startDate = now();
        $endDate = now()->addDays($oldSubscription->plan->days);
        
        $newSubscription = CustomerSubscription::create([
            'customer_id' => $oldSubscription->customer_id,
            'subscription_plan_id' => $oldSubscription->subscription_plan_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'paid_amount' => $oldSubscription->plan->price,
            'payment_method' => 'cash',
            'status' => 'active',
            'invoice_number' => CustomerSubscription::generateInvoiceNumber(),
            'notes' => 'تم التجديد تلقائياً',
        ]);
        
        // تحديث الاشتراك القديم إلى منتهي
        $oldSubscription->status = 'expired';
        $oldSubscription->save();
        
        return redirect()->route('subscriptions.receipt', $newSubscription->id)
            ->with('success', '✅ تم تجديد اشتراك ' . $oldSubscription->customer->name . ' بنجاح');
    }
}