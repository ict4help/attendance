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
        Schema::create('deduction_person_cares', function (Blueprint $table) {
            $table->id();
            $table->string('deduction_pc_date', 19);
            $table->unsignedInteger('income_gross_from');
            $table->unsignedInteger('income_gross_to');
            $table->decimal('nopc', 10, 2);
            $table->decimal('onepc', 10, 2);
            $table->decimal('twopc', 10, 2);
            $table->decimal('threepc', 10, 2);
            $table->decimal('fourpc', 10, 2);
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
        Schema::dropIfExists('deduction_person_cares');
    }
};
