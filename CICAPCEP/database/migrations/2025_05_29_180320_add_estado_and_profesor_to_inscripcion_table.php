<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('inscripcion', 'id_profesor')) {
            Schema::table('inscripcion', function (Blueprint $table) {
                $table->unsignedBigInteger('id_profesor')->nullable()->after('estado');
                $table->foreign('id_profesor')->references('id_profesor')->on('profesor')->onDelete('set null');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('inscripcion', 'id_profesor')) {
            Schema::table('inscripcion', function (Blueprint $table) {
                $table->dropForeign(['id_profesor']);
                $table->dropColumn('id_profesor');
            });
        }
    }
};
