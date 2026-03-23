<?php

use App\Enums\ClassLevel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('dance_style_id')->constrained('dance_styles')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('hall_id')->constrained('halls')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('instructor_name');
            $table->enum('level', array_column(ClassLevel::cases(), 'value'));
            $table->date('class_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('capacity');
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['hall_id', 'class_date']);
            $table->index(['dance_style_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};

