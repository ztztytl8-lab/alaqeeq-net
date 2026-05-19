@extends('layouts.app')

@section('title', 'تقارير الاشتراكات')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-chart-line text-teal-600 ml-2"></i>
                تقارير الاشتراكات
            </h2>
            <p class="text-gray-500 mt-1">عرض جميع الاشتراكات المباعة</p>
        </div>
        <a href="{{ route('subscriptions.create') }}" 
           class="bg-teal-600 hover:bg-teal-700 text-white py-2 px-4 rounded-xl transition">
            <i class="fas fa-plus ml-2"></i>
            بيع اشتراك جديد
        </a>
    </div>
    
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl p-4 text-white">
            <p class="text-teal-100 text-sm">📊 عدد الاشتراكات</p>
            <p class="text-2xl font-bold">{{ number_format($totalCount) }}</p>
        </div>
        <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-xl p-4 text-white">
            <p class="text-cyan-100 text-sm">💰 إجمالي الإيرادات</p>
            <p class="text-2xl font-bold">{{ number_format($totalAmount) }} ريال</p>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">رقم الفاتورة</th>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">العميل</th>
                        <th class="px-4 py-3">الباقة</th>
                        <th class="px-4 py-3">المبلغ</th>
                        <th class="px-4 py-3">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($subscriptions as $index => $sub)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $subscriptions->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $sub->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $sub->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $sub->customer->name }}</td>
                            <td class="px-4 py-3">{{ $sub->plan->name }}</td>
                            <td class="px-4 py-3 text-green-600 font-bold">{{ number_format($sub->paid_amount) }} ريال</td>
                            <td class="px-4 py-3">
                                @if($sub->status == 'active')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ نشط</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ منتهي</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                لا توجد اشتراكات حتى الآن
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subscriptions->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection