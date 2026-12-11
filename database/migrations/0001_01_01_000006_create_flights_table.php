<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airline_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('departure_id')->nullable()->constrained('airports')->nullOnDelete();
            $table->foreignId('arrival_airport_id')->nullable()->constrained('airports')->nullOnDelete();
            $table->string('flight_number', 20)->nullable()->unique();
            $table->dateTime('departure_datetime')->nullable();
            $table->dateTime('arrival_datetime')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('capacity')->default(1);
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->timestamps();
            $table->index(['departure_id', 'arrival_airport_id', 'departure_datetime']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
