<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booking_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('national_code', 20)->nullable();
            $table->string('passport_number', 30)->nullable();
            $table->date('birth_date')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method', 50)->nullable();
            $table->string('transaction_code', 100)->nullable()->unique();
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description');
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('tour_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('number_of_people')->default(1);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->unsignedTinyInteger('status')->default(0)->index();
            $table->timestamps();
            $table->index(['user_id', 'tour_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_bookings');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_passengers');
    }
};
