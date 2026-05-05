<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rjesenja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('predmet_id')->unique()->constrained('predmeti')->cascadeOnDelete();
            $table->string('broj_rjesenja')->unique();
            $table->enum('tip', ['odobreno', 'odbijeno']);
            $table->date('datum_donosenja');
            $table->date('datum_vazenja')->nullable();
            $table->text('obrazlozenje');
            $table->foreignId('dokument_id')->nullable()->constrained('dokumenta')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rjesenja');
    }
};
