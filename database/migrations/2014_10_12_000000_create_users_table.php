<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // имя пользователя
            $table->string('surname');          // фамилия
            $table->string('username')->unique(); // username, уникальный
            $table->string('email')->unique(); // email, уникальный
            $table->string('password');        // пароль (хэш)
            $table->rememberToken();           // токен для "запомнить меня"
            $table->date('birthday')->nullable();         // День рождения
            $table->string('city')->nullable();           // Город
            $table->enum('relationship_status', ['не указан', 'женат', 'влюблен', 'не женат', 'помолвлен'])->default('не указан');
            $table->timestamps();              // created_at, updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
