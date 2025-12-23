<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image_path')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamp('created_at')->useCurrent();
            // Schema only lists created_at. I'll add updated_at as nullable manually or just stick to schema.
            // Schema: created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
