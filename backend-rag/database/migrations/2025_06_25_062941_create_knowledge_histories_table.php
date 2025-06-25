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
        Schema::create('knowledge_histories', function (Blueprint $table) {
            $table->id(); // id 
            $table->string('action'); // action (e.g., 'created', 'updated', 'deleted') 
            $table->timestamp('timestamp'); // timestamp 
            
            // Relasi ke knowledge, jika knowledge dihapus, history juga akan terhapus
            $table->foreignId('knowledge_id')->constrained('knowledge')->onDelete('cascade'); // knowledge_id 

            // Relasi ke user yang melakukan aksi
            $table->foreignId('user_id')->constrained('users'); // user_id 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_histories');
    }
};
