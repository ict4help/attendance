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
        Schema::create('deductions', function (Blueprint $table) {
            $table->id();
            $table->string('deduction_date', 19);
            $table->string('name', 45)->unique();
            $table->string('deduction_code', 10)->unique();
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

        // Insert some stuff
        DB::table('deductions')->insert(
            array(
                [
                'deduction_date' => Now(),
                'name' => 'Person Care',
                'deduction_code' => 'PCARE',
                'is_cas' => 'NO',
                'is_cass' => 'NO',
                'is_taxable' => 'NO',
                'amount' => '1',
                'calc_type' => 'Fixed',
                'status' => 'Active',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'deduction_date' => Now(),
                'name' => 'Child Study',
                'deduction_code' => 'CSTUDY',
                'is_cas' => 'NO',
                'is_cass' => 'NO',
                'is_taxable' => 'NO',
                'amount' => '1',
                'calc_type' => 'Fixed',
                'status' => 'Active',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deductions');
    }
};
