<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_form_submissions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('form_id');
            $table->unsignedBigInteger('user_id')->nullable(); // optional: anonymous submissions

            // Form Submission
            // Full Form-JS data stored as JSONB
            $table->jsonb('submission_json');
            $table->timestamp('submitted_at')->useCurrent();

            // Flags
            $table->boolean('is_public')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->foreign('form_id')
                ->references('id')
                ->on('user_forms')
                ->onDelete('cascade');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_form_submissions');
    }
};
