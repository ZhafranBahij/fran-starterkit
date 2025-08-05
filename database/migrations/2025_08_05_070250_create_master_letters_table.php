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
        Schema::create('master_letters', function (Blueprint $table) {
            $table->id();
            $table->string('letter_number')->nullable();
            $table->string('subject')->nullable();
            $table->string('summary')->nullable();
            $table->string('origin')->nullable();
            $table->date('received_date')->nullable();
            $table->date('letter_date')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('sender_position')->nullable();
            $table->string('destination')->nullable();
            $table->string('classification')->nullable();
            $table->string('comment')->nullable();
            $table->string('type')->nullable();
            $table->string('file')->nullable();
            $table->string('status')->default('new')->nullable();
            $table->foreignId('created_by_id')->constrained('users')->nullable();
            $table->foreignId('updated_by_id')->constrained('users')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_letters');
    }
};
