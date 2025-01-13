<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKontakPersonToTblPelanggan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('tbl_pelanggan')) {
            Schema::table('tbl_pelanggan', function (Blueprint $table) {
                $table->string('kontak_person', 100)->after('type');
                $table->string('hp_kontak_person', 20)->after('kontak_person');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_pelanggan', function (Blueprint $table) {
            //
        });
    }
}
