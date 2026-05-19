@extends('layouts.app')

@section('title', 'الأرباح والخسائر')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-chart-line text-purple-600 ml-2"></i>
                تقرير الأرباح والخسائر
            </h2>
            <p class="text-gray-500 mt-1">تحليل شامل للأرباح والخسائر</p>
        </div>
        <button onclick="window.print()" 
                class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
            <i class="fas fa-print ml-2"></i>
            طباعة التقرير
        </button>
    </div>
    
    <!-- بطاقات الأرباح الرئيسية -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
            <p class="text-green-100 text-sm">💰 إجمالي المبيعات</p>
            <p class="text-2xl font-bold">{{ number_format($totalSales) }} ريال</p>
        </div>
        
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
            <p class="text-red-100 text-sm">📦 تكلفة البضاعة المباعة</p>
            <p class="text-2xl font-bold">{{ number_format($costOfGoodsSold) }} ريال</p>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white">
            <p class="text-purple-100 text-sm">📈 صافي الربح</p>
            <p class="text-2xl font-bold {{ $netProfit >= 0 ? 'text-green-300' : 'text-red-300' }}">
                {{ number_format($netProfit) }} ريال
            </p>
        </div>
        
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white">
            <p class="text-yellow-100 text-sm">💰 المديونية المستحقة</p>
            <p class="text-2xl font-bold">{{ number_format($totalDebt) }} ريال</p>
        </div>
    </div>
    
    <!-- المبيعات حسب الفترات -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">📅 المبيعات اليومية</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($todaySales) }} ريال</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">📅 المبيعات الشهرية</p>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($monthlySales) }} ريال</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">📅 المبيعات السنوية</p>
            <p class="text-2xl font-bold text-purple-600">{{ number_format($yearlySales) }} ريال</p>
        </div>
    </div>
    
    <!-- جدول تفصيلي للمبيعات مع الأرباح -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-purple-50 px-5 py-3 border-b border-purple-200">
            <h3 class="font-bold text-purple-700">
                <i class="fas fa-chart-line ml-2"></i> تفاصيل الأرباح حسب الفواتير
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">رقم الفاتورة</th>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">البقالة</th>
                        <th class="px-4 py-3">الكرت</th>
                        <th class="px-4 py-3">الكمية</th>
                        <th class="px-4 py-3">سعر البيع</th>
                        <th class="px-4 py-3">تكلفة الشراء</th>
                        <th class="px-4 py-3">الربح</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($salesDetails as $index => $sale)
                        @php
                            $cost = $sale->cardType->purchase_price * $sale->quantity;
                            $profit = $sale->total_amount - $cost;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $sale->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $sale->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $sale->distributor->name }}</td>
                            <td class="px-4 py-3">{{ $sale->cardType->name }}</td>
                            <td class="px-4 py-3">{{ number_format($sale->quantity) }}</td>
                            <td class="px-4 py-3 text-green-600">{{ number_format($sale->total_amount) }} ريال</td>
                            <td class="px-4 py-3 text-orange-600">{{ number_format($cost) }} ريال</td>
                            <td class="px-4 py-3 font-bold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($profit) }} ريال
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                                لا توجد مبيعات حتى الآن
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="8" class="px-4 py-3 text-left">إجمالي الأرباح:</td>
                        <td class="px-4 py-3 text-green-600">{{ number_format($totalProfit) }} ريال</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .btn-touch, button {
        display: none !important;
    }
}
</style>
@endsection