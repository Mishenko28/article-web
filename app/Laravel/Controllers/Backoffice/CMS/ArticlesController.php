<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Backoffice\CMS\ArticlesRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class ArticlesController extends Controller
{
    private const TEXT_FIELDS = [
        'newsletter_title',
        'newsletter_heading',
        'newsletter_description',
    ];

    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'Articles';

        $this->data['variables'] = CMS::where('page', 'articles')->get();

        return view('backoffice.cms.articles', $this->data);
    }

    public function update(ArticlesRequest $request)
    {
        DB::beginTransaction();

        try {
            $fields = $request->only(self::TEXT_FIELDS);

            foreach ($fields as $section => $value) {
                if (blank($value)) {
                    CMS::where('page', 'articles')->where('section', $section)->delete();
                    continue;
                }

                $row = CMS::firstOrNew([
                    'page' => 'articles',
                    'section' => $section,
                ]);

                $row->content = $value;
                $row->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server error. Please try again later.");
            return redirect()->back();
        }

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "Successfully updated.");
        return redirect()->route('backoffice.cms.articles.index');
    }
}
