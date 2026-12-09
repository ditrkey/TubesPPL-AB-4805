<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('parking_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->nullable()->constrained('zones')->nullOnDelete();
            $table->string('name');
            $table->enum('status_condition', ['aman', 'siaga', 'tergenang'])->default('aman');
            $table->integer('capacity');
            $table->geometry('boundary', subtype: 'polygon', srid: 4326);
            $table->timestamps();
            $table->softDeletes();

            $table->spatialIndex('boundary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_zones');
    }
};