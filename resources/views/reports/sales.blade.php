@extends('layouts.app')

@section('title', 'تقرير المبيعات')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-chart-line text-blue-600 ml-2"></i>
            تقرير المبيعات
        </h2>
        <p class="text-gray-500 mt-1">تحليل وإحصائيات المبيعات</p>
    </div>
    
    <!-- بطاقات إحصائيات سريعة -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
            <p class="text-blue-100 text-sm">📊 عدد الفواتير</p>
            <p class="text-2xl font-bold">{{ number_format($totalSales) }}</p>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
            <p class="text-green-100 text-sm">🎫 إجمالي الكمية</p>
            <p class="text-2xl font-bold">{{ number_format($totalQuantity) }} كرت</p>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white">
            <p class="text-purple-100 text-sm">💰 إجمالي المبيعات</p>
            <p class="text-2xl font-bold">{{ number_format($totalAmount) }} ريال</p>
        </div>
        
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl p-4 text-white">
            <p class="text-orange-100 text-sm">📈 متوسط الفاتورة</p>
            <p class="text-2xl font-bold">{{ number_format($averageAmount) }} ريال</p>
        </div>
    </div>
    
    <!-- رسم بياني للمبيعات اليومية -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
            <h3 class="font-bold text-gray-700">
                <i class="fas fa-chart-line ml-2"></i> المبيعات اليومية (آخر 7 أيام)
            </h3>
        </div>
        <div class="p-4">
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
    
    <!-- أفضل البقالات وأنواع الكروت -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- أفضل البقالات -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-green-50 px-5 py-3 border-b border-green-200">
                <h3 class="font-bold text-green-700">
                    <i class="fas fa-trophy ml-2"></i> أفضل البقالات مبيعاً
                </h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($topDistributors as $index => $dist)
                    <div class="px-5 py-3 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl {{ $index == 0 ? 'text-yellow-500' : ($index == 1 ? 'text-gray-400' : ($index == 2 ? 'text-orange-500' : 'text-gray-500')) }}">
                                {{ $index == 0 ? '🥇' : ($index == 1 ? '🥈' : ($index == 2 ? '🥉' : '📌')) }}
                            </span>
                            <span class="font-medium">{{ $dist->distributor->name }}</span>
                        </div>
                        <span class="font-bold text-green-600">{{ number_format($dist->total) }} ريال</span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-gray-500">
                        لا توجد بيانات كافية
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- أفضل أنواع الكروت -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-purple-50 px-5 py-3 border-b border-purple-200">
                <h3 class="font-bold text-purple-700">
                    <i class="fas fa-fire ml-2"></i> أفضل أنواع الكروت مبيعاً
                </h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($topCards as $index => $card)
                    <div class="px-5 py-3 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">{{ $index == 0 ? '🔥' : ($index == 1 ? '⭐' : '📦') }}</span>
                            <span class="font-medium">{{ $card->cardType->name }}</span>
                        </div>
                        <span class="font-bold text-purple-600">{{ number_format($card->total_quantity) }} كرت</span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-gray-500">
                        لا توجد بيانات كافية
                    </div>
                @endforelse
            </div>
        </div>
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
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex-1">
                    <i class="fas fa-search ml-2"></i>
                    بحث
                </button>
                <a href="{{ route('reports.sales') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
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
                            <td class="px-4 py-3 font-mono text-xs">{{ $sale->invoice_number }}</td>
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
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-left">الإجمالي:</td>
                        <td class="px-4 py-3">{{ number_format($totalQuantity) }}</td>
                        <td class="px-4 py-3"></td>
                        <td class="px-4 py-3 text-green-600">{{ number_format($totalAmount) }} ريال</td>
                        <td class="px-4 py-3"></td>
                    </tr>
                </tfoot>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // الرسم البياني للمبيعات اليومية
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('salesChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            const dailySales = @json($dailySales);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: Object.keys(dailySales),
                    datasets: [{
                        label: 'المبيعات (ريال)',
                        data: Object.values(dailySales),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' ريال';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush

<style>
@media print {
    .btn-touch, form, .no-print, .gap-3 a, button {
        display: none !important;
    }
    canvas {
        max-width: 100%;
    }
}
</style>