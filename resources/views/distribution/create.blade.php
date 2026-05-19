@extends('layouts.app')

@section('title', 'توزيع كروت')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-truck ml-2"></i>
                توزيع كروت على البقالات
            </h2>
            <p class="text-blue-100 text-sm mt-1">توزيع كروت من المخزون الرئيسي إلى البقالات</p>
        </div>
        
        @if(session('success'))
            <div class="m-4 bg-green-50 border-r-4 border-green-500 text-green-800 p-3 rounded-lg">
                <i class="fas fa-check-circle ml-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="m-4 bg-red-50 border-r-4 border-red-500 text-red-800 p-3 rounded-lg">
                <i class="fas fa-exclamation-triangle ml-2"></i>
                {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('distribution.store') }}" method="POST" class="p-6 space-y-5">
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
                        <option value="{{ $card->id }}" data-price="{{ $card->selling_price }}" data-stock="{{ $card->stock }}">
                            {{ $card->name }} - سعر البيع: {{ number_format($card->selling_price) }} ريال (المتبقي: {{ $card->stock }})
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
                    <i class="fas fa-money-bill ml-1"></i> طريقة الدفع
                </label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="payment_method" value="cash" checked class="w-4 h-4 text-green-600">
                        <i class="fas fa-coins text-yellow-600"></i> نقدي
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="payment_method" value="credit" class="w-4 h-4 text-green-600">
                        <i class="fas fa-credit-card text-red-600"></i> آجل (يضاف للمديونية)
                    </label>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">الإجمالي:</span>
                    <span class="text-xl font-bold text-blue-600" id="totalDisplay">0 ريال</span>
                </div>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-truck ml-2"></i>
                    توزيع الكروت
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
    
    function calculateTotal() {
        const selectedOption = cardType.options[cardType.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.dataset.price) : 0;
        const qty = parseInt(quantity.value) || 0;
        const total = price * qty;
        totalDisplay.textContent = total.toLocaleString() + ' ريال';
    }
    
    cardType.addEventListener('change', calculateTotal);
    quantity.addEventListener('input', calculateTotal);
</script>
@endsection