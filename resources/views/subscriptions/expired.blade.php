@extends('layouts.app')

@section('title', 'الاشتراكات المنتهية')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-clock text-red-600 ml-2"></i>
                الاشتراكات المنتهية
            </h2>
            <p class="text-gray-500 mt-1">العملاء الذين انتهت اشتراكاتهم</p>
        </div>
        <a href="{{ route('subscriptions.create') }}" 
           class="bg-teal-600 hover:bg-teal-700 text-white py-2 px-4 rounded-xl transition">
            <i class="fas fa-plus ml-2"></i>
            بيع اشتراك جديد
        </a>
    </div>
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">العميل</th>
                        <th class="px-4 py-3">الباقة</th>
                        <th class="px-4 py-3">تاريخ البداية</th>
                        <th class="px-4 py-3">تاريخ النهاية</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($expiredSubscriptions as $index => $sub)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $sub->customer->name }}</td>
                            <td class="px-4 py-3">{{ $sub->plan->name }}</td>
                            <td class="px-4 py-3">{{ $sub->start_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-red-600">{{ $sub->end_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('subscriptions.create') }}?customer={{ $sub->customer_id }}" 
                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm">
                                    <i class="fas fa-sync-alt ml-1"></i>
                                    تجديد
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                لا توجد اشتراكات منتهية
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection