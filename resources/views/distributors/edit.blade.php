@extends('layouts.app')

@section('title', 'تعديل بقالة')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-edit ml-2"></i>
                تعديل بيانات البقالة
            </h2>
            <p class="text-yellow-100 text-sm mt-1">تحديث معلومات البقالة أو الموزع</p>
        </div>
        
        <form action="{{ route('distributors.update', $distributor->id) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-store ml-1"></i> اسم البقالة <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" required value="{{ old('name', $distributor->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-location-dot ml-1"></i> المنطقة <span class="text-red-500">*</span>
                </label>
                <input type="text" name="area" required value="{{ old('area', $distributor->area) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                @error('area')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-phone ml-1"></i> رقم الجوال <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" required value="{{ old('phone', $distributor->phone) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-info-circle ml-1"></i>
                    المديونية الحالية: <span class="font-bold {{ $distributor->debt > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ number_format($distributor->debt) }} ريال
                    </span>
                </p>
                <p class="text-gray-400 text-xs mt-1">لا يمكن تعديل المديونية من هنا، يتم تعديلها عبر تسديد الدفعات</p>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    تحديث البيانات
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