<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Enums\Category;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\ArticleRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticlesController extends Controller
{
    public function __construct()
    {
        $this->data['title_page'] = 'My Articles';
    }

    public function index(PageRequest $request)
    {
        $user = auth('web')->user();

        $this->data['records'] = Article::where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate(15);

        $this->data['total_count'] = Article::where('user_id', $user->id)->count();
        $this->data['total_inactive'] = Article::where('user_id', $user->id)->where('is_active', false)->count();

        return view('portal.articles.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['article'] = new Article();
        $this->data['categories'] = Category::cases();

        return view('portal.articles.create', $this->data);
    }

    public function store(ArticleRequest $request)
    {
        $user = auth('web')->user();

        DB::beginTransaction();

        try {
            $article = new Article();
            $article->user_id = $user->id;
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content');
            $article->category = $request->input('category');
            $article->read_time = $request->input('read_time');
            $article->is_active = false;

            if ($request->hasFile('cover_image')) {
                $article->cover_image =  $request->file('cover_image')->store('articles/covers', 'public');
            }

            $article->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article saved.');

        return redirect()->route('portal.articles.index');
    }

    public function edit(PageRequest $request, $id = null)
    {
        $user = auth('web')->user();
        $this->data['article'] = Article::where('user_id', $user->id)->where('id', $id)->firstOrFail();
        $this->data['categories'] = Category::cases();

        return view('portal.articles.edit', $this->data);
    }

    public function update(ArticleRequest $request, $id = null)
    {
        $user = auth('web')->user();
        $article = Article::where('user_id', $user->id)->where('id', $id)->firstOrFail();

        DB::beginTransaction();

        try {
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content');
            $article->category = $request->input('category');
            $article->read_time = $request->input('read_time');

            if ($request->hasFile('cover_image')) {
                if ($article->cover_image) {
                    Storage::disk('public')->delete($article->cover_image);
                }

                $article->cover_image =  $request->file('cover_image')->store('articles/covers', 'public');
            }

            $article->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article updated.');

        return redirect()->route('portal.articles.index');
    }

    public function destroy(PageRequest $request)
    {
        $id = $request->input('id');
        $user = auth('web')->user();
        $article = Article::where('user_id', $user->id)->where('id', $id)->firstOrFail();
        $article->delete();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article deleted.');

        return redirect()->route('portal.articles.index');
    }
}
