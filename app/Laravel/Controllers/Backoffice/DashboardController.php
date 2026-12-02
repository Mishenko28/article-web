<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class DashboardController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'Dashboard';
        $this->data['article_total'] = Article::count();
        $this->data['article_active_total'] = Article::where('is_active', true)->count();
        $this->data['article_inactive_total'] = Article::where('is_active', false)->count();

        return view('backoffice.dashboard', $this->data);
    }
}
