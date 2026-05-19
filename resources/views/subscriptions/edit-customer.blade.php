@extends('layouts.app')

@section('title', 'تعديل عميل')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-user-edit ml-2"></i>
                تعديل بيانات العميل
            </h2>
            <p class="text-cyan-100 text-sm mt-1">تحديث معلومات العميل</p>
        </div>
        
        @if(session('success'))
            <div class="m-4 bg-green-50 border-r-4 border-green-500 text-green-800 p-3 rounded-lg">
                <i class="fas fa-check-circle ml-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        <form action="{{ route('subscriptions.customers.update', $customer->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user ml-1"></i> الاسم الكامل
                </label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-phone ml-1"></i> رقم الجوال
                </label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-location-dot ml-1"></i> العنوان
                </label>
                <input type="text" name="address" value="{{ old('address', $customer->address) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-microchip ml-1"></i> MAC Address الراوتر
                </label>
                <input type="text" name="router_mac" value="{{ old('router_mac', $customer->router_mac) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                       placeholder="مثال: AA:BB:CC:DD:EE:FF">
                @error('router_mac')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-network-wired ml-1"></i> IP Address
                </label>
                <input type="text" name="ip_address" value="{{ old('ip_address', $customer->ip_address) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                       placeholder="مثال: 192.168.1.100">
                @error('ip_address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-credit-card ml-1"></i> رقم الهوية
                </label>
                <input type="text" name="identity_number" value="{{ old('identity_number', $customer->identity_number) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                @error('identity_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">الرصيد الحالي:</span>
                    <span class="text-xl font-bold {{ $customer->balance > 0 ? 'text-green-600' : 'text-gray-800' }}">
                        {{ number_format($customer->balance) }} ريال
                    </span>
                </div>
                <p class="text-gray-400 text-xs mt-1">لا يمكن تعديل الرصيد من هنا</p>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 bg-cyan-600 hover:bg-cyan-700 text-white py-3 rounded-xl transition btn-touch font-medium">
                    <i class="fas fa-save ml-2"></i>
                    حفظ التغييرات
                </button>
                <a href="{{ route('subscriptions.customers') }}" 
                   class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-xl transition btn-touch text-center">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection