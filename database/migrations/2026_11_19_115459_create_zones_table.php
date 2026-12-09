<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->enum('risk_level', ['rendah', 'sedang', 'tinggi']);
            $table->geometry('boundary', subtype: 'polygon', srid: 4326);
            $table->timestamps();
            $table->softDeletes();

            $table->spatialIndex('boundary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};