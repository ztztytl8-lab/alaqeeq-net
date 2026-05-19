<?php

namespace App\Http\Controllers;

use App\Models\CardType;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // عرض صفحة المخزون
    public function index()
    {
        $cardTypes = CardType::orderBy('id')->get();
        return view('inventory.index', compact('cardTypes'));
    }

    // عرض صفحة إضافة كمية جديدة
    public function create()
    {
        $cardTypes = CardType::all();
        return view('inventory.create', compact('cardTypes'));
    }

    // حفظ كمية جديدة
    public function store(Request $request)
    {
        $request->validate([
            'card_type_id' => 'required|exists:card_types,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cardType = CardType::findOrFail($request->card_type_id);
        $cardType->stock += $request->quantity;
        $cardType->save();

        return redirect()->route('inventory.index')
            ->with('success', '✅ تم إضافة ' . $request->quantity . ' كرت من نوع ' . $cardType->name . ' بنجاح');
    }

    // عرض صفحة تعديل السعر
    public function edit($id)
    {
        $cardType = CardType::findOrFail($id);
        return view('inventory.edit', compact('cardType'));
    }

    // تحديث السعر
    public function update(Request $request, $id)
    {
        $request->validate([
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
        ]);

        $cardType = CardType::findOrFail($id);
        $cardType->purchase_price = $request->purchase_price;
        $cardType->selling_price = $request->selling_price;
        $cardType->save();

        return redirect()->route('inventory.index')
            ->with('success', '✅ تم تحديث أسعار ' . $cardType->name . ' بنجاح');
    }
// حذف نوع كرت
public function destroy($id)
{
    $cardType = CardType::findOrFail($id);
    
    // التحقق من وجود مبيعات لهذا الكرت
    $hasSales = \App\Models\Sale::where('card_type_id', $id)->exists();
    if ($hasSales) {
        return redirect()->route('inventory.index')
            ->with('error', '⚠️ لا يمكن حذف ' . $cardType->name . ' لأن هناك مبيعات مسجلة عليه');
    }
    
    // التحقق من وجود توزيع لهذا الكرت على بقالات
    $hasDistribution = \App\Models\DistributorCard::where('card_type_id', $id)->exists();
    if ($hasDistribution) {
        return redirect()->route('inventory.index')
            ->with('error', '⚠️ لا يمكن حذف ' . $cardType->name . ' لأنه موزع على بقالات');
    }
    
    $name = $cardType->name;
    $cardType->delete();
    
    return redirect()->route('inventory.index')
        ->with('success', '✅ تم حذف ' . $name . ' بنجاح');
}
    // إضافة نوع كرت جديد
    public function storeType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:card_types,name',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
        ]);

        CardType::create([
            'name' => $request->name,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'stock' => 0,
        ]);

        return redirect()->route('inventory.index')
            ->with('success', '✅ تم إضافة نوع كرت جديد: ' . $request->name);
    }
}