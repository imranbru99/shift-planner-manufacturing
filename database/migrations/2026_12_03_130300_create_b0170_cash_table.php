<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0170_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('issued_on')->nullable();
            $table->date('due_on')->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('currency_code');
            $table->text('money_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0170_cash');
    }
};
