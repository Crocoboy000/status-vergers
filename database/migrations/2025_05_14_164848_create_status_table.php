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
Schema::create('status', function (Blueprint $table) {
    $table->integer('refver');
    $table->integer('numver');
    $table->date('dtver');
    $table->string('codvar');
    $table->string('nomvar');
    $table->double('pdrec', 8, 2);
    $table->double('pdexp', 8, 2);
    $table->double('pdeca', 8, 2);
    $table->double('pdfre', 8, 2);
    $table->foreign('refver')->references('refver')->on('verger')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
