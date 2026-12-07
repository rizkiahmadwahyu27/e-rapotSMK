<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModifyKelompokEnumOnKtspMappingMapelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ktsp_mapping_mapel', function (Blueprint $table) {
            DB::statement("ALTER TABLE ktsp_mapping_mapel MODIFY kelompok ENUM('1','2','3','4','5','6','7') NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ktsp_mapping_mapel', function (Blueprint $table) {
            DB::statement("ALTER TABLE ktsp_mapping_mapel MODIFY kelompok ENUM('1','2','3') NOT NULL");
        });
    }
}
