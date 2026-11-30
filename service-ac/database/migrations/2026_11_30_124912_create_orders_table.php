<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('service_type');
            $table->string('ac_brand')->nullable();
            $table->integer('ac_unit_count')->default(1);
            $table->text('problem_description');
            $table->text('service_address');
            $table->dateTime('scheduled_at');
            $table->string('ac_photo')->nullable();
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
