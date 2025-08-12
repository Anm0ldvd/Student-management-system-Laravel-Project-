<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();                       // Auto-increment primary key
        $table->string('name');            // Student name
        $table->string('email')->unique(); // Unique email
        $table->string('course');          // Course (e.g. B.Tech)
        $table->integer('year');           // Year of study
        $table->timestamps();              // created_at, updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
