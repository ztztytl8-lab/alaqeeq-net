@extends('layouts.app')

@section('title', 'تسديد دفعة')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-money-bill-wave ml-2"></i>
                تسديد دفعة
            </h2>
            <p class="text-green-100 text-sm mt-1">تسجيل دفعة مالية من البقالة</p>
        </div>
        
        @if(session('error'))
            <div class="m-4 bg-red-50 border-r-4 border-red-500 text-red-800 p-3 rounded-lg">
                <i class="fas fa-exclamation-triangle ml-2"></i>
                {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('payments.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-store ml-1"></i> البقالة
                </label>
                <select name="distributor_id" required 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">-- اختر البقالة --</option>
                    @foreach($distributors as $distributor)
                        <option value="{{ $distributor->id }}" data-debt="{{ $distributor->debt }}">
                            {{ $distributor->name }} - {{ $distributor->area }} 
                            (مديونية: {{ number_format($distributor->debt) }} ريال)
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-money-bill ml-1"></i> المبلغ المدفوع
                </label>
                <input type="number" name="amount" id="amount" required min="1" step="0.01"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="أدخل المبلغ">
                <p class="text-gray-400 text-sm mt-1" id="debtWarning"></p>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-credit-card ml-1"></i> طريقة الدفع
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
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note ml-1"></i> ملاحظات (اختياري)
                </label>
                <textarea name="notes" rows="2" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                          placeholder="أي ملاحظات إضافية..."></textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    تسجيل الدفعة
                </button>
                <a href="{{ route('dashboard') }}" 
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
                    - سيتم خصم المبلغ المدفوع من مديونية البقالة تلقائياً<br>
                    - لا يمكن دفع مبلغ أكبر من المديونية الحالية<br>
                    - سيتم إنشاء إيصال تلقائي يمكن طباعته
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// التحقق من أن المبلغ لا يتجاوز المديونية
const select = document.querySelector('select[name="distributor_id"]');
const amountInput = document.getElementById('amount');
const debtWarning = document.getElementById('debtWarning');

function checkAmount() {
    const selectedOption = select.options[select.selectedIndex];
    const debt = selectedOption ? parseFloat(selectedOption.dataset.debt) : 0;
    const amount = parseFloat(amountInput.value) || 0;
    
    if (amount > debt && debt > 0) {
        debtWarning.innerHTML = '⚠️ المبلغ المدفوع (' + amount.toLocaleString() + ') يتجاوز المديونية (' + debt.toLocaleString() + ' ريال)';
        debtWarning.classList.add('text-red-500');
        debtWarning.classList.remove('text-gray-400');
    } else {
        debtWarning.innerHTML = 'المديونية الحالية: ' + debt.toLocaleString() + ' ريال';
        debtWarning.classList.remove('text-red-500');
        debtWarning.classList.add('text-gray-400');
    }
}

select.addEventListener('change', checkAmount);
amountInput.addEventListener('input', checkAmount);
</script>
@endsection