<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agentname', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->increments('name_id');
            $table->string('firstname', 255);
            $table->string('lastname', 255);
            $table->string('email', 255)->nullable();
            $table->char('phone', 13);
            $table->integer('pollinunit_uniqueid');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agentname');
    }
};
