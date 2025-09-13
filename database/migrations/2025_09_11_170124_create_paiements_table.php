<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rendezvous_id')->constrained('rendezvouses')->onDelete('cascade');
            $table->enum('methode', ['carte bancaire', 'espece', 'simulateur'])->default('espece');
            $table->enum('status', ['rembourse', 'payee', 'en attente'])->default('en attente');
            $table->decimal('montant', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
