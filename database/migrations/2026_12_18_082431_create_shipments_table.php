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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tracking_code')->unique();
            $table->string('sender_name');
            $table->string('sender_phone', 25);
            $table->string('receiver_name');
            $table->string('receiver_phone', 25);
            $table->text('pickup_address');
            $table->text('delivery_address');
            $table->string('item_name');
            $table->decimal('weight_kg', 8, 2)->default(1);
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->string('status')->default('menunggu'); // menunggu, diantar, selesai, dibatalkan
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
