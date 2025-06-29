<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;

class Post extends Model
{
    protected $fillable = [
        'title', // разрешаем присваивать title
        'text',  // разрешаем присваивать text
    ];
    use HasFactory, AsSource, Filterable, Attachable;
}