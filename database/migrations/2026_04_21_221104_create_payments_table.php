<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distributor_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2); // المبلغ المدفوع
            $table->decimal('remaining_debt', 10, 2); // المديونية المتبقية بعد الدفع
            $table->enum('payment_method', ['cash', 'transfer'])->default('cash'); // نقدي أو تحويل
            $table->string('receipt_number')->unique(); // رقم الإيصال
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};