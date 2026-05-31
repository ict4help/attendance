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
        Schema::create('payroll_snapshots', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('emp_code');
            $table->unsignedInteger('year');
            $table->unsignedInteger('month');

            $table->unsignedInteger('contract_id');
            $table->unsignedInteger('contract_annex_id');

            // 🔥 exact copy of final payroll
            $table->json('snapshot_data');

            $table->timestamp('generated_at');

            // audit
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');

            $table->timestamps();

            $table->unique(['emp_code', 'year', 'month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_snapshots');
    }
};
