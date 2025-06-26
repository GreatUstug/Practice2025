<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\ModalToggle;
use App\Models\post;
use Illuminate\Http\Request;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Button;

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
    return [
        'posts' => post::latest()->get(),
    ];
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
        Layout::table('posts', [
            TD::make('id'),
            TD::make('title'),
            TD::make('text'),
            TD::make('Actions')
            ->alignRight()
            ->render(function (post $post) {
                return Button::make('Delete Post')
                ->confirm('After deleting, the post will be gone forever.')
                ->method('delete', ['post' => $post->id]);
            }),
        ]),
        Layout::modal('postModal', Layout::rows([
            Input::make('post.text')
                ->title('text')
                ->placeholder('Enter post text')
                ->help('The text of the post to be created.'),
            Input::make('post.title')
                ->title('title')
                ->placeholder('Enter post title')
                ->help('The title of the post to be created.'),
        ]))
            ->title('Create Post')
            ->applyButton('Add Post'),
    ];
}

public function create(Request $request)
{
    // Validate form data, save task to database, etc.
    $request->validate([
        'post.title' => 'required|max:255',
        'post.text' => 'required|max:255',
    ]);

    $post = new Post();
    $post->title = $request->input('post.title');
    $post->text = $request->input('post.text');
    $post->save();
}

public function delete(post $post)
{
    $post->delete();
}

}
