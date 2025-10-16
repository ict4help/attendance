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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->string('userid', 4)->nullable();
            $table->string('userdepid', 3)->nullable();
            $table->string('leavetypeid', 3)->nullable();
            $table->string('leavestatus', 10)->nullable();
            $table->string('leavedatefrom', 20)->nullable();
            $table->string('leavedatefromnr', 20)->nullable();
            $table->string('leavedateto', 20)->nullable();
            $table->string('leavedatetonr', 20)->nullable();
            $table->string('reason', 45)->nullable();
            $table->string('approvedby', 4)->nullable();
            $table->string('approvedtime', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
