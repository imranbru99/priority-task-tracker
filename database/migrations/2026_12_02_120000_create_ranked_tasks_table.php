<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranked_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->unsignedInteger('rank')->default(0);
            $table->string('impact');
            $table->boolean('blocked')->default(false);
            $table->text('why')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranked_tasks');
    }
};
