@extends('layouts.app')

@section('title', 'المخزون')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-boxes text-green-600 ml-2"></i>
                إدارة المخزون
            </h2>
            <p class="text-gray-500 mt-1">عرض وإدارة كروت الإنترنت</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('inventory.create') }}" 
               class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                <i class="fas fa-plus ml-2"></i>
                إضافة كمية جديدة
            </a>
            <button onclick="showAddTypeModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
                <i class="fas fa-tag ml-2"></i>
                إضافة نوع كرت
            </button>
        </div>
    </div>

    <!-- رسالة نجاح -->
    @if(session('success'))
        <div class="bg-green-50 border-r-4 border-green-500 text-green-800 p-4 rounded-lg">
            <i class="fas fa-check-circle ml-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- رسالة خطأ -->
    @if(session('error'))
        <div class="bg-red-50 border-r-4 border-red-500 text-red-800 p-4 rounded-lg">
            <i class="fas fa-exclamation-triangle ml-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- جدول المخزون -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 text-gray-600 text-sm">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">نوع الكرت</th>
                        <th class="px-4 py-3">سعر الشراء</th>
                        <th class="px-4 py-3">سعر البيع</th>
                        <th class="px-4 py-3">هامش الربح</th>
                        <th class="px-4 py-3">الكمية المتوفرة</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($cardTypes as $index => $card)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $card->name }}</td>
                            <td class="px-4 py-3">{{ number_format($card->purchase_price) }} ريال</td>
                            <td class="px-4 py-3">{{ number_format($card->selling_price) }} ريال</td>
                            <td class="px-4 py-3 text-green-600">
                                {{ number_format($card->selling_price - $card->purchase_price) }} ريال
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-bold {{ $card->stock < 10 ? 'text-red-600' : 'text-gray-800' }}">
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
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button onclick="showEditModal({{ $card->id }}, '{{ $card->name }}', {{ $card->purchase_price }}, {{ $card->selling_price }})" 
                                            class="text-blue-600 hover:text-blue-800 p-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="showDeleteModal({{ $card->id }}, '{{ $card->name }}')" 
                                            class="text-red-600 hover:text-red-800 p-2">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-2 block"></i>
                                لا توجد أنواع كروت. أضف نوع كرت أولاً
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- مودال إضافة نوع كرت جديد -->
<div id="addTypeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">إضافة نوع كرت جديد</h3>
            <button onclick="closeModal('addTypeModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="{{ route('inventory.store-type') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 mb-2">اسم الكرت</label>
                    <input type="text" name="name" required 
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="مثال: كرت 1000">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">سعر الشراء (من المزود)</label>
                    <input type="number" name="purchase_price" required step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="0.00">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">سعر البيع (للبقالة)</label>
                    <input type="number" name="selling_price" required step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="0.00">
                </div>
                <button type="submit" 
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition btn-touch">
                    <i class="fas fa-save ml-2"></i>
                    حفظ النوع
                </button>
            </div>
        </form>
    </div>
</div>

<!-- مودال تعديل السعر -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">تعديل أسعار <span id="editCardName"></span></h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 mb-2">سعر الشراء (من المزود)</label>
                    <input type="number" name="purchase_price" id="editPurchasePrice" required step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">سعر البيع (للبقالة)</label>
                    <input type="number" name="selling_price" id="editSellingPrice" required step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <button type="submit" 
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition btn-touch">
                    <i class="fas fa-save ml-2"></i>
                    تحديث الأسعار
                </button>
            </div>
        </form>
    </div>
</div>

<!-- مودال حذف نوع كرت -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-red-600">
                <i class="fas fa-exclamation-triangle ml-2"></i>
                حذف نوع كرت
            </h3>
            <button onclick="closeModal('deleteModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="text-center">
            <i class="fas fa-trash-alt text-red-500 text-5xl mb-4"></i>
            <p class="text-gray-700 mb-2">هل أنت متأكد من حذف نوع الكرت <span id="deleteCardName" class="font-bold text-red-600"></span>؟</p>
            <p class="text-gray-500 text-sm mb-4">لا يمكن التراجع عن هذا الإجراء</p>
        </div>
        
        <form id="deleteForm" method="POST" class="flex gap-3">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition">
                <i class="fas fa-trash ml-2"></i>
                نعم، حذف
            </button>
            <button type="button" onclick="closeModal('deleteModal')" 
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg transition">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </button>
        </form>
    </div>
</div>

<script>
function showAddTypeModal() {
    document.getElementById('addTypeModal').classList.remove('hidden');
    document.getElementById('addTypeModal').classList.add('flex');
}

function showEditModal(id, name, purchasePrice, sellingPrice) {
    document.getElementById('editCardName').innerText = name;
    document.getElementById('editPurchasePrice').value = purchasePrice;
    document.getElementById('editSellingPrice').value = sellingPrice;
    document.getElementById('editForm').action = '/inventory/' + id;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function showDeleteModal(id, name) {
    document.getElementById('deleteCardName').innerText = name;
    document.getElementById('deleteForm').action = '/inventory/' + id;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('flex');
    document.getElementById(modalId).classList.add('hidden');
}

// إغلاق المودال عند الضغط خارج المحتوى
window.onclick = function(event) {
    if (event.target.classList.contains('fixed')) {
        event.target.classList.remove('flex');
        event.target.classList.add('hidden');
    }
}
</script>
@endsection