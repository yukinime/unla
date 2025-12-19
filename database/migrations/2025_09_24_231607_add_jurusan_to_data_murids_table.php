<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJurusanToDataMuridsTable extends Migration
{
    public function up()
    {
        Schema::table('data_murids', function (Blueprint $table) {
            $table->string('jurusan')->nullable()->after('user_id');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('jurusan');
            $table->string('lulusan')->nullable()->after('asal_sekolah'); // kalau memang ada di form
        });
    }

    public function down()
    {
        Schema::table('data_murids', function (Blueprint $table) {
            $table->dropColumn(['jurusan', 'jenis_kelamin', 'lulusan']);
        });
    }
}
