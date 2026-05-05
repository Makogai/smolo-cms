<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumenta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('predmet_id')->nullable()->constrained('predmeti')->cascadeOnDelete();
            $table->foreignId('korisnik_id')->nullable()->constrained('korisnici')->cascadeOnDelete();
            $table->enum('tip_dokumenta', ['licna_karta', 'uvjerenje', 'izjava', 'rjesenje']);
            $table->string('naziv_fajla');
            $table->string('putanja');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('velicina')->nullable();
            $table->date('datum_uploada');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tip_dokumenta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumenta');
    }
};
