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
        Schema::table('users', function (Blueprint $table) {
    $table->date('date_of_birth')->after('remember_token');
    $table->string('phone')->after('date_of_birth');
    $table->enum('gender', ['male', 'female'])->after('phone');
    $table->string('profile_picture')->nullable()->after('gender');
    $table->enum('role', ['admin', 'doctor', 'patient', 'lab_supervisor'])
          ->default('patient')->after('profile_picture');

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'phone', 'gender', 'profile_picture', 'role']);
    });
    }
};
