<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('division_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('user_id');
            $table->timestamps();

            $table->unique(['division_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('division_users');
    }
};
