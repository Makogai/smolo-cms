<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('isplate', function (Blueprint $table) {
            $table->id();
            $table->foreignId('korisnik_id')->constrained('korisnici')->cascadeOnDelete();
            $table->foreignId('predmet_id')->nullable()->constrained('predmeti')->nullOnDelete();
            $table->date('datum_isplate');
            $table->decimal('iznos', 10, 2);
            $table->enum('tip_isplate', ['redovna', 'razlika', 'dodatna'])->default('redovna');
            $table->string('broj_spiska')->nullable();
            $table->enum('nacin_isplate', ['posta', 'banka'])->default('posta');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('datum_isplate');
            $table->index('tip_isplate');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('isplate');
    }
};
