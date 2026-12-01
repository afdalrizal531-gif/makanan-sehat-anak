<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vegetables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('emoji')->default('🥗');
            $table->text('summary');
            $table->text('benefit1');
            $table->text('benefit2');
            $table->text('benefit3');
            $table->text('serving');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vegetables');
    }
};