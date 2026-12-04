<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\CMS;
use App\Laravel\Enums\Category;
use App\Laravel\Models\Contact;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Web\ContactRequest;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'Home';

        $this->data['variables'] = CMS::where('page', 'home')->get();

        $this->data['featured'] = Article::where('is_active', true)->where('is_featured', true)->latest('created_at')->first();

        $this->data['latest'] = Article::where('is_active', true)
            ->latest('created_at')
            ->take(3)
            ->get();

        $this->data['trending'] = Article::where('is_active', true)
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        $topic_counts = Article::where('is_active', true)
            ->selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->orderByDesc('count')
            ->limit(8)
            ->pluck('count', 'category')
            ->toArray();
        $this->data['topic_counts'] = $topic_counts;

        $this->data['topics'] = array_map(
            fn($count, $category) => [
                'name' => $category,
                'icon' => Category::tryFrom($category)->icon(),
                'count' => $count . ' stories',
            ],
            array_values($topic_counts),
            array_keys($topic_counts)
        );

        return view('web.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        $this->data['title_page'] = 'About';

        $this->data['variables'] = CMS::where('page', 'about')->get();

        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        $this->data['title_page'] = 'Contact';

        $this->data['variables'] = CMS::where('page', 'contact')->get();

        return view('web.contact', $this->data);
    }

    public function contact_form(ContactRequest $request)
    {
        DB::beginTransaction();

        try {
            $contact = new Contact;
            $contact->name = strtoupper($request->input('name'));
            $contact->email = strtolower($request->input('email'));
            $contact->subject = trim($request->input('subject'));
            $contact->message = trim($request->input('message'));
            $contact->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server error. Please try again later.");
        }

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "Form successfully submitted.");

        return redirect()->back();
    }

    public function articles(PageRequest $request)
    {
        $this->data['title_page'] = 'Articles';

        $this->data['variables'] = CMS::where('page', 'articles')->get();

        $search = request()->query('search');
        $category = request()->query('category');

        $query = Article::where('is_active', true);

        if (filled($category)) {
            $query->where('category', $category);
        }

        if (filled($search)) {
            $term = trim((string) $search);
            $like = '%' . $term . '%';

            $query->where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('content', 'like', $like);
            });
        }

        $this->data['articles'] = $query->paginate(9)->withQueryString();
        $this->data['categories'] = Category::cases();

        $this->data['current_category'] = $category;
        $this->data['current_search'] = $search;


        $this->data['featured'] = Article::where('is_active', true)->where('is_featured', true)->latest('created_at')->first();

        $this->data['most_read'] = Article::where('is_active', true)
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $article = Article::where('is_active', true)
                ->where('id', $id)
                ->first();

            $article->increment('views');

            $this->data['title_page'] = $article->name;

            $this->data['variables'] = CMS::where('page', 'article')->get();

            $this->data['article'] = $article;

            $this->data['prev'] = Article::where('is_active', true)
                ->where('created_at', '<', $article->created_at)
                ->latest('created_at')
                ->first();

            $this->data['next'] = Article::where('is_active', true)
                ->where('created_at', '>', $article->created_at)
                ->oldest('created_at')
                ->first();

            $this->data['related'] = Article::where('is_active', true)
                ->where('category', $article->category)
                ->where('id', '!=', $article->id)
                ->latest('created_at')
                ->take(3)
                ->get();

            DB::commit();

            return view('web.article', $this->data);
        } catch (\Throwable $th) {
            DB::rollback();
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server error. Please try again later.");
            return redirect()->back();
        }
    }
}
