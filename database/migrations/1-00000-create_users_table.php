<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            
            // Account
            $table->id();
            $table->string('name');
            $table->string('avatar', 255)->nullable();
            $table->string('email')->unique();
            $table->string('password');
            
            // Access
            $table->string('google_id')->nullable()->unique();
            $table->string('google_avatar')->nullable();
            
            // Flags
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_public')->default(false); 
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        // Authentication Tokens
        Schema::create('user_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade'); // Cascade delete

            $table->string('email')->nullable();
            $table->string('token', 64)->unique();
            $table->string('ability');

            $table->timestamp('revoked_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        // Authentication Sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade')
                ->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('user_tokens');
        Schema::dropIfExists('users');
    }
};
