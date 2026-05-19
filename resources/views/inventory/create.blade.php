@extends('layouts.app')

@section('title', 'إضافة كمية جديدة')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-plus-circle ml-2"></i>
                إضافة كمية جديدة للمخزون
            </h2>
            <p class="text-green-100 text-sm mt-1">عند شراء كروت جديدة من المزود الرئيسي</p>
        </div>
        
        <form action="{{ route('inventory.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag ml-1"></i> نوع الكرت
                </label>
                <select name="card_type_id" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">-- اختر نوع الكرت --</option>
                    @foreach($cardTypes as $card)
                        <option value="{{ $card->id }}">
                            {{ $card->name }} - سعر الشراء: {{ number_format($card->purchase_price) }} ريال
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-cubes ml-1"></i> الكمية
                </label>
                <input type="number" name="quantity" required min="1" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="أدخل عدد الكروت">
                <p class="text-gray-400 text-sm mt-1">عدد الكروت التي اشتريتها من المزود</p>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    حفظ وإضافة للمخزون
                </button>
                <a href="{{ route('inventory.index') }}" 
                   class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-xl transition btn-touch text-center">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
    
    <!-- معلومات مساعدة -->
    <div class="bg-blue-50 border-r-4 border-blue-500 p-4 rounded-lg mt-6">
        <div class="flex items-start gap-3">
            <i class="fas fa-info-circle text-blue-600 text-xl"></i>
            <div>
                <p class="font-bold text-blue-800">ملاحظة:</p>
                <p class="text-blue-700 text-sm">
                    عند إضافة كمية جديدة، ستضاف تلقائياً إلى المخزون الحالي.<br>
                    تأكد من إدخال الكمية الصحيحة لأنها تؤثر على رصيد المخزون.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection