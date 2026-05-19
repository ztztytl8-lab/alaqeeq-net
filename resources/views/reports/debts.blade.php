@extends('layouts.app')

@section('title', 'تقرير المديونية')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-credit-card text-red-600 ml-2"></i>
                تقرير المديونية
            </h2>
            <p class="text-gray-500 mt-1">عرض المديونيات المستحقة على البقالات</p>
        </div>
        <div class="flex gap-3 flex-wrap">
            <!-- طباعة الكل -->
            <a href="{{ route('reports.print-debts') }}?type=all" target="_blank"
               class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                <i class="fas fa-print ml-2"></i>
                طباعة الكل
            </a>
            
            <!-- زر طباعة بقالة محددة (يظهر فقط عند اختيار بقالة) -->
            @if(request('distributor_id'))
                <a href="{{ route('reports.print-debts') }}?type=single&distributor_id={{ request('distributor_id') }}" target="_blank"
                   class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                    <i class="fas fa-print ml-2"></i>
                    طباعة تقرير {{ $selectedDistributorName ?? 'البقالة' }}
                </a>
            @endif
        </div>
    </div>
    
    <!-- فلترة لبقالة محددة -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 text-sm mb-1">فلترة حسب البقالة</label>
                <select name="distributor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2" onchange="this.form.submit()">
                    <option value="">-- جميع البقالات --</option>
                    @foreach($allDistributors as $distributor)
                        <option value="{{ $distributor->id }}" {{ request('distributor_id') == $distributor->id ? 'selected' : '' }}>
                            {{ $distributor->name }} ({{ number_format($distributor->debt) }} ريال)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                @if(request('distributor_id'))
                    <a href="{{ route('reports.debts') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-center">
                        <i class="fas fa-times ml-2"></i>
                        إلغاء الفلترة
                    </a>
                @endif
            </div>
        </form>
    </div>
    
    <!-- بطاقات إحصائيات -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">إجمالي المديونية</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($totalDebt) }} ريال</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">عدد البقالات</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalDistributors }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-md">
            <p class="text-gray-500 text-sm">عدد المدينين</p>
            <p class="text-2xl font-bold text-orange-600">{{ $debtorsCount }}</p>
        </div>
    </div>
    
    <!-- جدول المديونية -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">اسم البقالة</th>
                        <th class="px-4 py-3">المنطقة</th>
                        <th class="px-4 py-3">رقم الجوال</th>
                        <th class="px-4 py-3">المديونية</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($distributors as $index => $distributor)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $distributor->name }}</td>
                            <td class="px-4 py-3">{{ $distributor->area }}</td>
                            <td class="px-4 py-3">{{ $distributor->phone }}</td>
                            <td class="px-4 py-3">
                                <span class="text-red-600 font-bold">{{ number_format($distributor->debt) }} ريال</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('payments.create') }}?distributor={{ $distributor->id }}" 
                                       class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm transition">
                                        <i class="fas fa-money-bill ml-1"></i>
                                        تسديد
                                    </a>
                                    <a href="{{ route('reports.print-debts') }}?type=single&distributor_id={{ $distributor->id }}" target="_blank"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm transition">
                                        <i class="fas fa-print ml-1"></i>
                                        طباعة
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                                @if(request('distributor_id'))
                                    هذه البقالة ليس عليها أي دين
                                @else
                                    مبروك! لا توجد أي مديونية مستحقة
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection