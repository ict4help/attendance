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
        Schema::create('departments', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('depname', 45)->unique()->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('departments')->insert(
            array(
                [
                'id' => '1',
                'depname' => 'ICT',
                'created_at' => Now()
                ],
                [
                'id' => '2',
                'depname' => 'HR',
                'created_at' => Now()
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
