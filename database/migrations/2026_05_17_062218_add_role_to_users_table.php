<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Добавляем колонку 'role' в таблицу users
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Добавляем колонку role со значением по умолчанию 'user'
            // После колонки 'email' (для красоты)
            $table->string('role')->default('user')->after('email');
        });
    }

    /**
     * Откат: удаляем колонку 'role'
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};