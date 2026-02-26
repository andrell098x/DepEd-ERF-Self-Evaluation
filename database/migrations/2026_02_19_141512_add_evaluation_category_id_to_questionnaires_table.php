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
        Schema::table('questionnaires', function (Blueprint $table) {
            $table->unsignedBigInteger('evaluation_category_id')->nullable()->after('category');
            $table->foreign('evaluation_category_id')->references('id')->on('evaluation_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questionnaires', function (Blueprint $table) {
            $table->dropForeign(['evaluation_category_id']);
            $table->dropColumn('evaluation_category_id');
        });
    }
};
