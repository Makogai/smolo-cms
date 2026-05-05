<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predmeti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('korisnik_id')->constrained('korisnici')->cascadeOnDelete();
            $table->foreignId('status_predmeta_id')->constrained('status_predmeta');
            $table->date('datum_podnosenja');
            $table->text('napomena')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('datum_podnosenja');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predmeti');
    }
};
