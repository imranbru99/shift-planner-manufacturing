<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0170_diary', function (Blueprint $table) {
            $table->id();
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->text('entry_body')->nullable();
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0170_diary');
    }
};
