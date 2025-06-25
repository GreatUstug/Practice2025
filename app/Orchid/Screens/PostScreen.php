<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\ModalToggle;
use App\Models\post;
use Illuminate\Http\Request;
use Post as GlobalPost;

class PostScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'PostsScreen';
    }

    public function description(): ?string
    {
        return "If you see this, you can see posts(If they exist)";
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
{
    return [
        ModalToggle::make('Add Post')
            ->modal('postModal')
            ->method('create')
            ->icon('plus'),
    ];
}

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
{
    return [
        Layout::modal('postModal', Layout::rows([
            Input::make('post.name')
                ->title('Name')
                ->placeholder('Enter post name')
                ->help('The name of the post to be created.'),
        ]))
            ->title('Create Post')
            ->applyButton('Add Post'),
    ];
}

public function create(Request $request)
{
    // Validate form data, save task to database, etc.
    $request->validate([
        'post.text_of_post' => 'required|max:255',
    ]);

    $post = new Post();
    $post->text_of_post = $request->input('post.text_of_post');
    $post->save();
}
}
