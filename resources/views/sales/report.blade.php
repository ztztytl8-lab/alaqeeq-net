@extends('layouts.app')

@section('title', 'تقرير المبيعات')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-chart-line text-blue-600 ml-2"></i>
                تقرير المبيعات
            </h2>
            <p class="text-gray-500 mt-1">عرض سجل المبيعات والإحصائيات</p>
        </div>
        <button onclick="window.print()" 
                class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
            <i class="fas fa-print ml-2"></i>
            طباعة التقرير
        </button>
    </div>
    
    <!-- فلترة -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-gray-700 text-sm mb-1">من تاريخ</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-gray-700 text-sm mb-1">إلى تاريخ</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-gray-700 text-sm mb-1">البقالة</label>
                <select name="distributor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">الكل</option>
                    @foreach($distributors as $distributor)
                        <option value="{{ $distributor->id }}" {{ request('distributor_id') == $distributor->id ? 'selected' : '' }}>
                            {{ $distributor->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 text-sm mb-1">نوع الكرت</label>
                <select name="card_type_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">الكل</option>
                    @foreach($cardTypes as $card)
                        <option value="{{ $card->id }}" {{ request('card_type_id') == $card->id ? 'selected' : '' }}>
                            {{ $card->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg w-full">
                    <i class="fas fa-search ml-2"></i>
                    بحث
                </button>
            </div>
        </form>
    </div>
    
    <!-- بطاقات إحصائيات -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">عدد الفواتير</p>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($totalSales) }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">إجمالي الكمية المباعة</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($totalQuantity) }} كرت</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">إجمالي المبيعات</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($totalAmount) }} ريال</p>
        </div>
    </div>
    
    <!-- جدول المبيعات -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">رقم الفاتورة</th>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">البقالة</th>
                        <th class="px-4 py-3">نوع الكرت</th>
                        <th class="px-4 py-3">الكمية</th>
                        <th class="px-4 py-3">سعر الوحدة</th>
                        <th class="px-4 py-3">الإجمالي</th>
                        <th class="px-4 py-3">إيصال</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sales as $index => $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $sales->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-mono text-sm">{{ $sale->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $sale->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $sale->distributor->name }}</td>
                            <td class="px-4 py-3">{{ $sale->cardType->name }}</td>
                            <td class="px-4 py-3">{{ number_format($sale->quantity) }}</td>
                            <td class="px-4 py-3">{{ number_format($sale->unit_price) }} ريال</td>
                            <td class="px-4 py-3 text-green-600 font-bold">{{ number_format($sale->total_amount) }} ريال</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('sales.print', $sale->id) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                                لا توجد مبيعات في هذه الفترة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($sales->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection