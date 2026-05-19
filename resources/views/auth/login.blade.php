@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md">
        <!-- الشعار -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-wifi text-green-600 text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">شبكة العقيق نت</h2>
            <p class="text-gray-500 mt-1">نظام إدارة كروت الإنترنت</p>
        </div>
        
        <!-- نموذج تسجيل الدخول -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- اسم المستخدم -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user ml-1"></i> اسم المستخدم
                </label>
                <input type="text" name="username" value="{{ old('username') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition btn-touch"
                    placeholder="أدخل اسم المستخدم" required autofocus>
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- كلمة السر -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-lock ml-1"></i> كلمة السر
                </label>
                <input type="password" name="password" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition btn-touch"
                    placeholder="أدخل كلمة السر" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- زر الدخول -->
            <button type="submit" 
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 btn-touch shadow-md">
                <i class="fas fa-sign-in-alt ml-2"></i>
                دخول
            </button>
        </form>
        
        <!-- معلومات الحسابات التجريبية -->
        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-500 mb-2"></p>
            <div class="text-xs text-gray-400 space-y-1">
                
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }
</style>
@endpush