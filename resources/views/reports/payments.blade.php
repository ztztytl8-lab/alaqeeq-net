@extends('layouts.app')

@section('title', 'سجل المدفوعات')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-money-bill-wave text-green-600 ml-2"></i>
                سجل المدفوعات
            </h2>
            <p class="text-gray-500 mt-1">عرض جميع عمليات السداد السابقة</p>
        </div>
        <button onclick="window.print()" 
                class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
            <i class="fas fa-print ml-2"></i>
            طباعة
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
            <div class="flex items-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg w-full">
                    <i class="fas fa-search ml-2"></i>
                    بحث
                </button>
            </div>
        </form>
    </div>
    
    <!-- إجمالي المدفوعات -->
    <div class="bg-green-50 border-r-4 border-green-500 p-4 rounded-lg">
        <p class="text-gray-700">إجمالي المدفوعات في الفترة المحددة:</p>
        <p class="text-2xl font-bold text-green-600">{{ number_format($totalAmount) }} ريال</p>
    </div>
    
    <!-- جدول المدفوعات -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">رقم الإيصال</th>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">البقالة</th>
                        <th class="px-4 py-3">المبلغ</th>
                        <th class="px-4 py-3">المتبقي</th>
                        <th class="px-4 py-3">طريقة الدفع</th>
                        <th class="px-4 py-3">إيصال</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $index => $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $payments->firstItem() + $index }} </td>
                            <td class="px-4 py-3 font-mono text-sm">{{ $payment->receipt_number }} </td>
                            <td class="px-4 py-3">{{ $payment->created_at->format('Y-m-d') }} </td>
                            <td class="px-4 py-3">{{ $payment->distributor->name }} </td>
                            <td class="px-4 py-3 text-green-600 font-bold">{{ number_format($payment->amount) }} ريال</td>
                            <td class="px-4 py-3 {{ $payment->remaining_debt > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($payment->remaining_debt) }} ريال
                            </td>
                            <td class="px-4 py-3">
                                @if($payment->payment_method == 'cash')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">نقدي</span>
                                @else
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">تحويل</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('reports.print-payment', $payment->id) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-receipt text-4xl mb-2 block"></i>
                                لا توجد مدفوعات في هذه الفترة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($payments->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>

<style>
@media print {
    .btn-touch, form, .bg-green-50, .no-print {
        display: none !important;
    }
}
</style>
@endsection