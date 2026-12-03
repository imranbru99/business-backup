<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0940_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->dateTime('booked_for')->nullable();
            $table->date('due_on')->nullable();
            $table->boolean('finished')->default(false);
            $table->text('desk_note')->nullable();
            $table->date('opened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0940_record');
    }
};
