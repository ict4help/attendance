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
            $table->unsignedInteger('userid');
            $table->unsignedInteger('userdepid');
            $table->unsignedInteger('leavetypeid');
            $table->string('leavestatus', 10);
            $table->string('leavedatefrom', 20);
            $table->string('leavedatefromnr', 20);
            $table->string('leavedateto', 20);
            $table->string('leavedatetonr', 20);
            $table->unsignedInteger('leavedayscount');
            $table->string('reason', 45);
            $table->unsignedInteger('approvedby')->nullable();
            $table->string('approvedtime', 45)->nullable();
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
        Schema::dropIfExists('leaves');
    }
};
