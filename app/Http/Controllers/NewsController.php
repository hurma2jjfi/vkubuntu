<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    // Список новостей текущего пользователя
    public function index()
    {
        $news = Auth::user()->news()->latest()->paginate(10);
        return view('news.feed', compact('news'));
    }

    // Форма создания новости
    public function create()
    {
        return view('news.create');
    }

    // Сохранение новой новости
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'media_path' => 'nullable|file|image', // можно добавить валидацию для медиа
        ]);

        $news = new News();
        $news->user_id = Auth::id();
        $news->content = $request->content;

        if ($request->hasFile('media_path')) {
            $path = $request->file('media_path')->store('news_media', 'public');
            $news->media_path = $path;
        }

        $news->save();

        return redirect()->route('profile.show')->with('success', 'Новость добавлена');
    }

    // Форма редактирования новости
    public function edit(News $news)
    {
        $this->authorize('update', $news); // проверка доступа
        return view('news.edit', compact('news'));
    }

    // Обновление новости
    public function update(Request $request, News $news)
    {
        $this->authorize('update', $news);

        $request->validate([
            'content' => 'required|string',
            'media_path' => 'nullable|file|image',
        ]);

        $news->content = $request->content;

        if ($request->hasFile('media_path')) {
            // Удалить старый файл, если есть (опционально)
            if ($news->media_path) {
                \Storage::disk('public')->delete($news->media_path);
            }
            $path = $request->file('media_path')->store('news_media', 'public');
            $news->media_path = $path;
        }

        $news->save();

        return redirect()->route('news.index')->with('success', 'Новость обновлена');
    }

    // Удаление новости
    public function destroy(News $news)
    {
        $this->authorize('delete', $news);

        if ($news->media_path) {
            \Storage::disk('public')->delete($news->media_path);
        }

        $news->delete();

        return redirect()->route('profile.show')->with('success', 'Новость удалена');
    }
}
