<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0219_diary', function (Blueprint $table) {
            $table->id();
            $table->string('location_name');
            $table->boolean('closed_flag')->default(false);
            $table->string('severity');
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0219_diary');
    }
};
