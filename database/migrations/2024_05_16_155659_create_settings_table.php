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
        Schema::create('settings', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('appname', 45)->nullable();
            $table->string('appstatus', 45)->nullable();
            $table->longText('googleanalytic')->nullable();
            $table->string('googleanalyticstatus', 45)->nullable();
            $table->string('googleanalyticstatusnr', 2)->nullable();
            $table->string('updatedby', 45)->nullable();

            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Attendance',
                'appstatus' => 'Disabled',
                'googleanalyticstatus' => 'Disabled',
                'googleanalyticstatusnr' => '0',
                'created_at' => Now()
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
