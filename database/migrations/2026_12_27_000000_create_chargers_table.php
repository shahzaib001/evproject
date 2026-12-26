<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chargers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('operator')->nullable();
            $table->string('address');
            $table->string('city')->index();
            $table->string('power')->nullable();
            // Official NEECA registration numbers. One site can hold several.
            $table->json('registrations')->nullable();
            $table->date('registered_until')->nullable();
            $table->text('source_note')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            // "exact" is confirmed by our team, "area" is only the neighbourhood.
            $table->string('location_accuracy')->nullable();
            $table->string('phone')->nullable();
            $table->string('plugs')->nullable();
            $table->decimal('price_per_kwh', 8, 2)->nullable();
            $table->string('hours')->nullable();
            $table->string('status')->default('not_checked')->index();
            $table->string('trial')->default('not_asked')->index();
            $table->string('contact_name')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('charger_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charger_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status');
            $table->string('trial');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charger_calls');
        Schema::dropIfExists('chargers');
    }
};
