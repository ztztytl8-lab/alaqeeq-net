<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // عرض صفحة تسديد دفعة
    public function create()
    {
        $distributors = Distributor::orderBy('name')->get();
        return view('payments.create', compact('distributors'));
    }

    // تسجيل دفعة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required|exists:distributors,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $distributor = Distributor::findOrFail($request->distributor_id);
            
            // التأكد من أن المبلغ المدفوع لا يتجاوز المديونية
            if ($request->amount > $distributor->debt) {
                return back()->with('error', '⚠️ المبلغ المدفوع (' . number_format($request->amount) . ' ريال) يتجاوز المديونية (' . number_format($distributor->debt) . ' ريال)');
            }

            // حساب المديونية المتبقية
            $remainingDebt = $distributor->debt - $request->amount;
            
            // إنشاء سجل الدفعة
            $payment = Payment::create([
                'distributor_id' => $distributor->id,
                'amount' => $request->amount,
                'remaining_debt' => $remainingDebt,
                'payment_method' => $request->payment_method,
                'receipt_number' => Payment::generateReceiptNumber(),
                'notes' => $request->notes,
            ]);

            // تحديث مديونية البقالة
            $distributor->debt = $remainingDebt;
            $distributor->save();
            
            DB::commit();

            return redirect()->route('payments.receipt', $payment->id)
                ->with('success', '✅ تم تسجيل دفعة بقيمة ' . number_format($request->amount) . ' ريال بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    // عرض إيصال الدفعة
    public function receipt($id)
    {
        $payment = Payment::with('distributor')->findOrFail($id);
        return view('payments.receipt', compact('payment'));
    }

    // طباعة الإيصال
    public function print($id)
    {
        $payment = Payment::with('distributor')->findOrFail($id);
        return view('payments.print', compact('payment'));
    }

    // عرض سجل المدفوعات
    public function index()
    {
        $payments = Payment::with('distributor')->orderBy('created_at', 'desc')->paginate(20);
        return view('payments.index', compact('payments'));
    }

    // عرض مديونية البقالات
    public function debts()
    {
        $distributors = Distributor::where('debt', '>', 0)->orderBy('debt', 'desc')->get();
        $totalDebt = $distributors->sum('debt');
        return view('payments.debts', compact('distributors', 'totalDebt'));
    }
}