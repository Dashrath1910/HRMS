<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_add_hr_fields_to_users_table.php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('adhar_card')->nullable()->after('mobile_number');
        $table->decimal('monthly_salary', 10, 2)->nullable();
        $table->date('joining_date')->nullable();
        $table->date('probation_end_date')->nullable();
        $table->string('state')->nullable();
        $table->string('city')->nullable();
        $table->text('address')->nullable();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'adhar_card',
            'monthly_salary',
            'joining_date',
            'probation_end_date',
            'state',
            'city',
            'address',
        ]);
    });
}
};