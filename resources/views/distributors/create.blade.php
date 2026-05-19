@extends('layouts.app')

@section('title', 'إضافة بقالة جديدة')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-plus-circle ml-2"></i>
                إضافة بقالة جديدة
            </h2>
            <p class="text-blue-100 text-sm mt-1">أدخل بيانات البقالة أو الموزع الجديد</p>
        </div>
        
        <form action="{{ route('distributors.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-store ml-1"></i> اسم البقالة <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" required value="{{ old('name') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: بقالة النور">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-location-dot ml-1"></i> المنطقة <span class="text-red-500">*</span>
                </label>
                <input type="text" name="area" required value="{{ old('area') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: حي الروضة">
                @error('area')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-phone ml-1"></i> رقم الجوال <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" required value="{{ old('phone') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: 771234567">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-money-bill ml-1"></i> المديونية الابتدائية (اختياري)
                </label>
                <input type="number" name="debt" value="{{ old('debt', 0) }}" step="0.01"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="0.00">
                <p class="text-gray-400 text-sm mt-1">إذا كان على البقالة دين سابق، أدخله هنا</p>
                @error('debt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    حفظ البقالة
                </button>
                <a href="{{ route('distributors.index') }}" 
                   class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-xl transition btn-touch text-center">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection