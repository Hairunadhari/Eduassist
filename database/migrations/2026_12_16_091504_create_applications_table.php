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
        Schema::create('applications', function (Blueprint $table) {
        $table->id();

        $table->foreignId('student_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->unsignedBigInteger('parent_income');
        $table->unsignedInteger('dependents');

        $table->enum('parent_job', [
            'unemployed',
            'irregular',
            'self_employed',
            'permanent'
        ]);

        $table->enum('house_status', [
            'shared',
            'rented',
            'owned'
        ]);

        $table->string('sktm_path');

        $table->enum('status', [
            'submitted',
            'revision',
            'verified',
            'recommended',
            'under_review',
            'surveyed',
            'approved',
            'rejected'
        ])->default('submitted')->index();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
