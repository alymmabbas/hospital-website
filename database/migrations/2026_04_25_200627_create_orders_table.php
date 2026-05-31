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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId("prescription_id")->nullable()->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("patient_id")->constrained("users")->onUpdate("cascade")->onDelete("cascade");
            $table->decimal("total_price");
            $table->enum("status", ["pending", "confirmed" ,"cancelled"])->default("pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
