<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_xx_xx_create_holidays_table.php
public function up()
{
    Schema::create('holidays', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->date('holiday_date');
        $table->string('description')->nullable();
        $table->boolean('status')->default(1); // 1 = Active, 0 = Inactive
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('holidays');
}
};