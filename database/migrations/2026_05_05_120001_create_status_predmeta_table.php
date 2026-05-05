<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_predmeta', function (Blueprint $table) {
            $table->id();
            $table->string('kod', 50)->unique();
            $table->string('naziv', 100);
            $table->string('boja', 30)->default('gray');
            $table->unsignedTinyInteger('redoslijed')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_predmeta');
    }
};
