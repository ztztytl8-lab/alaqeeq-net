@extends('layouts.app')

@section('title', 'إحصائيات البقالات')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-chart-pie text-pink-600 ml-2"></i>
                إحصائيات البقالات
            </h2>
            <p class="text-gray-500 mt-1">عرض عدد الكروت الموزعة، المباعة، والمتبقية لدى كل بقالة</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                <i class="fas fa-print ml-2"></i>
                طباعة التقرير
            </button>
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                <i class="fas fa-arrow-right ml-2"></i>
                العودة
            </a>
        </div>
    </div>
    
    <!-- بطاقات إجمالي الإحصائيات -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
            <p class="text-blue-100 text-sm">📦 إجمالي الموزعة</p>
            <p class="text-2xl font-bold">{{ number_format($totalDistributed) }}</p>
            <p class="text-xs text-blue-200">كرت</p>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
            <p class="text-green-100 text-sm">💰 إجمالي المباعة</p>
            <p class="text-2xl font-bold">{{ number_format($totalSold) }}</p>
            <p class="text-xs text-green-200">كرت</p>
        </div>
        
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl p-4 text-white">
            <p class="text-orange-100 text-sm">📊 المتبقي</p>
            <p class="text-2xl font-bold">{{ number_format($totalRemaining) }}</p>
            <p class="text-xs text-orange-200">كرت</p>
        </div>
        
        <div class="bg-gradient-to-r from-gray-500 to-gray-600 rounded-xl p-4 text-white">
            <p class="text-gray-100 text-sm">🔄 المرتجع</p>
            <p class="text-2xl font-bold">{{ number_format($totalReturned) }}</p>
            <p class="text-xs text-gray-200">كرت</p>
        </div>
        
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
            <p class="text-red-100 text-sm">💰 إجمالي المديونية</p>
            <p class="text-2xl font-bold">{{ number_format($totalDebt) }} ريال</p>
            <p class="text-xs text-red-200">غير مسدد</p>
        </div>
    </div>
    
    <!-- جدول الإحصائيات -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-pink-50 px-5 py-3 border-b border-pink-200">
            <h3 class="font-bold text-pink-700">
                <i class="fas fa-chart-line ml-2"></i> تفاصيل إحصائيات البقالات
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">اسم البقالة</th>
                        <th class="px-4 py-3">المنطقة</th>
                        <th class="px-4 py-3">رقم الجوال</th>
                        <th class="px-4 py-3">📦 أخذت</th>
                        <th class="px-4 py-3">💰 باعت</th>
                        <th class="px-4 py-3">📊 المتبقي</th>
                        <th class="px-4 py-3">🔄 مرتجع</th>
                        <th class="px-4 py-3">المديونية</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($stats as $index => $stat)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $stat['name'] }}</td>
                            <td class="px-4 py-3">{{ $stat['area'] }}</td>
                            <td class="px-4 py-3">{{ $stat['phone'] }}</td>
                            <td class="px-4 py-3 text-blue-600 font-bold">{{ number_format($stat['distributed']) }}</td>
                            <td class="px-4 py-3 text-green-600 font-bold">{{ number_format($stat['sold']) }}</td>
                            <td class="px-4 py-3">
                                <span class="font-bold {{ $stat['remaining'] < 0 ? 'text-red-600' : 'text-orange-600' }}">
                                    {{ number_format($stat['remaining']) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ number_format($stat['returned']) }}</td>
                            <td class="px-4 py-3">
                                @if($stat['debt'] > 0)
                                    <span class="text-red-600 font-bold">{{ number_format($stat['debt']) }} ريال</span>
                                @else
                                    <span class="text-green-600">0 ريال</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('distribution.create') }}?distributor={{ $stat['id'] }}" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs">
                                        <i class="fas fa-truck"></i> توزيع
                                    </a>
                                    <a href="{{ route('sales.create') }}?distributor={{ $stat['id'] }}" 
                                       class="bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded text-xs">
                                        <i class="fas fa-shopping-cart"></i> بيع
                                    </a>
                                    <a href="{{ route('payments.create') }}?distributor={{ $stat['id'] }}" 
                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-2 py-1 rounded text-xs">
                                        <i class="fas fa-money-bill"></i> سداد
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-store-slash text-4xl mb-2 block"></i>
                                لا توجد بقالات. أضف بقالة أولاً
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-left">الإجمالي:</td>
                        <td class="px-4 py-3 text-blue-600">{{ number_format($totalDistributed) }}</td>
                        <td class="px-4 py-3 text-green-600">{{ number_format($totalSold) }}</td>
                        <td class="px-4 py-3 text-orange-600">{{ number_format($totalRemaining) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ number_format($totalReturned) }}</td>
                        <td class="px-4 py-3 text-red-600">{{ number_format($totalDebt) }} ريال</td>
                        <td class="px-4 py-3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .btn-touch, .bg-blue-600, .bg-gray-600, .no-print, .gap-3 a, button {
        display: none !important;
    }
    body {
        padding: 20px;
    }
}
</style>
@endsection