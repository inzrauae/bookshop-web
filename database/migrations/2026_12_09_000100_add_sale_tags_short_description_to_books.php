<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('short_description')->nullable()->after('description');
            $table->unsignedInteger('sale_price')->nullable()->after('compare_price');
            $table->dateTime('sale_starts_at')->nullable()->after('sale_price');
            $table->dateTime('sale_ends_at')->nullable()->after('sale_starts_at');
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('slug', 80)->unique();
            $table->timestamps();
        });

        Schema::create('book_tag', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['book_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_tag');
        Schema::dropIfExists('tags');
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['short_description', 'sale_price', 'sale_starts_at', 'sale_ends_at']);
        });
    }
};
