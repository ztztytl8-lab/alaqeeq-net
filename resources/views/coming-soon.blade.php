@extends('layouts.app')

@section('title', 'قريباً - ' . $page)

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-8 text-center max-w-md">
        <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-tools text-yellow-600 text-5xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">جاري التطوير</h2>
        <p class="text-gray-500 mb-6">
            صفحة <span class="font-bold text-blue-600">{{ $page }}</span> قيد الإنشاء<br>
            ستكون جاهزة قريباً إن شاء الله
        </p>
        <a href="{{ route('dashboard') }}" 
           class="inline-block bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-xl transition btn-touch">
            <i class="fas fa-arrow-right ml-2"></i>
            العودة للوحة التحكم
        </a>
    </div>
</div>
@endsection