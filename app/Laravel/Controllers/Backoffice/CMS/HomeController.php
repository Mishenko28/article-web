<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Backoffice\CMS\HomeRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    private const TEXT_FIELDS = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'topics_title',
        'topics_heading',
        'newsletter_title',
        'newsletter_heading',
        'newsletter_description',
    ];

    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'Home';

        $this->data['variables'] = CMS::where('page', 'home')->get();

        return view('backoffice.cms.home', $this->data);
    }

    public function update(HomeRequest $request)
    {
        DB::beginTransaction();

        try {
            $fields = $request->only(self::TEXT_FIELDS);

            foreach ($fields as $section => $value) {
                if (blank($value)) {
                    CMS::where('page', 'home')->where('section', $section)->delete();
                    continue;
                }

                $row = CMS::firstOrNew([
                    'page' => 'home',
                    'section' => $section,
                ]);

                $row->content = $value;
                $row->save();
            }

            if ($request->hasFile('hero_image')) {
                $row = CMS::firstOrNew([
                    'page' => 'home',
                    'section' => 'hero_image',
                ]);

                if ($row->content) {
                    Storage::disk('public')->delete($row->content);
                }

                $row->content = $request->file('hero_image')->store('cms/home', 'public');
                $row->save();
            } elseif ($request->boolean('remove_hero_image')) {
                $row = CMS::where('page', 'home')->where('section', 'hero_image')->first();

                if ($row) {
                    if ($row->content) {
                        Storage::disk('public')->delete($row->content);
                    }

                    $row->delete();
                }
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
        return redirect()->route('backoffice.cms.home.index');
    }
}
