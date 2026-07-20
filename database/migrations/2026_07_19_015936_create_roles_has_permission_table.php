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
       Schema::create('roles_has_permission', function (Blueprint $table) {

    $table->id();

    $table->foreignId('id_role')->constrained('roles');

    $table->foreignId('id_permisos')->constrained('permisos');

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_has_permission');
    }
};
