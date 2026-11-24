<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('title');
            }
            if (!Schema::hasColumn('news', 'meta_description')) {
                $table->string('meta_description', 255)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('news', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('category_id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('news', 'status')) {
                $table->string('status')->default('published')->after('user_id'); // draft, published, scheduled
            }
            if (!Schema::hasColumn('news', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('news', 'views')) {
                $table->unsignedBigInteger('views')->default(0)->after('published_at');
            }
        });
    }

    public function down()
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'user_id')) {
                $table->dropForeign(['user_id']);
            }
            $table->dropColumn(['slug', 'meta_description', 'user_id', 'status', 'published_at', 'views']);
        });
    }
};
