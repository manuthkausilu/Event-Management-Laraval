<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    protected $connection = 'mysql2';

    public function up(): void
    {
         Schema::connection($this->connection)->create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('event_id');
            $table->string('ticket_type');
            $table->decimal('price', 10, 2);
            $table->timestamps();
            
            $table->foreign('event_id')->references('id')->on('event_db.events');
            $table->foreign('user_id')->references('id')->on('event_db.users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('tickets');
    }
};
