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
            $table->string('usercode', 45)->unique();
            $table->string('name', 100);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('userstatus', 45);
            $table->string('roleid', 45);
            $table->unsignedInteger('depid');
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
                'usercode' => '000',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123456'),
                'userstatus' => 'Enabled',
                'roleid' => 'Admin',
                'depid' => '1',
                'language' => 'en',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'HR',
                'usercode' => '001',
                'email' => 'hr@admin.com',
                'password' => Hash::make('hr123456'),
                'userstatus' => 'Enabled',
                'roleid' => 'HR',
                'depid' => '2',
                'language' => 'en',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'Manager',
                'usercode' => '002',
                'email' => 'manager@admin.com',
                'password' => Hash::make('manager123456'),
                'userstatus' => 'Enabled',
                'roleid' => 'Manager',
                'depid' => '1',
                'language' => 'en',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'User',
                'usercode' => '003',
                'email' => 'user@admin.com',
                'password' => Hash::make('user123456'),
                'userstatus' => 'Enabled',
                'roleid' => 'User',
                'depid' => '1',
                'language' => 'en',
                'created_by' => '1',
                'updated_by' => '1',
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
