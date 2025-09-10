<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Core info
            $table->string('category')->nullable(); // keep as string for now
            $table->enum('answer_type', ['yes_no', 'quantity', 'time'])->default('yes_no');
            $table->string('name');
            $table->text('description')->nullable();

            // Recurrence
            $table->enum('recurrence_type', [
                'daily', 
                'weekly', 
                'monthly', 
                'yearly', 
                'times_per_period', 
                'interval'
            ])->default('daily');

            $table->json('weekdays')->nullable();     // e.g. ["mon","wed","fri"]
            $table->json('month_days')->nullable();   // e.g. [1, 15, 30]
            $table->json('year_days')->nullable();    // e.g. ["2025-01-01","2025-12-25"]

            $table->integer('interval_value')->nullable(); // every X days/weeks
            $table->integer('times_per_period')->nullable(); // X times per week/month

            // Time frame
            $table->date('start_date')->default(now());
            $table->date('end_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
