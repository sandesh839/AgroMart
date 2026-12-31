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
        //add status column to users table
        Schema::table('users', function (Blueprint $table) {
            $table->integer('status')->default(1)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //remove status column from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
