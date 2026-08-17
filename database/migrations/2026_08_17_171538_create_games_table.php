<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Basic Information
            |--------------------------------------------------------------------------
            */

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('category')->nullable();
            $table->string('tag')->nullable();

            $table->string('version')->nullable();

            $table->string('developer')->nullable();
            $table->string('min_android')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Description
            |--------------------------------------------------------------------------
            */

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Game Icon
            |--------------------------------------------------------------------------
            */

            $table->string('icon')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Distribution
            |--------------------------------------------------------------------------
            |
            | play_store = User Play Store par jayega
            | apk        = Website se APK download hoga
            |
            */

            $table->enum('distribution_type', [
                'play_store',
                'apk',
            ])->default('apk');

            $table->text('play_store_url')->nullable();

            $table->string('apk_path')->nullable();

            // Actual uploaded APK size in bytes
            $table->unsignedBigInteger('apk_size_bytes')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Stats
            |--------------------------------------------------------------------------
            */

            $table->string('downloads')->nullable();

            $table->string('people_earning')->nullable();

            $table->decimal('rating', 3, 1)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Referral
            |--------------------------------------------------------------------------
            */

            $table->string('referral_code')->nullable();

            $table->string('referral_bonus')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Signup Bonus
            |--------------------------------------------------------------------------
            */

            $table->decimal(
                'signup_bonus_amount',
                12,
                2
            )->nullable();

            $table->string(
                'signup_bonus_label'
            )->nullable();

            /*
            |--------------------------------------------------------------------------
            | Display
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_featured')
                ->default(false);

            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamp('published_at')
                ->nullable();

            $table->timestamps();

            $table->index([
                'is_active',
                'is_featured',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
