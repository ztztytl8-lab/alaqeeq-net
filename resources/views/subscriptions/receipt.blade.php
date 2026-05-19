@extends('layouts.app')

@section('title', 'إيصال الاشتراك')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-4 text-center">
            <div class="text-white">
                <i class="fas fa-wifi text-3xl mb-2"></i>
                <h2 class="text-2xl font-bold">شبكة العقيق نت</h2>
                <p class="text-teal-100">إيصال اشتراك</p>
            </div>
        </div>
        
        <div class="p-6">
            <div class="text-center mb-6">
                <p class="text-gray-500">رقم الإيصال: <span class="font-mono">{{ $subscription->invoice_number }}</span></p>
            </div>
            
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">العميل:</span>
                    <span class="font-medium">{{ $subscription->customer->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">الجوال:</span>
                    <span class="font-medium">{{ $subscription->customer->phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">الباقة:</span>
                    <span class="font-medium">{{ $subscription->plan->name }} - {{ $subscription->plan->speed }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">المدة:</span>
                    <span class="font-medium">{{ $subscription->plan->days }} يوم</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">تاريخ البداية:</span>
                    <span class="font-medium">{{ $subscription->start_date->format('Y-m-d') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">تاريخ النهاية:</span>
                    <span class="font-medium">{{ $subscription->end_date->format('Y-m-d') }}</span>
                </div>
                <div class="flex justify-between border-t pt-3 mt-3">
                    <span class="text-gray-600">المبلغ المدفوع:</span>
                    <span class="text-2xl font-bold text-green-600">{{ number_format($subscription->paid_amount) }} ريال</span>
                </div>
            </div>
            
            <div class="text-center pt-4 border-t mt-4">
                <p class="text-gray-500 text-sm">شكراً لثقتكم بخدمات شبكة العقيق نت</p>
            </div>
        </div>
        
        <div class="bg-gray-50 px-6 py-4 flex gap-3">
            <button onclick="window.print()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl">
                <i class="fas fa-print ml-2"></i> طباعة
            </button>
            <a href="{{ route('subscriptions.create') }}" class="flex-1 bg-teal-600 hover:bg-teal-700 text-white py-2 rounded-xl text-center">
                <i class="fas fa-plus ml-2"></i> بيع جديد
            </a>
            <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-2 rounded-xl text-center">
                <i class="fas fa-home ml-2"></i> الرئيسية
            </a>
        </div>
    </div>
</div>
@endsection