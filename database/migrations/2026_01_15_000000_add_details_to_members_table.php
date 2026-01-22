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
        Schema::table('members', function (Blueprint $table) {
            // Address Information
            $table->string('region')->nullable()->after('check_number');
            $table->string('district')->nullable()->after('region');
            $table->string('ward')->nullable()->after('district');
            $table->string('street')->nullable()->after('ward');

            // Document Paths
            $table->string('nida_path')->nullable()->after('street');
            $table->string('photo_path')->nullable()->after('nida_path');
            $table->string('application_form_path')->nullable()->after('photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['region', 'district', 'ward', 'street', 'nida_path', 'photo_path', 'application_form_path']);
        });
    }
};
