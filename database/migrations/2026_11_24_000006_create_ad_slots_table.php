<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('ad_slots')) {
            Schema::create('ad_slots', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slot_key')->unique();
                $table->text('code')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('ad_slots');
    }
};
