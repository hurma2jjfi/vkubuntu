<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Разрешённые для массового заполнения поля
   protected $fillable = [
    'name',
    'surname',
    'username',
    'email',
    'password',
    'birthday',
    'city',
    'relationship_status',
    'avatar',
    'is_online',
    'last_online_at',
];


    // Скрываемые поля при сериализации
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Автоматическое приведение типов
    protected $casts = [
        'birthday' => 'date',
    ];

    public function news()
{
    return $this->hasMany(News::class, 'user_id');
}

}
