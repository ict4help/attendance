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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->unsignedInteger('year');
            $table->unsignedInteger('month');
            $table->unsignedInteger('workedhours');
            $table->unsignedInteger('overtime');
            $table->unsignedInteger('paidleavedays');
            $table->unsignedInteger('unpaidleavedays');
            $table->unsignedInteger('mealticketsnet');
            $table->decimal('brut', 10, 2);
            $table->decimal('tax', 10, 2);
            $table->decimal('net', 10, 2);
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
        Schema::dropIfExists('payrolls');
    }
};
