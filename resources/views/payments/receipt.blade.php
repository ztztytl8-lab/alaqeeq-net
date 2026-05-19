@extends('layouts.app')

@section('title', 'إيصال الدفعة')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        
        <!-- رأس الإيصال -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4 text-center">
            <div class="text-white">
                <i class="fas fa-wifi text-3xl mb-2"></i>
                <h2 class="text-2xl font-bold">شبكة العقيق نت</h2>
                <p class="text-green-100 text-sm">نظام إدارة كروت الإنترنت</p>
            </div>
        </div>
        
        <!-- محتوى الإيصال -->
        <div class="p-6">
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">إيصال سداد</h3>
                <p class="text-gray-500 text-sm">رقم الإيصال: <span class="font-mono">{{ $payment->receipt_number }}</span></p>
            </div>
            
            <div class="space-y-3 border-b border-gray-200 pb-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">التاريخ:</span>
                    <span class="font-medium">{{ $payment->created_at->format('Y-m-d h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">البقالة:</span>
                    <span class="font-medium">{{ $payment->distributor->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">المنطقة:</span>
                    <span class="font-medium">{{ $payment->distributor->area }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">رقم الجوال:</span>
                    <span class="font-medium">{{ $payment->distributor->phone }}</span>
                </div>
            </div>
            
            <div class="space-y-3 border-b border-gray-200 py-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">المبلغ المدفوع:</span>
                    <span class="text-2xl font-bold text-green-600">{{ number_format($payment->amount) }} ريال</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">المديونية المتبقية:</span>
                    <span class="text-xl font-bold {{ $payment->remaining_debt > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ number_format($payment->remaining_debt) }} ريال
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">طريقة الدفع:</span>
                    <span>
                        @if($payment->payment_method == 'cash')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">نقدي</span>
                        @else
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">تحويل بنكي</span>
                        @endif
                    </span>
                </div>
            </div>
            
            @if($payment->notes)
            <div class="py-4">
                <p class="text-gray-600">ملاحظات:</p>
                <p class="text-gray-800 bg-gray-50 p-2 rounded">{{ $payment->notes }}</p>
            </div>
            @endif
            
            <!-- خاتمة -->
            <div class="text-center pt-4 border-t border-gray-200 mt-4">
                <p class="text-gray-500 text-sm">شكراً لثقتكم بخدمات شبكة العقيق نت</p>
                <p class="text-gray-400 text-xs mt-2">هذا الإيصال صادر إلكترونياً - لا يحتاج توقيع</p>
            </div>
        </div>
        
        <!-- أزرار الإجراءات -->
        <div class="bg-gray-50 px-6 py-4 flex gap-3">
            <a href="{{ route('reports.print-payment', $payment->id) }}" target="_blank"
               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-print ml-2"></i>
                طباعة الإيصال
            </a>
            <a href="{{ route('payments.create') }}"
               class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-plus ml-2"></i>
                تسديد دفعة جديدة
            </a>
            <a href="{{ route('reports.debts') }}"
               class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-2 rounded-xl text-center transition">
                <i class="fas fa-chart-bar ml-2"></i>
                تقرير المديونية
            </a>
        </div>
    </div>
</div>
@endsection