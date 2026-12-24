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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 40)->unique();
            $table->string('name', 150);
            $table->string('phone', 25);
            $table->string('email', 150)->nullable();
            $table->text('address');
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->enum('status', ['pending', 'active', 'inactive', 'suspended'])->default('pending');
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'area_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
