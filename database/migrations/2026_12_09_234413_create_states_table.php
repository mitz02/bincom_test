<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->integer('state_id')->primary();
            $table->string('state_name', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};
