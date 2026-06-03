<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->date('date');
            $table->string('time');
            $table->string('venue');
            $table->string('organizer');
            $table->integer('capacity');
            $table->integer('registered')->default(0);
            $table->decimal('price', 10, 2)->default(0.00);
            $table->enum('status', ['live', 'open', 'full', 'soon'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};