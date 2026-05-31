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
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'doctor', 'patient', 'lab_supervisor', 'pharmacist') NOT NULL DEFAULT 'patient'");
}

public function down(): void
{
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'doctor', 'patient', 'lab_supervisor') NOT NULL DEFAULT 'patient'");
}
};
