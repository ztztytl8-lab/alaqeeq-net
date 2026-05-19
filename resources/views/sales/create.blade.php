@extends('layouts.app')

@section('title', 'تسجيل بيع')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-shopping-cart ml-2"></i>
                تسجيل بيع كروت
            </h2>
            <p class="text-blue-100 text-sm mt-1">تسجيل بيع الكروت من البقالة للعميل</p>
        </div>
        
        @if(session('error'))
            <div class="m-4 bg-red-50 border-r-4 border-red-500 text-red-800 p-3 rounded-lg">
                <i class="fas fa-exclamation-triangle ml-2"></i>
                {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('sales.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-store ml-1"></i> البقالة
                </label>
                <select name="distributor_id" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- اختر البقالة --</option>
                    @foreach($distributors as $distributor)
                        <option value="{{ $distributor->id }}">
                            {{ $distributor->name }} - {{ $distributor->area }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag ml-1"></i> نوع الكرت
                </label>
                <select name="card_type_id" id="cardType" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- اختر نوع الكرت --</option>
                    @foreach($cardTypes as $card)
                        <option value="{{ $card->id }}" data-price="{{ $card->selling_price }}">
                            {{ $card->name }} ({{ number_format($card->selling_price) }} ريال)
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-cubes ml-1"></i> الكمية
                </label>
                <input type="number" name="quantity" id="quantity" required min="1" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="أدخل عدد الكروت">
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-money-bill ml-1"></i> الإجمالي
                </label>
                <div class="bg-gray-100 rounded-lg px-4 py-3 text-2xl font-bold text-green-600 text-center" id="totalDisplay">
                    0 ريال
                </div>
                <input type="hidden" name="total_amount" id="totalAmount">
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note ml-1"></i> ملاحظات (اختياري)
                </label>
                <textarea name="notes" rows="2" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="أي ملاحظات إضافية..."></textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    تسجيل البيع
                </button>
                <a href="{{ route('dashboard') }}" 
                   class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-xl transition btn-touch text-center">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const cardType = document.getElementById('cardType');
    const quantity = document.getElementById('quantity');
    const totalDisplay = document.getElementById('totalDisplay');
    const totalAmount = document.getElementById('totalAmount');
    
    function calculateTotal() {
        const selectedOption = cardType.options[cardType.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.dataset.price) : 0;
        const qty = parseInt(quantity.value) || 0;
        const total = price * qty;
        
        totalDisplay.textContent = total.toLocaleString() + ' ريال';
        totalAmount.value = total;
    }
    
    cardType.addEventListener('change', calculateTotal);
    quantity.addEventListener('input', calculateTotal);
</script>
@endsection