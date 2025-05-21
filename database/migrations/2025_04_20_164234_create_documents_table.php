<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_request_id')->constrained('training_requests')->onDelete('cascade');
            $table->enum('type', ['contract', 'evaluation', 'response']);
            $table->string('file_path');
            $table->string('stagaire_signature')->nullable();
            $table->string('institute_signature')->nullable();
            $table->string('commune_signature')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};
