<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enum\DestionationEnum;
use App\Enum\CountryCodeEnum;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('destionations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('this is destionation name');
            $table->string('description')->comment('this is destionation description');
            $table->string('country_code')->default(CountryCodeEnum::VE)->comment('this is destionation Country Code');
            $table->string('type')->default(DestionationEnum::BEACH)->comment('this is destionation Type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destionations');
    }
};
