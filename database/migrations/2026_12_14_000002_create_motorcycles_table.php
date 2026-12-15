<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('brand')->default('Honda');
            $table->string('type');
            $table->unsignedSmallInteger('year');
            $table->string('plate_number')->unique();
            $table->string('frame_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('motorcycles'); }
};
