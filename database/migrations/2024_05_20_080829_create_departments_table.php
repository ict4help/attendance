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
            $table->id();
            $table->string('name', 45)->unique();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('departments')->insert(
            array(
                [
                'id' => '1',
                'name' => 'ICT',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'id' => '2',
                'name' => 'HR',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'id' => '3',
                'name' => 'USER',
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
        Schema::dropIfExists('departments');
    }
};
