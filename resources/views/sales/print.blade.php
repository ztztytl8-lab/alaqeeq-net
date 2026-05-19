<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إيصال بيع - {{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: white;
        }
        
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            text-align: center;
            padding: 20px;
        }
        
        .logo {
            font-size: 30px;
            margin-bottom: 10px;
        }
        
        .title {
            font-size: 18px;
            font-weight: bold;
        }
        
        .receipt-number {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .content {
            padding: 20px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #eee;
        }
        
        .label {
            color: #666;
            font-size: 14px;
        }
        
        .value {
            font-weight: bold;
            color: #333;
        }
        
        .amount {
            font-size: 24px;
            color: #7c3aed;
        }
        
        .footer {
            background: #f9fafb;
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #eee;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        
        .no-print {
            text-align: center;
            margin-top: 20px;
        }
        
        button {
            background: #7c3aed;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            margin: 0 5px;
        }
        
        button.close {
            background: #6b7280;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <div class="logo">
                <i class="fas fa-wifi"></i>
            </div>
            <div class="title">شبكة العقيق نت</div>
            <div class="title" style="font-size: 14px; margin-top: 5px;">إيصال بيع</div>
            <div class="receipt-number">رقم: {{ $sale->invoice_number }}</div>
        </div>
        
        <div class="content">
            <div class="row">
                <span class="label">التاريخ:</span>
                <span class="value">{{ $sale->created_at->format('Y-m-d') }}</span>
            </div>
            <div class="row">
                <span class="label">البقالة:</span>
                <span class="value">{{ $sale->distributor->name }}</span>
            </div>
            <div class="row">
                <span class="label">نوع الكرت:</span>
                <span class="value">{{ $sale->cardType->name }}</span>
            </div>
            <div class="row">
                <span class="label">الكمية:</span>
                <span class="value">{{ number_format($sale->quantity) }} كرت</span>
            </div>
            <div class="row">
                <span class="label">سعر الوحدة:</span>
                <span class="value">{{ number_format($sale->unit_price) }} ريال</span>
            </div>
            
            <div style="margin: 20px 0; text-align: center;">
                <div class="label">الإجمالي</div>
                <div class="amount">{{ number_format($sale->total_amount) }} ريال</div>
            </div>
            
            @if($sale->notes)
            <div class="row">
                <span class="label">ملاحظات:</span>
                <span class="value">{{ $sale->notes }}</span>
            </div>
            @endif
        </div>
        
        <div class="footer">
            <div>شكراً لثقتكم بخدمات شبكة العقيق نت</div>
            <div style="font-size: 10px; margin-top: 5px;">هذا الإيصال صادر إلكترونياً</div>
        </div>
    </div>
    
    <div class="no-print">
        <button onclick="window.print()">🖨️ طباعة</button>
        <button class="close" onclick="window.close()">✖️ إغلاق</button>
    </div>
</body>
</html>