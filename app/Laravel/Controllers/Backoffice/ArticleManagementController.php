<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Enums\Category;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class ArticleManagementController extends Controller
{
    public function __construct()
    {
        $this->data['title_page'] = 'Article List';
    }

    public function index(PageRequest $request)
    {
        $query = Article::latest('created_at');

        $search = $request->query('search');
        $active = $request->query('active');
        $category = $request->query('category');

        if (filled($search)) {
            $term = trim((string) $search);
            $like = '%' . $term . '%';

            $query->where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('content', 'like', $like);
            });
        }

        if ($active !== null && $active !== '') {
            $query->where('is_active', $active === '1');
        }

        if (filled($category) && in_array($category, Category::values(), true)) {
            $query->where('category', $category);
        }

        $this->data['records'] = $query->paginate(15)->withQueryString();

        $this->data['article_total'] = Article::count();
        $this->data['article_active_total'] = Article::where('is_active', true)->count();
        $this->data['article_inactive_total'] = Article::where('is_active', false)->count();

        $this->data['categories'] = Category::cases();
        $this->data['currentFeatured'] = Article::where('is_featured', true)->first();
        $this->data['filters'] = compact('search', 'active', 'category');

        return view('backoffice.articles.index', $this->data);
    }

    public function toggle_active(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $id = $request->input('id');
            $article = Article::find($id);

            $article->is_active = !$article->is_active;

            if (!$article->is_active) {
                $article->is_featured = false;
            }

            $article->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back();
        }

        session()->flash('notification-status', 'success');
        session()->flash(
            'notification-msg',
            $article->is_active
                ? 'Article is now active and can appear on the public site.'
                : 'Article is now inactive and hidden from the public site.'
        );

        return redirect()->back();
    }

    public function feature(PageRequest $request)
    {
        $id = $request->input('id');
        $article = Article::find($id);

        if (!$article->is_active) {
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Only active articles can be featured.');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            Article::where('is_featured', true)->update(['is_featured' => false]);

            $article->is_featured = true;
            $article->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article is now the featured story.');

        return redirect()->back();
    }

    public function clear_featured(PageRequest $request)
    {
        Article::where('is_featured', true)->update(['is_featured' => false]);

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Featured article cleared. The public site will use the latest published article.');

        return redirect()->back();
    }
}
