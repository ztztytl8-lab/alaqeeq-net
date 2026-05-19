<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إيصال سداد - {{ $payment->receipt_number }}</title>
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
            background: linear-gradient(135deg, #059669, #10b981);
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
            color: #059669;
        }
        
        .remaining {
            font-size: 18px;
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
            background: #059669;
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
            <div class="title" style="font-size: 14px; margin-top: 5px;">إيصال سداد</div>
            <div class="receipt-number">رقم: {{ $payment->receipt_number }}</div>
        </div>
        
        <div class="content">
            <div class="row">
                <span class="label">التاريخ:</span>
                <span class="value">{{ $payment->created_at->format('Y-m-d') }}</span>
            </div>
            <div class="row">
                <span class="label">الوقت:</span>
                <span class="value">{{ $payment->created_at->format('h:i A') }}</span>
            </div>
            <div class="row">
                <span class="label">البقالة:</span>
                <span class="value">{{ $payment->distributor->name }}</span>
            </div>
            <div class="row">
                <span class="label">المنطقة:</span>
                <span class="value">{{ $payment->distributor->area }}</span>
            </div>
            <div class="row">
                <span class="label">الجوال:</span>
                <span class="value">{{ $payment->distributor->phone }}</span>
            </div>
            
            <div style="margin: 20px 0; text-align: center;">
                <div class="label">المبلغ المدفوع</div>
                <div class="amount">{{ number_format($payment->amount) }} ريال</div>
            </div>
            
            <div class="row">
                <span class="label">طريقة الدفع:</span>
                <span class="value">{{ $payment->payment_method == 'cash' ? 'نقدي' : 'تحويل بنكي' }}</span>
            </div>
            <div class="row">
                <span class="label">المديونية المتبقية:</span>
                <span class="value remaining" style="color: {{ $payment->remaining_debt > 0 ? '#dc2626' : '#059669' }}">
                    {{ number_format($payment->remaining_debt) }} ريال
                </span>
            </div>
            
            @if($payment->notes)
            <div class="row">
                <span class="label">ملاحظات:</span>
                <span class="value">{{ $payment->notes }}</span>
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
    
    <script>
        // طباعة تلقائية عند فتح الصفحة (اختياري)
        // window.print();
    </script>
</body>
</html>