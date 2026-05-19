@extends('layouts.app')

@section('title', 'إدارة العملاء')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-users text-cyan-600 ml-2"></i>
                إدارة العملاء
            </h2>
            <p class="text-gray-500 mt-1">إضافة وتعديل وحذف العملاء</p>
        </div>
        <a href="{{ route('subscriptions.customers.create') }}" 
           class="bg-cyan-600 hover:bg-cyan-700 text-white py-2 px-4 rounded-xl transition">
            <i class="fas fa-plus ml-2"></i>
            إضافة عميل جديد
        </a>
    </div>
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">الاسم</th>
                        <th class="px-4 py-3">الجوال</th>
                        <th class="px-4 py-3">العنوان</th>
                        <th class="px-4 py-3">الرصيد</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $index => $customer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $customer->name }}</td>
                            <td class="px-4 py-3">{{ $customer->phone }}</td>
                            <td class="px-4 py-3">{{ $customer->address ?? '-' }}</td>
                            <td class="px-4 py-3">{{ number_format($customer->balance) }} ريال</td>
                            <td class="px-4 py-3">
                                @if($customer->is_active)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ نشط</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ غير نشط</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('subscriptions.customers.edit', $customer->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 ml-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                لا توجد عملاء. أضف عميل جديد
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection