<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('odluke_naknade', function (Blueprint $table) {
            $table->id();
            $table->string('broj_odluke')->unique();
            $table->date('datum_odluke');
            $table->decimal('iznos', 10, 2);
            $table->date('vazi_od');
            $table->text('opis')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('vazi_od');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('odluke_naknade');
    }
};
