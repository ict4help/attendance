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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('usercode', 10)->unique();
            $table->string('name', 45);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('status', 10);
            $table->string('roleid', 20);
            $table->unsignedInteger('depid');
            $table->unsignedInteger('salary');
            $table->unsignedInteger('vacation');
            $table->string('birthday', 10);
            $table->unsignedInteger('pers_care');
            $table->unsignedInteger('child_study');
            $table->string('language', 8);
            $table->rememberToken()->nullable();
            $table->unsignedInteger('created_by');
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                'name' => 'Admin',
                'usercode' => '0001',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123456'),
                'status' => 'Enabled',
                'roleid' => 'Admin',
                'depid' => '1',
                'salary' => '0',
                'vacation' => '0',
                'birthday' => '2000-01-01',
                'pers_care' => '0',
                'child_study' => '0',
                'language' => 'en',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'System',
                'usercode' => '0002',
                'email' => 'system@admin.com',
                'password' => Hash::make('RU$v6adSDr51yN66'),
                'status' => 'Disabled',
                'roleid' => 'User',
                'depid' => '3',
                'salary' => '0',
                'vacation' => '0',
                'birthday' => '2000-01-01',
                'pers_care' => '0',
                'child_study' => '0',
                'language' => 'en',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 45)->primary();
            $table->string('token', 100);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 100)->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
