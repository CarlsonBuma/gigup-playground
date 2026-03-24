<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_access')) return;
        Schema::create('user_access', function (Blueprint $table) {
            
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('access_token')->nullable()->index();

            // Access
            $table->boolean('is_active')->default(false);
            $table->timestamp('expiration_date')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('storage_limit_gb', 8, 2)->nullable();
         
            // Logs
            $table->string('status')->nullable();
            $table->string('message')->nullable();
            $table->timestamps();
            $table->foreign('user_id')
                ->references('id')
                ->on('public.users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_access');
    }
};
