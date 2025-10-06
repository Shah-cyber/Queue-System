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
        Schema::create('queues', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->unsignedInteger('queue_number');
            $table->date('service_date');
            $table->enum('status', ['waiting', 'called', 'done'])->default('waiting');
            $table->unsignedInteger('counter')->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamps();

            $table->unique(['service_date', 'queue_number']);
            $table->index(['service_date', 'status', 'queue_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};



