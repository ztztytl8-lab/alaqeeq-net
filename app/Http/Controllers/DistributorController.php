<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    // عرض قائمة البقالات
    public function index()
    {
        $distributors = Distributor::orderBy('name', 'asc')->get();
        return view('distributors.index', compact('distributors'));
    }

    // عرض صفحة إضافة بقالة جديدة
    public function create()
    {
        return view('distributors.create');
    }

    // حفظ بقالة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'debt' => 'nullable|numeric|min:0',
        ]);

        $distributor = Distributor::create([
            'name' => $request->name,
            'area' => $request->area,
            'phone' => $request->phone,
            'debt' => $request->debt ?? 0,
        ]);

        return redirect()->route('distributors.index')
            ->with('success', '✅ تم إضافة بقالة "' . $distributor->name . '" بنجاح');
    }

    // عرض صفحة تعديل بقالة
    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('distributors.edit', compact('distributor'));
    }

    // تحديث بيانات بقالة
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $distributor = Distributor::findOrFail($id);
        $distributor->update([
            'name' => $request->name,
            'area' => $request->area,
            'phone' => $request->phone,
        ]);

        return redirect()->route('distributors.index')
            ->with('success', '✅ تم تحديث بيانات "' . $distributor->name . '" بنجاح');
    }

    // حذف بقالة
    public function destroy($id)
    {
        $distributor = Distributor::findOrFail($id);
        $name = $distributor->name;
        
        // التحقق من وجود مديونية قبل الحذف
        if ($distributor->debt > 0) {
            return redirect()->route('distributors.index')
                ->with('error', '⚠️ لا يمكن حذف "' . $name . '" لأن عليه مديونية (' . number_format($distributor->debt) . ' ريال)');
        }
        
        $distributor->delete();
        
        return redirect()->route('distributors.index')
            ->with('success', '✅ تم حذف بقالة "' . $name . '" بنجاح');
    }

    // عرض إحصائيات البقالات
    public function stats()
    {
        $distributors = Distributor::all();
        $stats = [];
        $totalDistributed = 0;
        $totalSold = 0;
        $totalRemaining = 0;
        $totalReturned = 0;
        $totalDebt = 0;
        
        foreach ($distributors as $distributor) {
            // إجمالي الكروت الموزعة (من distributor_cards)
            $distributed = \App\Models\DistributorCard::where('distributor_id', $distributor->id)->sum('stock');
            
            // ✅ إجمالي الكروت المباعة (من sales)
            $sold = \App\Models\Sale::where('distributor_id', $distributor->id)->sum('quantity');
            
            // الكروت المتبقية
            $remaining = $distributed - $sold;
            
            // الكروت المرتجعة (يمكن تفعيلها لاحقاً)
            $returned = 0;
            
            $stats[$distributor->id] = [
                'id' => $distributor->id,
                'name' => $distributor->name,
                'area' => $distributor->area,
                'phone' => $distributor->phone,
                'distributed' => $distributed,
                'sold' => $sold,
                'remaining' => $remaining,
                'returned' => $returned,
                'debt' => $distributor->debt,
            ];
            
            $totalDistributed += $distributed;
            $totalSold += $sold;
            $totalRemaining += $remaining;
            $totalReturned += $returned;
            $totalDebt += $distributor->debt;
        }
        
        return view('distributors.stats', compact('stats', 'totalDistributed', 'totalSold', 'totalRemaining', 'totalReturned', 'totalDebt'));
    }
}