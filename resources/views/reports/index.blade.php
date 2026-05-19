@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-chart-line text-green-600 ml-2"></i>
            التقارير والإحصائيات
        </h2>
        <p class="text-gray-500 mt-2">اختر التقرير الذي تريد عرضه</p>
    </div>
    
    <!-- بطاقات التقارير -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- تقرير المديونية -->
        <a href="{{ route('reports.debts') }}" class="block">
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 text-center border-b-4 border-red-500">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-credit-card text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">تقرير المديونية</h3>
                <p class="text-gray-500 text-sm mt-2">عرض المديونيات المستحقة على البقالات</p>
            </div>
        </a>
        
        <!-- تقرير المدفوعات -->
        <a href="{{ route('reports.payments') }}" class="block">
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 text-center border-b-4 border-green-500">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">سجل المدفوعات</h3>
                <p class="text-gray-500 text-sm mt-2">عرض جميع عمليات السداد السابقة</p>
            </div>
        </a>
        
        <!-- تقرير المبيعات -->
        <a href="{{ route('reports.sales') }}" class="block">
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 text-center border-b-4 border-blue-500">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-simple text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">تقرير المبيعات</h3>
                <p class="text-gray-500 text-sm mt-2">عرض المبيعات اليومية والشهرية والإحصائيات</p>
            </div>
        </a>
        
        <!-- تقرير الأرباح والخسائر -->
        <a href="{{ route('reports.profits') }}" class="block">
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 text-center border-b-4 border-purple-500">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">الأرباح والخسائر</h3>
                <p class="text-gray-500 text-sm mt-2">عرض إجمالي الأرباح والخسائر</p>
            </div>
        </a>
    </div>
    
    <!-- إحصائيات سريعة -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl p-6 text-white mt-8">
        <h3 class="text-xl font-bold mb-4">📊 إحصائيات سريعة</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-green-100 text-sm">إجمالي المديونية</p>
                <p class="text-2xl font-bold">{{ number_format(\App\Models\Distributor::sum('debt')) }} ريال</p>
            </div>
            <div>
                <p class="text-green-100 text-sm">إجمالي المدفوعات</p>
                <p class="text-2xl font-bold">{{ number_format(\App\Models\Payment::sum('amount')) }} ريال</p>
            </div>
            <div>
                <p class="text-green-100 text-sm">إجمالي المبيعات</p>
                <p class="text-2xl font-bold">{{ number_format(\App\Models\Sale::sum('total_amount')) }} ريال</p>
            </div>
            <div>
                <p class="text-green-100 text-sm">عدد البقالات</p>
                <p class="text-2xl font-bold">{{ \App\Models\Distributor::count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection