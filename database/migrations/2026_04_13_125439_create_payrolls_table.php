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
            $table->string('emp_code', 10);
            $table->unsignedInteger('year');
            $table->unsignedInteger('month');
            $table->unsignedInteger('basesalary');
            $table->unsignedInteger('workeddays');
            $table->unsignedInteger('workedhours');
            $table->decimal('salworkedhours', 10, 2);
            $table->decimal('salworkedhoursawarded', 10, 2);
            $table->decimal('bonusfidelity', 10, 2);
            $table->decimal('bonustransport', 10, 2);
            $table->unsignedInteger('overtimehours');
            $table->unsignedInteger('overtimepay');
            $table->unsignedInteger('vacationhours');
            $table->unsignedInteger('vacationepay');
            $table->unsignedInteger('paidleavedays');
            $table->unsignedInteger('unpaidleavedays');
            $table->unsignedInteger('mealticketsnet');
            $table->decimal('brut', 10, 2);
            $table->decimal('cas', 10, 2);
            $table->decimal('cass', 10, 2);
            $table->decimal('tax', 10, 2);
            $table->decimal('netincome', 10, 2);
            $table->decimal('underxyear', 10, 2);
            $table->decimal('personcare', 10, 2);
            $table->decimal('childstudy', 10, 2);
            $table->decimal('taxableincome', 10, 2);
            $table->decimal('netsalary', 10, 2);
            $table->unsignedInteger('advancesalary');
            $table->decimal('remainsalary', 10, 2);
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
