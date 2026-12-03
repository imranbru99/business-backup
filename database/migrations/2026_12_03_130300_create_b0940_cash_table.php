<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0940_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->string('payer_name');
            $table->date('issued_on')->nullable();
            $table->string('method_name');
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0940_cash');
    }
};
