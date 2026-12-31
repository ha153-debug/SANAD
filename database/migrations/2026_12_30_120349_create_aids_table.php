<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orphan_id')->constrained('orphans');
            $table->foreignId('sponsorship_id')->nullable()->constrained('sponsorships');
            $table->foreignId('need_id')->nullable()->constrained('needs');
            $table->string('type');
            $table->decimal('value', 10, 2)->nullable();
            $table->date('aid_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aids');
    }
};
