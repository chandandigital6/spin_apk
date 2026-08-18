<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_activities', function (Blueprint $table) {
            $table->id();

            $table->string('player_name');
            $table->string('city')->nullable();

            $table->decimal('amount', 12, 2)
                ->default(0);

            $table->string('label')
                ->nullable()
                ->default('Demo activity');

            $table->string('status_text')
                ->nullable()
                ->default('Online');

            $table->boolean('is_online')
                ->default(true);

            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamp('occurred_at')
                ->nullable();

            $table->timestamps();

            $table->index([
                'is_active',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'player_activities'
        );
    }
};
