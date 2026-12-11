<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('airlines', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 10)->unique();
            $table->string('logo')->nullable();
        });

        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('code', 10)->unique();
            $table->string('city', 120);
            $table->string('country', 120);
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('status')->default(1)->index();
            $table->string('icon', 100)->nullable();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('departure', 200);
            $table->string('destination', 200);
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('capacity')->default(1);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->timestamps();
            $table->index(['status', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
        Schema::dropIfExists('services');
        Schema::dropIfExists('airports');
        Schema::dropIfExists('airlines');
    }
};
