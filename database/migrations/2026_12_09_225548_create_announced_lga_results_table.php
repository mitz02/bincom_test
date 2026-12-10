<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announced_lga_results', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('result_id');
            $table->string('lga_name', 50);
            $table->char('party_abbreviation', 4);
            $table->integer('party_score');
            $table->string('entered_by_user', 50);
            $table->dateTime('date_entered');
            $table->string('user_ip_address', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announced_lga_results');
    }
};
