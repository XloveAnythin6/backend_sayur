<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon_path')->nullable();
            // Schema didn't specify times, but usually good practice. I'll omit if strict schema adherence is requested, but usually Eloquent wants them.
            // Schema says: "id, name, icon_path". I will add timestamps() as nullable or omit?
            // "No timestamps specified in schema". I will omit them to be strict to schema, or add them if logical. 
            // In Plan I said: "I will strictly follow schema or add them if needed for Eloquent".
            // I'll add them because MenuItems has created_at, implying tracking. Categories might not change much.
            // I'll leave them out to perfectly match schema table view.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
