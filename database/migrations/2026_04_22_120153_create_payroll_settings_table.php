<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_date', 19)->unique();
            $table->string('status', 8); 
            $table->decimal('cas', 5, 2);
            $table->decimal('cass', 5, 2);
            $table->decimal('tax', 5, 2);
            $table->unsignedInteger('base_salary');
            $table->unsignedInteger('meal_ticket');
            $table->unsignedInteger('salary_advance');
            $table->unsignedInteger('gift_ticket');
            $table->unsignedInteger('is_under_years');
            $table->unsignedInteger('under_years_tax');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_settings');
    }
};
