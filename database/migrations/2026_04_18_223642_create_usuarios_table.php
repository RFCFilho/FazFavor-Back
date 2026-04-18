<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('usuarios', function (Blueprint $table) {
        $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT [cite: 34]
        $table->string('nome', 100); // VARCHAR(100) [cite: 35]
        $table->string('email', 100)->unique(); // VARCHAR(100) UNIQUE [cite: 36]
        $table->string('telefone', 20)->nullable(); // VARCHAR(20) [cite: 37]
        $table->string('senha', 255); // VARCHAR(255) para hash [cite: 38]
        $table->timestamps(); // created_at e updated_at [cite: 39, 40]
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
