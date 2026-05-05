<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('korisnici', function (Blueprint $table) {
            $table->id();
            $table->string('ime', 100);
            $table->string('prezime', 100);
            $table->string('jmbg', 13)->unique();
            $table->string('adresa')->nullable();
            $table->string('opstina', 100)->nullable();
            $table->enum('status_korisnika', ['aktivan', 'pasivan'])->default('aktivan');
            $table->decimal('iznos_naknade', 10, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['ime', 'prezime']);
            $table->index('opstina');
            $table->index('status_korisnika');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('korisnici');
    }
};
