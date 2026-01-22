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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
        // This connects the member to a station (Foreign Key)
        $table->foreignId('workstation_id')->constrained()->onDelete('cascade');
        
        $table->string('full_name'); // JINA LA MTEJA
        $table->string('phone_number')->nullable(); // CM NO
        $table->string('check_number')->nullable(); // C/NO
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
