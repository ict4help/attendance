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
        Schema::create('contract_annexes', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('contract_id');

            // contract period
            $table->string('start_date');
            $table->string('end_date')->nullable();

            // status
            $table->string('status', 8);

            // salary
            $table->decimal('base_salary', 10, 2); // brut
            $table->unsignedInteger('currency_id');
            $table->unsignedInteger('hours_per_day');

            // vacation days
            $table->unsignedInteger('vacation');

            // deduction
            $table->unsignedInteger('pers_care');
            $table->unsignedInteger('child_study');

            // increased fidelity
            $table->unsignedInteger('fidelity');

            // increased transport
            $table->unsignedInteger('transport');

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
        Schema::dropIfExists('contract_annexes');
    }
};
