<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\CardType;
use App\Models\DistributorCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{
    // عرض صفحة توزيع الكروت
    public function create()
    {
        $distributors = Distributor::orderBy('name')->get();
        $cardTypes = CardType::where('stock', '>', 0)->orderBy('name')->get();
        return view('distribution.create', compact('distributors', 'cardTypes'));
    }

    // توزيع الكروت على البقالة
    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required|exists:distributors,id',
            'card_type_id' => 'required|exists:card_types,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,credit',
        ]);

        DB::beginTransaction();
        
        try {
            $distributor = Distributor::findOrFail($request->distributor_id);
            $cardType = CardType::findOrFail($request->card_type_id);
            
            // التحقق من وجود كمية كافية في المخزون
            if ($cardType->stock < $request->quantity) {
                return back()->with('error', "⚠️ المخزون غير كافٍ! المتوفر: {$cardType->stock} كرت من نوع {$cardType->name}");
            }
            
            // حساب التكلفة الإجمالية
            $totalCost = $cardType->selling_price * $request->quantity;
            
            // 1. خصم الكمية من المخزون الرئيسي
            $cardType->stock -= $request->quantity;
            $cardType->save();
            
            // 2. إضافة الكمية إلى رصيد البقالة
            $distributorCard = DistributorCard::where('distributor_id', $distributor->id)
                ->where('card_type_id', $cardType->id)
                ->first();
            
            if ($distributorCard) {
                $distributorCard->stock += $request->quantity;
                $distributorCard->save();
            } else {
                DistributorCard::create([
                    'distributor_id' => $distributor->id,
                    'card_type_id' => $cardType->id,
                    'stock' => $request->quantity,
                ]);
            }
            
            // 3. إذا كان الدفع آجلاً، أضف المبلغ إلى مديونية البقالة
            if ($request->payment_method == 'credit') {
                $distributor->debt += $totalCost;
                $distributor->save();
            }
            
            DB::commit();
            
            $paymentMethodText = $request->payment_method == 'cash' ? 'دفع نقدي' : 'دفع آجل (أضيف للمديونية)';
            
            return redirect()->route('distribution.create')
                ->with('success', "✅ تم توزيع {$request->quantity} كرت من نوع {$cardType->name} على {$distributor->name} بنجاح - {$paymentMethodText}");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    // عرض أرصدة البقالات
    public function balances()
    {
        $balances = DistributorCard::with(['distributor', 'cardType'])
            ->orderBy('distributor_id')
            ->get();
        
        return view('distribution.balances', compact('balances'));
    }
}