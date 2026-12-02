<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parallel_verses', function (Blueprint $table) {
            $table->id();
            $table->string('verse_ref');
            $table->string('left_text');
            $table->string('right_name');
            $table->date('compared_on')->nullable();
            $table->string('difference');
            $table->boolean('teach')->default(false);
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parallel_verses');
    }
};
