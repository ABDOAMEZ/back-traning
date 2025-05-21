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
        Schema::create('training_requests', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('trainee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('institute_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('commune_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('cv_file');
            $table->string('application_letter_file');
            $table->string('responsble')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected','completed'])->default('pending');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('specialty')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_activity')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('national_id')->nullable();
            $table->string('national_id_image_front')->nullable();
            $table->string('national_id_image_back')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('training_requests');
    }
};
