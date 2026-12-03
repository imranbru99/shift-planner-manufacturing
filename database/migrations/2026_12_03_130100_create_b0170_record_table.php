<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0170_record', function (Blueprint $table) {
            $table->id();
            $table->string('work_order_no');
            $table->string('batch_code');
            $table->unsignedInteger('qty_good')->default(0);
            $table->boolean('released')->default(false);
            $table->date('due_on')->nullable();
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0170_record');
    }
};
