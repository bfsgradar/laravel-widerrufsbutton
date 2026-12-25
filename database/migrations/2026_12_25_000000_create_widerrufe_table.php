<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('widerrufe', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('vertrag', 100);
            $table->string('email', 200);
            $table->text('umfang')->nullable();
            $table->dateTime('eingegangen_at')->index();
            $table->dateTime('bestaetigt_at')->nullable();
            $table->boolean('verdacht')->default(false);
            $table->string('ip_hash', 64)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('widerrufe');
    }
};
