<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\CardType;
use App\Models\Sale;
use App\Models\DistributorCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // عرض صفحة تسجيل بيع
    public function create()
    {
        $distributors = Distributor::orderBy('name')->get();
        $cardTypes = CardType::where('stock', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('distributors', 'cardTypes'));
    }

    // تسجيل بيع جديد
    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required|exists:distributors,id',
            'card_type_id' => 'required|exists:card_types,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $distributor = Distributor::findOrFail($request->distributor_id);
            $cardType = CardType::findOrFail($request->card_type_id);
            
            // التحقق من رصيد البقالة من هذا الكرت
            $distributorCard = DistributorCard::where('distributor_id', $distributor->id)
                ->where('card_type_id', $cardType->id)
                ->first();
            
            if (!$distributorCard || $distributorCard->stock < $request->quantity) {
                return back()->with('error', '⚠️ رصيد البقالة من كرت ' . $cardType->name . ' غير كافٍ');
            }
            
            // حساب المبلغ الإجمالي
            $totalAmount = $cardType->selling_price * $request->quantity;
            
            // إنشاء سجل البيع
            $sale = Sale::create([
                'distributor_id' => $distributor->id,
                'card_type_id' => $cardType->id,
                'quantity' => $request->quantity,
                'unit_price' => $cardType->selling_price,
                'total_amount' => $totalAmount,
                'invoice_number' => Sale::generateInvoiceNumber(),
                'notes' => $request->notes,
            ]);
            
            // خصم من رصيد البقالة
            $distributorCard->stock -= $request->quantity;
            $distributorCard->save();
            
            // إضافة المبلغ إلى مديونية البقالة (إذا كان آجلاً)
            // سنضيف هذا لاحقاً عند إضافة نظام الدفع الآجل
            
            DB::commit();
            
            return redirect()->route('sales.receipt', $sale->id)
                ->with('success', '✅ تم تسجيل بيع ' . $request->quantity . ' كرت من نوع ' . $cardType->name . ' بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    // عرض إيصال البيع
    public function receipt($id)
    {
        $sale = Sale::with(['distributor', 'cardType'])->findOrFail($id);
        return view('sales.receipt', compact('sale'));
    }

    // طباعة إيصال البيع
    public function print($id)
    {
        $sale = Sale::with(['distributor', 'cardType'])->findOrFail($id);
        return view('sales.print', compact('sale'));
    }

    // تقرير المبيعات
    public function report(Request $request)
    {
        $query = Sale::with(['distributor', 'cardType'])->orderBy('created_at', 'desc');
        
        // فلترة حسب التاريخ
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // فلترة حسب البقالة
        if ($request->distributor_id) {
            $query->where('distributor_id', $request->distributor_id);
        }
        
        // فلترة حسب نوع الكرت
        if ($request->card_type_id) {
            $query->where('card_type_id', $request->card_type_id);
        }
        
        $sales = $query->paginate(20);
        
        // إحصائيات
        $totalSales = $query->count();
        $totalQuantity = $query->sum('quantity');
        $totalAmount = $query->sum('total_amount');
        
        $distributors = Distributor::orderBy('name')->get();
        $cardTypes = CardType::orderBy('name')->get();
        
        return view('sales.report', compact('sales', 'totalSales', 'totalQuantity', 'totalAmount', 'distributors', 'cardTypes'));
    }
}