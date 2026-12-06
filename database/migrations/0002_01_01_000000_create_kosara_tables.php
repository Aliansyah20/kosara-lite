<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // pemilik
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->enum('type', ['putra', 'putri', 'campur'])->default('campur');
            $table->text('facilities')->nullable(); // disimpan sebagai JSON string
            $table->string('phone')->nullable();
            $table->string('thumbnail')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos')->cascadeOnDelete();
            $table->string('room_number');
            $table->string('size')->nullable(); // mis. 3x4 m
            $table->decimal('price_monthly', 12, 2);
            $table->boolean('is_available')->default(true);
            $table->text('facilities')->nullable();
            $table->timestamps();
            $table->unique(['kos_id', 'room_number']);
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // penghuni (multiuser)
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('renter_name');
            $table->string('renter_phone', 30);
            $table->string('renter_email')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('duration_months')->default(1);
            $table->decimal('total_price', 12, 2);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['tunai', 'transfer', 'qris', 'e_wallet'])->default('transfer');
            $table->date('paid_at')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('proof_note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('kos');
    }
};
