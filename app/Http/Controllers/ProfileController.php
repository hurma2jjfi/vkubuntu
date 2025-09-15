<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{

    public function showProfile()
    {
        $user = auth()->user(); // Or however you get the logged-in user
        $news = $user->news()->latest()->get();

        return view('profile', compact('user', 'news'));
    }

    // Показать форму редактирования профиля
    public function edit()
{
    $user = Auth::user();

    // Получаем возможные значения ENUM поля relationship_status из MySQL
    $result = DB::select("SHOW COLUMNS FROM `users` WHERE Field = 'relationship_status'");
    $type = $result[0]->Type;

    preg_match("/^enum\('(.*)'\)$/", $type, $matches);
    $enumValues = [];

    if (isset($matches[1])) {
        $enumValues = explode("','", $matches[1]);
    }

    return view('edit', compact('user', 'enumValues'));
}


    // Обработать обновление профиля
    public function update(Request $request)
    {
        $user = Auth::user();

        // Валидация данных: можно расширять поля под себя
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'birthday' => 'nullable|date',
            'city' => 'nullable|string|max:255',
            'relationship_status' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048', // max 2MB, можно настроить
        ]);

        // Записываем текстовые поля
        $user->fill($validated);

        // Обработка загрузки аватара, если есть файл
        if ($request->hasFile('avatar')) {
            // Удаляем старый аватар, если он есть
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Сохраняем новый
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Профиль успешно обновлён!');
    }
}
