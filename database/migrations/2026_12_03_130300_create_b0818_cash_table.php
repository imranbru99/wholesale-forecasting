<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0818_cash', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code');
            $table->boolean('receipt_sent')->default(false);
            $table->string('currency_code');
            $table->text('money_note')->nullable();
            $table->date('issued_on')->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0818_cash');
    }
};
