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
        Schema::create('benefits', function (Blueprint $table) {
            $table->id();
            $table->string('benefit_date', 19);
            $table->string('name', 45)->unique();
            $table->string('benefit_code', 10)->unique();
            $table->string('is_cas', 3);
            $table->string('is_cass', 3);
            $table->string('is_taxable', 3);            
            $table->decimal('amount', 10, 2);
            $table->string('calc_type', 10);
            $table->string('status', 8);           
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
        Schema::dropIfExists('benefits');
    }
};
