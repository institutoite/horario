<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_schedule_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->enum('day', ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado']);
            $table->unsignedTinyInteger('slot');
            $table->string('subject')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->unique(['child_id', 'day', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_schedule_entries');
    }
};
