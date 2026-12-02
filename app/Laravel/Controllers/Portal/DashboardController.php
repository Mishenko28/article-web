<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class DashboardController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $user = auth('web')->user();

        $this->data['title_page'] = 'Dashboard';

        $this->data['user'] = $user;

        $this->data['total_articles'] = Article::where('user_id', $user->id)->count();

        $this->data['total_views'] = Article::where('user_id', $user->id)->sum('views');

        return view('portal.dashboard', $this->data);
    }
}
