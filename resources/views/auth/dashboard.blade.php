@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="space-y-6">
    
    <!-- ترحيب -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-2xl p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">مرحباً بك يا {{ Auth::user()->username }} 👋</h2>
        <p class="text-green-100">هذه لوحة تحكم شبكة العقيق نت - نظام إدارة كروت الإنترنت والاشتراكات</p>
    </div>
    
    <!-- بطاقات إحصائية (تظهر فقط للأدمن) -->
    @if(Auth::user()->isAdmin())
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <!-- بطاقة المخزون -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي المخزون</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format(\App\Models\CardType::sum('stock')) }}</p>
                    <p class="text-xs text-gray-400 mt-1">كرت متوفر</p>
                </div>
                <i class="fas fa-boxes text-3xl text-green-500"></i>
            </div>
        </div>
        
        <!-- بطاقة أرباح الكروت اليوم -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">أرباح الكروت اليوم</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format(\App\Models\Sale::whereDate('created_at', today())->sum('total_amount')) }}</p>
                    <p class="text-xs text-gray-400 mt-1">ريال يمني</p>
                </div>
                <i class="fas fa-chart-line text-3xl text-blue-500"></i>
            </div>
        </div>
        
        <!-- بطاقة إيرادات الاشتراكات -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-teal-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">إيرادات الاشتراكات</p>
                    <p class="text-2xl font-bold text-gray-800">
                        @php
                            try {
                                $subscriptionRevenue = \App\Models\CustomerSubscription::sum('paid_amount');
                                echo number_format($subscriptionRevenue);
                            } catch (\Exception $e) {
                                echo '0';
                            }
                        @endphp
                    </p>
                    <p class="text-xs text-gray-400 mt-1">ريال يمني</p>
                </div>
                <i class="fas fa-wifi text-3xl text-teal-500"></i>
            </div>
        </div>
        
        <!-- بطاقة إجمالي الإيرادات -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-purple-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي الإيرادات</p>
                    <p class="text-2xl font-bold text-gray-800">
                        @php
                            try {
                                $totalSales = \App\Models\Sale::sum('total_amount');
                                $totalSubscriptions = \App\Models\CustomerSubscription::sum('paid_amount');
                                echo number_format($totalSales + $totalSubscriptions);
                            } catch (\Exception $e) {
                                echo '0';
                            }
                        @endphp
                    </p>
                    <p class="text-xs text-gray-400 mt-1">ريال يمني</p>
                </div>
                <i class="fas fa-chart-simple text-3xl text-purple-500"></i>
            </div>
        </div>
        
        <!-- بطاقة المديونية -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي المديونية</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format(\App\Models\Distributor::sum('debt')) }}</p>
                    <p class="text-xs text-gray-400 mt-1">غير مسدد</p>
                </div>
                <i class="fas fa-credit-card text-3xl text-yellow-500"></i>
            </div>
        </div>
        
        <!-- بطاقة البقالات -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-indigo-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">عدد البقالات</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Distributor::count() }}</p>
                    <p class="text-xs text-gray-400 mt-1">شريك تعاون</p>
                </div>
                <i class="fas fa-store text-3xl text-indigo-500"></i>
            </div>
        </div>
        
        <!-- بطاقة عدد العملاء -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-cyan-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">عدد العملاء</p>
                    <p class="text-2xl font-bold text-gray-800">
                        @php
                            try {
                                $customersCount = \App\Models\Customer::count();
                                echo number_format($customersCount);
                            } catch (\Exception $e) {
                                echo '0';
                            }
                        @endphp
                    </p>
                    <p class="text-xs text-gray-400 mt-1">عميل</p>
                </div>
                <i class="fas fa-users text-3xl text-cyan-500"></i>
            </div>
        </div>
        
        <!-- بطاقة الاشتراكات النشطة -->
        <div class="bg-white rounded-xl p-4 shadow-md border-r-4 border-emerald-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">اشتراكات نشطة</p>
                    <p class="text-2xl font-bold text-gray-800">
                        @php
                            try {
                                $activeSubscriptions = \App\Models\CustomerSubscription::where('status', 'active')
                                    ->where('end_date', '>', now())
                                    ->count();
                                echo number_format($activeSubscriptions);
                            } catch (\Exception $e) {
                                echo '0';
                            }
                        @endphp
                    </p>
                    <p class="text-xs text-gray-400 mt-1">اشتراك</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-emerald-500"></i>
            </div>
        </div>
    </div>
    @else
    <!-- رسالة للمساعد -->
    <div class="bg-yellow-50 border-r-4 border-yellow-500 p-4 rounded-lg text-center">
        <i class="fas fa-lock text-yellow-600 text-2xl mb-2 block"></i>
        <p class="text-yellow-800 font-medium">الإحصائيات متاحة للأدمن فقط</p>
        <p class="text-yellow-600 text-sm mt-1">يمكنك إدارة المخزون والمبيعات والمدفوعات</p>
    </div>
    @endif
    
    <!-- عرض المخزون حسب نوع الكرت (يظهر للجميع) -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-green-50 px-5 py-3 border-b border-green-200">
            <h3 class="font-bold text-green-700">
                <i class="fas fa-boxes ml-2"></i> المخزون حسب نوع الكرت
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">نوع الكرت</th>
                        <th class="px-4 py-3">سعر الشراء</th>
                        <th class="px-4 py-3">سعر البيع</th>
                        <th class="px-4 py-3">الكمية المتوفرة</th>
                        <th class="px-4 py-3">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $cardTypes = \App\Models\CardType::orderBy('name')->get();
                    @endphp
                    
                    @forelse($cardTypes as $index => $card)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $card->name }}</td>
                            <td class="px-4 py-3">{{ number_format($card->purchase_price) }} ريال</td>
                            <td class="px-4 py-3">{{ number_format($card->selling_price) }} ريال</td>
                            <td class="px-4 py-3">
                                <span class="font-bold {{ $card->stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($card->stock) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($card->stock < 5 && $card->stock > 0)
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🔴 مخزون حرج</span>
                                @elseif($card->stock < 10 && $card->stock > 0)
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⚠️ مخزون منخفض</span>
                                @elseif($card->stock == 0)
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❌ نفد من المخزون</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ متوفر</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-2 block"></i>
                                لا توجد أنواع كروت. أضف نوع كرت أولاً
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- أزرار سريعة -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        <a href="{{ route('inventory.index') }}" 
           class="bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-boxes ml-2"></i> إدارة المخزون
        </a>
        
        <a href="{{ route('distribution.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-truck ml-2"></i> توزيع كروت
        </a>
        
        <a href="{{ route('sales.create') }}" 
           class="bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-shopping-cart ml-2"></i> تسجيل بيع
        </a>
        
        <a href="{{ route('payments.create') }}" 
           class="bg-yellow-600 hover:bg-yellow-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-money-bill ml-2"></i> تسديد دفعة
        </a>
        
        <!-- ===== أزرار نظام الاشتراكات ===== -->
        <a href="{{ route('subscriptions.create') }}" 
           class="bg-teal-600 hover:bg-teal-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-wifi ml-2"></i> بيع اشتراك
        </a>
        
        <a href="{{ route('subscriptions.customers') }}" 
           class="bg-cyan-600 hover:bg-cyan-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-users ml-2"></i> إدارة العملاء
        </a>
        
        <!-- تقارير الاشتراكات (للأدمن فقط) -->
        @if(Auth::user()->isAdmin())
        <a href="{{ route('subscriptions.report') }}" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-chart-line ml-2"></i> تقارير الاشتراكات
        </a>
        @endif
        
        <a href="{{ route('subscriptions.expired') }}" 
           class="bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-clock ml-2"></i> اشتراكات منتهية
        </a>
        <!-- ===== نهاية أزرار الاشتراكات ===== -->
        
        <a href="{{ route('distributors.index') }}" 
           class="bg-indigo-600 hover:bg-indigo-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-store ml-2"></i> إدارة البقالات
        </a>
        
        <!-- إحصائيات البقالات (للأدمن فقط) -->
        @if(Auth::user()->isAdmin())
        <a href="{{ route('distributors.stats') }}" 
           class="bg-pink-600 hover:bg-pink-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-chart-pie ml-2"></i> إحصائيات البقالات
        </a>
        @endif
        
        <!-- التقارير (للأدمن فقط) -->
        @if(Auth::user()->isAdmin())
        <a href="{{ route('reports.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white py-3 px-4 rounded-xl font-medium transition btn-touch shadow text-center">
            <i class="fas fa-chart-bar ml-2"></i> التقارير
        </a>
        @endif
    </div>
    
    <!-- تنبيهات -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-red-50 px-5 py-3 border-b border-red-200">
            <h3 class="font-bold text-red-700">
                <i class="fas fa-bell ml-2"></i> التنبيهات
            </h3>
        </div>
        <div class="divide-y divide-gray-100">
            @php
                $lowStockCards = \App\Models\CardType::where('stock', '<', 10)->get();
            @endphp
            
            @forelse($lowStockCards as $card)
                <div class="px-5 py-3 flex items-start gap-3">
                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-1"></i>
                    <div class="flex-1">
                        <p class="text-gray-800">⚠️ مخزون {{ $card->name }} أقل من 10 كروت (متبقي {{ $card->stock }})</p>
                        <p class="text-xs text-gray-400">يحتاج إلى إعادة تخزين</p>
                    </div>
                </div>
            @empty
                <div class="px-5 py-3 flex items-start gap-3">
                    <i class="fas fa-check-circle text-green-500 mt-1"></i>
                    <div class="flex-1">
                        <p class="text-gray-800">✅ جميع أنواع الكروت متوفرة بكميات جيدة</p>
                        <p class="text-xs text-gray-400">لا توجد تنبيهات</p>
                    </div>
                </div>
            @endforelse
            
            @php
                $debtors = \App\Models\Distributor::where('debt', '>', 0)->get();
            @endphp
            
            @foreach($debtors as $debtor)
                <div class="px-5 py-3 flex items-start gap-3">
                    <i class="fas fa-clock text-orange-500 mt-1"></i>
                    <div class="flex-1">
                        <p class="text-gray-800">⏰ بقالة {{ $debtor->name }} عليها {{ number_format($debtor->debt) }} ريال</p>
                        <p class="text-xs text-gray-400">يحتاج إلى متابعة السداد</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- جدول آخر المبيعات -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-bold text-gray-700">
                <i class="fas fa-receipt ml-2"></i> آخر المبيعات
            </h3>
            <a href="{{ route('sales.report') }}" class="text-sm text-green-600">عرض الكل <i class="fas fa-arrow-left mr-1"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">رقم الفاتورة</th>
                        <th class="px-4 py-3">البقالة</th>
                        <th class="px-4 py-3">الكرت</th>
                        <th class="px-4 py-3">الكمية</th>
                        <th class="px-4 py-3">المبلغ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @php
                        $recentSales = \App\Models\Sale::with(['distributor', 'cardType'])
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp
                    
                    @forelse($recentSales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $sale->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $sale->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $sale->distributor->name }}</td>
                            <td class="px-4 py-3">{{ $sale->cardType->name }}</td>
                            <td class="px-4 py-3">{{ number_format($sale->quantity) }}</td>
                            <td class="px-4 py-3 text-green-600 font-bold">{{ number_format($sale->total_amount) }} ريال</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                                لا توجد مبيعات حتى الآن
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
</div>
@endsection