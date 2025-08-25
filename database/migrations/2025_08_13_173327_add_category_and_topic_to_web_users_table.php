<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop category_id if it exists
        if (Schema::hasColumn('web_users', 'category_id')) {
            Schema::table('web_users', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            });
        }

        // Drop category_topic_id if it exists
        if (Schema::hasColumn('web_users', 'category_topic_id')) {
            Schema::table('web_users', function (Blueprint $table) {
                $table->dropForeign(['category_topic_id']); // Drop FK first
                $table->dropColumn('category_topic_id');
            });
        }

        // Add JSON columns
        Schema::table('web_users', function (Blueprint $table) {
            $table->json('category_ids')->nullable()->after('id');
            $table->json('category_topic_ids')->nullable()->after('category_ids');
        });
    }

    public function down(): void
    {
        // Drop JSON columns
        Schema::table('web_users', function (Blueprint $table) {
            $table->dropColumn(['category_ids', 'category_topic_ids']);
        });

        // Restore old columns with FKs
        Schema::table('web_users', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('id');
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade');

            $table->unsignedBigInteger('category_topic_id')->nullable()->after('category_id');
            $table->foreign('category_topic_id')
                ->references('id')
                ->on('category_topics')
                ->onDelete('cascade');
        });
    }
};
