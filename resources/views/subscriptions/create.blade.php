@extends('layouts.app')

@section('title', 'بيع اشتراك جديد')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-wifi ml-2"></i>
                بيع اشتراك جديد
            </h2>
            <p class="text-teal-100 text-sm mt-1">بيع اشتراك إنترنت لعميل جديد أو حالي</p>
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
        
        <form action="{{ route('subscriptions.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user ml-1"></i> العميل
                </label>
                <select name="customer_id" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">-- اختر العميل --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">
                            {{ $customer->name }} - {{ $customer->phone }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag ml-1"></i> باقة الاشتراك
                </label>
                <select name="plan_id" id="plan" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">-- اختر الباقة --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" data-price="{{ $plan->price }}">
                            {{ $plan->name }} - {{ $plan->speed }} - {{ number_format($plan->price) }} ريال ({{ $plan->days }} يوم)
                        </option>
                    @endforeach
                </select>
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
                        <input type="radio" name="payment_method" value="transfer" class="w-4 h-4 text-green-600">
                        <i class="fas fa-university text-blue-600"></i> تحويل بنكي
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="payment_method" value="balance" class="w-4 h-4 text-green-600">
                        <i class="fas fa-wallet text-purple-600"></i> من الرصيد
                    </label>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">قيمة الاشتراك:</span>
                    <span class="text-xl font-bold text-teal-600" id="priceDisplay">0 ريال</span>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note ml-1"></i> ملاحظات (اختياري)
                </label>
                <textarea name="notes" rows="2" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
                          placeholder="أي ملاحظات إضافية..."></textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-teal-600 hover:bg-teal-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    بيع الاشتراك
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
    const plan = document.getElementById('plan');
    const priceDisplay = document.getElementById('priceDisplay');
    
    function updatePrice() {
        const selected = plan.options[plan.selectedIndex];
        const price = selected ? selected.dataset.price : 0;
        priceDisplay.textContent = Number(price).toLocaleString() + ' ريال';
    }
    
    plan.addEventListener('change', updatePrice);
</script>
@endsection