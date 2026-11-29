<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_category_project', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_category_id')
                ->constrained('project_categories')
                ->cascadeOnDelete();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['project_category_id', 'project_id'],
                'project_category_project_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_category_project');
    }
};