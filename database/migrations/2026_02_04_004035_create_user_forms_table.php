<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_forms', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id'); // owner of the form
            $table->string('name');
            $table->text('description')->nullable();

            // Full Form-JS schema stored as JSONB
            $table->jsonb('schema_json');

            // Flags
            $table->boolean('is_public')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_forms');
    }
};
