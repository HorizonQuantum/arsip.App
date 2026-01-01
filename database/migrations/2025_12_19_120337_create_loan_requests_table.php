<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('loan_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique();
            $table->foreignId('operator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('archive_book_id')->constrained()->onDelete('cascade');
            $table->integer('registration_number'); 
            $table->string('related_name');
            $table->enum('status', ['pending', 'approved', 'rejected', 'returned'])->default('pending');
            $table->text('purpose')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            // Index untuk pencarian
            $table->index(['operator_id', 'status']);
            $table->index(['archive_book_id', 'registration_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('loan_requests');
    }
};