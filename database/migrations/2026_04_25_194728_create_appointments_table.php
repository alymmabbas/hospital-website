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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("doctor_slot_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->enum("status",["confirmed", "completed", "cancelled"]);
            $table->text("notes")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
