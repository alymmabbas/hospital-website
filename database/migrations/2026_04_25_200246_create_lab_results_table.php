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
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId("lab_request_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("lab_supervisor_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->string("result");
            $table->text("notes")->nullable();
            $table->text("doctor_comment")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};
