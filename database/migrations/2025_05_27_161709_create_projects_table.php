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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('budget', 12, 2)->nullable();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->float('time_estimate')->nullable();  // Estymacja czasu w godzinach
            $table->float('time_logged')->default(0);    // Zarejestrowany czas
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Autor projektu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
