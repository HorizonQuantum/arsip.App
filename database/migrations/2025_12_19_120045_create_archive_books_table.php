<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('archive_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('archive_type_id')->constrained()->onDelete('cascade');
            $table->string('book_number');
            $table->integer('year'); 
            $table->integer('start_registration_number');
            $table->integer('end_registration_number');
            $table->enum('status', ['available', 'borrowed', 'missing'])->default('available');
            $table->date('missing_since')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['archive_type_id', 'book_number', 'year']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('archive_books');
    }
};