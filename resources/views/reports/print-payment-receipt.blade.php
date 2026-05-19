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
            background: #f0f2f5;
        }
        
        .receipt {
            max-width: 450px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            text-align: center;
            padding: 25px 20px;
        }
        
        .logo {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .network-name {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .receipt-title {
            font-size: 16px;
            margin-top: 5px;
            opacity: 0.9;
        }
        
        .receipt-number {
            font-size: 12px;
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 10px;
        }
        
        .content {
            padding: 20px;
        }
        
        .info-section {
            background: #f9fafb;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #e5e7eb;
        }
        
        .row:last-child {
            border-bottom: none;
        }
        
        .label {
            color: #6b7280;
            font-size: 13px;
        }
        
        .value {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }
        
        .amount-section {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .amount-label {
            color: #059669;
            font-size: 14px;
            font-weight: 600;
        }
        
        .amount-value {
            font-size: 32px;
            font-weight: bold;
            color: #059669;
            margin-top: 5px;
        }
        
        .remaining-section {
            text-align: center;
            padding: 15px;
            background: #fef3c7;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .remaining-label {
            color: #d97706;
            font-size: 13px;
        }
        
        .remaining-value {
            font-size: 22px;
            font-weight: bold;
            color: #d97706;
            margin-top: 5px;
        }
        
        .remaining-value.paid {
            color: #059669;
        }
        
        .payment-method {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .method-cash {
            background: #fef3c7;
            color: #d97706;
        }
        
        .method-transfer {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .notes {
            background: #f9fafb;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .notes-title {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
        }
        
        .notes-text {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
        }
        
        .footer {
            background: #f9fafb;
            text-align: center;
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer p {
            font-size: 11px;
            color: #9ca3af;
            margin: 3px 0;
        }
        
        .signature {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e5e7eb;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #9ca3af;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print {
                display: none;
            }
            .receipt {
                box-shadow: none;
                max-width: 100%;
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
            padding: 12px 24px;
            border-radius: 12px;
            cursor: pointer;
            margin: 0 8px;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: scale(0.98);
        }
        
        button.close {
            background: #6b7280;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                📡
            </div>
            <div class="network-name">شبكة العقيق نت</div>
            <div class="receipt-title">إيصال سداد رسمي</div>
            <div class="receipt-number">{{ $payment->receipt_number }}</div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <!-- معلومات البقالة -->
            <div class="info-section">
                <div class="row">
                    <span class="label">📅 التاريخ</span>
                    <span class="value">{{ $payment->created_at->format('Y-m-d') }}</span>
                </div>
                <div class="row">
                    <span class="label">⏰ الوقت</span>
                    <span class="value">{{ $payment->created_at->format('h:i A') }}</span>
                </div>
                <div class="row">
                    <span class="label">🏪 البقالة</span>
                    <span class="value">{{ $payment->distributor->name }}</span>
                </div>
                <div class="row">
                    <span class="label">📍 المنطقة</span>
                    <span class="value">{{ $payment->distributor->area }}</span>
                </div>
                <div class="row">
                    <span class="label">📞 الجوال</span>
                    <span class="value">{{ $payment->distributor->phone }}</span>
                </div>
            </div>
            
            <!-- المبلغ المدفوع -->
            <div class="amount-section">
                <div class="amount-label">💵 المبلغ المدفوع</div>
                <div class="amount-value">{{ number_format($payment->amount) }} ريال</div>
            </div>
            
            <!-- طريقة الدفع -->
            <div style="text-align: center; margin: 15px 0;">
                <span class="payment-method {{ $payment->payment_method == 'cash' ? 'method-cash' : 'method-transfer' }}">
                    {{ $payment->payment_method == 'cash' ? '💰 دفع نقدي' : '🏦 تحويل بنكي' }}
                </span>
            </div>
            
            <!-- المديونية المتبقية -->
            <div class="remaining-section">
                <div class="remaining-label">📊 المديونية المتبقية</div>
                <div class="remaining-value {{ $payment->remaining_debt == 0 ? 'paid' : '' }}">
                    @if($payment->remaining_debt == 0)
                        ✅ تم السداد بالكامل
                    @else
                        {{ number_format($payment->remaining_debt) }} ريال
                    @endif
                </div>
            </div>
            
            <!-- ملاحظات -->
            @if($payment->notes)
            <div class="notes">
                <div class="notes-title">📝 ملاحظات</div>
                <div class="notes-text">{{ $payment->notes }}</div>
            </div>
            @endif
            
            <!-- توقيع -->
            <div class="signature">
                <span>ختم الشبكة</span>
                <span>توقيع المستلم</span>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>شكراً لثقتكم بخدمات شبكة العقيق نت</p>
            <p>هذا الإيصال صادر إلكترونياً ولا يحتاج توقيع</p>
            <p style="margin-top: 8px;">📞 خدمة العملاء: 777636186 </p>
        </div>
    </div>
    
    <!-- أزرار التحكم (تظهر فقط عند العرض، لا تظهر في الطباعة) -->
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()">
            🖨️ طباعة الإيصال
        </button>
        <button class="close" onclick="window.close()">
            ✖️ إغلاق النافذة
        </button>
    </div>
    
    <script>
        // طباعة تلقائية (اختياري - قم بإزالة التعليق إذا أردت الطباعة فتح الصفحة)
        // setTimeout(function() {
        //     window.print();
        // }, 500);
    </script>
</body>
</html>