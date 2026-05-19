@extends('layouts.app')

@section('title', 'إيصال البيع')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        
        <!-- رأس الإيصال -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4 text-center">
            <div class="text-white">
                <i class="fas fa-wifi text-3xl mb-2"></i>
                <h2 class="text-2xl font-bold">شبكة العقيق نت</h2>
                <p class="text-purple-100 text-sm">نظام إدارة كروت الإنترنت</p>
            </div>
        </div>
        
        <!-- محتوى الإيصال -->
        <div class="p-6">
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">إيصال بيع</h3>
                <p class="text-gray-500 text-sm">رقم الفاتورة: <span class="font-mono">{{ $sale->invoice_number }}</span></p>
            </div>
            
            <div class="space-y-3 border-b border-gray-200 pb-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">التاريخ:</span>
                    <span class="font-medium">{{ $sale->created_at->format('Y-m-d h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">البقالة:</span>
                    <span class="font-medium">{{ $sale->distributor->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">المنطقة:</span>
                    <span class="font-medium">{{ $sale->distributor->area }}</span>
                </div>
            </div>
            
            <div class="space-y-3 border-b border-gray-200 py-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">نوع الكرت:</span>
                    <span class="font-medium">{{ $sale->cardType->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">الكمية:</span>
                    <span class="font-medium">{{ number_format($sale->quantity) }} كرت</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">سعر الوحدة:</span>
                    <span class="font-medium">{{ number_format($sale->unit_price) }} ريال</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">الإجمالي:</span>
                    <span class="text-2xl font-bold text-green-600">{{ number_format($sale->total_amount) }} ريال</span>
                </div>
            </div>
            
            @if($sale->notes)
            <div class="py-4">
                <p class="text-gray-600">ملاحظات:</p>
                <p class="text-gray-800 bg-gray-50 p-2 rounded">{{ $sale->notes }}</p>
            </div>
            @endif
            
            <!-- خاتمة -->
            <div class="text-center pt-4 border-t border-gray-200 mt-4">
                <p class="text-gray-500 text-sm">شكراً لثقتكم بخدمات شبكة العقيق نت</p>
                <p class="text-gray-400 text-xs mt-2">هذا الإيصال صادر إلكترونياً</p>
            </div>
        </div>
        
        <!-- أزرار الإجراءات -->
        <div class="bg-gray-50 px-6 py-4 flex gap-3">
            <a href="{{ route('sales.print', $sale->id) }}" target="_blank"
               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-print ml-2"></i>
                طباعة الإيصال
            </a>
            <a href="{{ route('sales.create') }}"
               class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-plus ml-2"></i>
                بيع جديد
            </a>
            <a href="{{ route('dashboard') }}"
               class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-home ml-2"></i>
                الرئيسية
            </a>
        </div>
    </div>
</div>
@endsection