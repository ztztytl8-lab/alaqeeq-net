@extends('layouts.app')

@section('title', 'إدارة البقالات')

@section('content')
<div class="space-y-6">
    
    <!-- عنوان الصفحة -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-store text-blue-600 ml-2"></i>
                إدارة البقالات والموزعين
            </h2>
            <p class="text-gray-500 mt-1">إضافة، تعديل، وحذف البقالات</p>
        </div>
        <a href="{{ route('distributors.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl transition btn-touch shadow">
            <i class="fas fa-plus ml-2"></i>
            إضافة بقالة جديدة
        </a>
    </div>

    <!-- رسائل النجاح والخطأ -->
    @if(session('success'))
        <div class="bg-green-50 border-r-4 border-green-500 text-green-800 p-4 rounded-lg">
            <i class="fas fa-check-circle ml-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-r-4 border-red-500 text-red-800 p-4 rounded-lg">
            <i class="fas fa-exclamation-triangle ml-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- جدول البقالات -->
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
                        <th class="px-4 py-3">الحالة</th>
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
                                @if($distributor->debt > 0)
                                    <span class="text-red-600 font-bold">{{ number_format($distributor->debt) }} ريال</span>
                                @else
                                    <span class="text-green-600">0 ريال</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($distributor->debt > 0)
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">
                                        🔴 عليه دين
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">
                                        ✅ لا دين عليه
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('distributors.edit', $distributor->id) }}" 
                                       class="text-blue-600 hover:text-blue-800 p-2">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteDistributor({{ $distributor->id }}, '{{ $distributor->name }}')" 
                                            class="text-red-600 hover:text-red-800 p-2">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-store-slash text-4xl mb-2 block"></i>
                                لا توجد بقالات. أضف بقالة جديدة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- نموذج حذف مخفي -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteDistributor(id, name) {
    if (confirm('⚠️ هل أنت متأكد من حذف بقالة "' + name + '"؟')) {
        const form = document.getElementById('deleteForm');
        form.action = '/distributors/' + id;
        form.submit();
    }
}
</script>
@endsection