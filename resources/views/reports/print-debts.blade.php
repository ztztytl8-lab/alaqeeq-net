<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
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
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #10b981;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #059669;
        }
        
        .title {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .info {
            color: #666;
            font-size: 12px;
            margin-top: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: right;
        }
        
        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        
        .total {
            margin-top: 20px;
            text-align: left;
            font-size: 16px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        
        .watermark {
            position: fixed;
            bottom: 20px;
            left: 20px;
            opacity: 0.1;
            font-size: 40px;
            z-index: -1;
        }
    </style>
</head>
<body>
    
    <div class="header">
        <div class="logo">
            <i class="fas fa-wifi"></i> شبكة العقيق نت
        </div>
        <div class="title">{{ $title }}</div>
        <div class="info">
            تاريخ الطباعة: {{ $printDate }}<br>
            @if($isSingle)
                تقرير مفصل لبقالة محددة
            @else
                تقرير شامل لجميع البقالات
            @endif
        </div>
    </div>
    
    @if($distributors->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم البقالة</th>
                    <th>المنطقة</th>
                    <th>رقم الجوال</th>
                    <th>المديونية (ريال)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distributors as $index => $distributor)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $distributor->name }}</td>
                        <td>{{ $distributor->area }}</td>
                        <td>{{ $distributor->phone }}</td>
                        <td style="color: {{ $distributor->debt > 0 ? 'red' : 'green' }}; font-weight: bold;">
                            {{ number_format($distributor->debt) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="total">
            إجمالي المديونية: <span style="color: red;">{{ number_format($totalDebt) }} ريال</span>
        </div>
        
        <div class="footer">
            <p>هذا التقرير صادر من نظام شبكة العقيق نت لإدارة كروت الإنترنت</p>
            <p>للتواصل: ...... | جميع الحقوق محفوظة © {{ date('Y') }}</p>
        </div>
    @else
        <div style="text-align: center; padding: 50px;">
            <h3>✅ لا توجد مديونية مستحقة</h3>
            <p>جميع البقالات قاموا بسداد مستحقاتهم</p>
        </div>
    @endif
    
    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" style="background: #059669; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer;">
            🖨️ طباعة التقرير
        </button>
        <button onclick="window.close()" style="background: #6b7280; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; margin-right: 10px;">
            ✖️ إغلاق
        </button>
    </div>
</body>
</html>