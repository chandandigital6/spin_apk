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
        Schema::create('banners', function (Blueprint $table) {
           $table->id();

            $table->string('badge')->nullable();

            $table->string('title');
            $table->text('subtitle')->nullable();

            // Desktop banner
            $table->string('image')->nullable();

            // Mobile banner
            $table->string('mobile_image')->nullable();

            // Banner click URL
            $table->string('url')->nullable();

            $table->string('button_text')->nullable()
                ->default('View Now');

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
