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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');

            // contract number
            $table->string('contract_number');

            // contract type
            $table->string('contract_type', 10);

            // contract period
            $table->string('start_date');
            $table->string('end_date')->nullable();

            // salary
            $table->decimal('base_salary', 10, 2); // brut
            $table->unsignedInteger('currency');

            // working rules
            $table->unsignedInteger('pay_per_hour');

            // overtime rules (optional)
            $table->decimal('overtime_rate', 5, 2);            

            // status
            $table->string('status', 8);

            // note
            $table->string('note', 150);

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
        Schema::dropIfExists('contracts');
    }
};
