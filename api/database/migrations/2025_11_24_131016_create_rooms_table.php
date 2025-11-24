<?php

use App\Enums\RoomStatusEnum;
use App\Enums\RoomTypeEnum;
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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->string('type')->default(RoomTypeEnum::TYPE_SINGLE->value); // simple, doble, suite
            $table->integer('capacity');
            $table->decimal('price_per_night', 10, 2);
            $table->text('description')->nullable();
            $table->enum('status', RoomStatusEnum::values())
                ->default(RoomStatusEnum::STATUS_AVAILABLE->value);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
