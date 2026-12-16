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
        Schema::create('surveys', function (Blueprint $table) {
        $table->id();

        $table->foreignId('application_id')
            ->unique()
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('assessor_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->date('survey_date');
        $table->text('notes');

        $table->enum('decision', [
            'pending',
            'approved',
            'rejected'
        ])->default('pending');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
