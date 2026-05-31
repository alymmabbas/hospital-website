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
        Schema::create('lab_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("appointment_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->string("tests_required");
            $table->text("comments")->nullable();
            $table->enum("status", ["pending", "completed"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_requests');
    }
};
