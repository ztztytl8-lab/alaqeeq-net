<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Payment;
use App\Models\CardType;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // الصفحة الرئيسية للتقارير
    public function index()
    {
        return view('reports.index');
    }

    // تقرير المديونية
    public function debts(Request $request)
    {
        $query = Distributor::orderBy('debt', 'desc');
        
        // فلترة حسب البقالة
        $selectedDistributor = null;
        if ($request->distributor_id) {
            $query->where('id', $request->distributor_id);
            $selectedDistributor = Distributor::find($request->distributor_id);
        } else {
            $query->where('debt', '>', 0);
        }
        
        $distributors = $query->get();
        $totalDebt = $distributors->sum('debt');
        $totalDistributors = Distributor::count();
        $debtorsCount = $distributors->count();
        
        // جميع البقالات للفلترة
        $allDistributors = Distributor::orderBy('name')->get();
        
        $selectedDistributorName = $selectedDistributor ? $selectedDistributor->name : null;
        
        return view('reports.debts', compact(
            'distributors', 
            'totalDebt', 
            'totalDistributors', 
            'debtorsCount',
            'allDistributors',
            'selectedDistributorName'
        ));
    }

    // طباعة تقرير المديونية (يدعم الكل أو بقالة محددة)
    public function printDebts(Request $request)
    {
        $type = $request->type ?? 'all';
        
        if ($type == 'single' && $request->distributor_id) {
            // طباعة بقالة محددة
            $distributors = Distributor::where('id', $request->distributor_id)->get();
            $title = 'تقرير مديونية - ' . ($distributors->first()->name ?? '');
            $isSingle = true;
        } else {
            // طباعة جميع البقالات المدينين
            $distributors = Distributor::where('debt', '>', 0)->orderBy('debt', 'desc')->get();
            $title = 'تقرير المديونية - جميع البقالات';
            $isSingle = false;
        }
        
        $totalDebt = $distributors->sum('debt');
        $printDate = now()->format('Y-m-d H:i:s');
        
        return view('reports.print-debts', compact('distributors', 'totalDebt', 'title', 'printDate', 'isSingle'));
    }

    // تقرير المدفوعات
    public function payments(Request $request)
    {
        $query = Payment::with('distributor')->orderBy('created_at', 'desc');
        
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->distributor_id) {
            $query->where('distributor_id', $request->distributor_id);
        }
        
        $payments = $query->paginate(20);
        $totalAmount = $query->sum('amount');
        
        $distributors = Distributor::orderBy('name')->get();
        
        return view('reports.payments', compact('payments', 'totalAmount', 'distributors'));
    }

    // تقرير المبيعات (كامل مع الإحصائيات)
    public function sales(Request $request)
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
        
        // جلب المبيعات مع التقسيم
        $sales = $query->paginate(20);
        
        // إحصائيات عامة
        $totalSales = $query->count();
        $totalQuantity = $query->sum('quantity');
        $totalAmount = $query->sum('total_amount');
        $averageAmount = $totalSales > 0 ? $totalAmount / $totalSales : 0;
        
        // إحصائيات المبيعات اليومية (لآخر 7 أيام)
        $dailySales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dailySales[$date] = Sale::whereDate('created_at', $date)->sum('total_amount');
        }
        
        // أفضل البقالات مبيعاً
        $topDistributors = Sale::select('distributor_id', DB::raw('SUM(total_amount) as total'))
            ->with('distributor')
            ->groupBy('distributor_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        // أفضل أنواع الكروت مبيعاً
        $topCards = Sale::select('card_type_id', DB::raw('SUM(quantity) as total_quantity'))
            ->with('cardType')
            ->groupBy('card_type_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();
        
        $distributors = Distributor::orderBy('name')->get();
        $cardTypes = CardType::orderBy('name')->get();
        
        return view('reports.sales', compact(
            'sales', 
            'totalSales', 
            'totalQuantity', 
            'totalAmount', 
            'averageAmount',
            'dailySales',
            'topDistributors',
            'topCards',
            'distributors', 
            'cardTypes'
        ));
    }

    // تقرير الأرباح والخسائر
    public function profits(Request $request)
    {
        // إحصائيات الأرباح
        $totalSales = Sale::sum('total_amount');
        $totalPayments = Payment::sum('amount');
        $totalDebt = Distributor::sum('debt');
        
        // تكلفة الكروت المباعة
        $costOfGoodsSold = 0;
        $sales = Sale::with('cardType')->get();
        foreach ($sales as $sale) {
            $costOfGoodsSold += $sale->cardType->purchase_price * $sale->quantity;
        }
        
        // صافي الربح
        $netProfit = $totalSales - $costOfGoodsSold;
        
        // المبيعات اليومية
        $todaySales = Sale::whereDate('created_at', today())->sum('total_amount');
        
        // المبيعات الشهرية
        $monthlySales = Sale::whereMonth('created_at', now()->month)->sum('total_amount');
        
        // المبيعات السنوية
        $yearlySales = Sale::whereYear('created_at', now()->year)->sum('total_amount');
        
        // تفاصيل المبيعات للجدول
        $salesDetails = Sale::with(['distributor', 'cardType'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
        
        $totalProfit = 0;
        foreach ($salesDetails as $sale) {
            $totalProfit += $sale->total_amount - ($sale->cardType->purchase_price * $sale->quantity);
        }
        
        return view('reports.profits', compact(
            'totalSales',
            'totalPayments',
            'totalDebt',
            'costOfGoodsSold',
            'netProfit',
            'todaySales',
            'monthlySales',
            'yearlySales',
            'salesDetails',
            'totalProfit'
        ));
    }

    // طباعة إيصال دفعة PDF
    public function printPaymentReceipt($id)
    {
        $payment = Payment::with('distributor')->findOrFail($id);
        return view('reports.print-payment-receipt', compact('payment'));
    }
}