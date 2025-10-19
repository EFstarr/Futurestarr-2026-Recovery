<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPageTitleToMetatagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
   {
    Schema::table('metatags', function (Blueprint $table) {
        // This adds the missing column and indexes it for fast searching
        $table->string('page_title')->after('id')->nullable()->index();
    });
   }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('metatags', function (Blueprint $table) {
            //
        });
    }
}
