@extends('layouts.app')

@section('title', 'إضافة عميل جديد')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-user-plus ml-2"></i>
                إضافة عميل جديد
            </h2>
        </div>
        
        <form action="{{ route('subscriptions.customers.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 mb-2">الاسم الكامل</label>
                <input type="text" name="name" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-cyan-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">رقم الجوال</label>
                <input type="text" name="phone" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-cyan-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">العنوان</label>
                <input type="text" name="address" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-cyan-500">
            </div>
            <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white py-2 rounded-lg">حفظ العميل</button>
        </form>
    </div>
</div>
@endsection