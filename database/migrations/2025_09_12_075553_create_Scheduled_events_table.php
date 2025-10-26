<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scheduled_events', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // event name
            $table->time('time')->nullable(); // event time
            $table->date('date')->nullable(); // event date
            $table->unsignedBigInteger('scheduler_id'); // explicit unsigned BIGINT
            $table->foreign('scheduler_id')->references('id')->on('schedulers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_events');
    }
};
