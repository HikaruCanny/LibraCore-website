<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('borrowing_limit');
            $table->unsignedTinyInteger('loan_days');
            $table->unsignedTinyInteger('max_renewals')->default(1);
            $table->decimal('fine_per_day', 8, 2);
            $table->decimal('max_outstanding_fine', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_types');
    }
};
