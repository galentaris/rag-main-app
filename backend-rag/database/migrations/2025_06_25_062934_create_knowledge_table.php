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
        Schema::create('knowledge', function (Blueprint $table) {
            $table->id(); // id 
            $table->string('title'); // title 
            $table->text('content')->nullable(); // content 
            $table->string('file_path')->nullable(); // file_path 
            $table->string('type'); // type 
            
            // Relasi ke tabel projects
            $table->foreignId('project_id')->nullable()->constrained('projects'); // project_id 

            // Relasi ke tabel users untuk mengetahui siapa yang membuat
            $table->foreignId('created_by')->constrained('users'); // created_by 
            
            $table->timestamps(); // created_at, updated_at 
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge');
    }
};
