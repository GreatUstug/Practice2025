<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Метод для создания нового поста
    public function store(Request $request)
    {
        // Валидируем поступившие данные
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',  // Название обязательно, строка, максимум 255 символов
            'text' => 'required|string',           // Текст обязателен, строка
        ]);

        // Создаем новый пост и возвращаем ответ клиенту
        $post = post::create($validatedData);
        return response()->json(['message' => 'Пост успешно создан!', 'post' => $post], 201);
    }
}