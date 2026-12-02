<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Backoffice\CMS\AboutRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    private const TEXT_FIELDS = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'mission',
        'vision',
        'article_published',
        'registered_users',
        'letter_subscribers',
        'founded_in',
        'story_title',
        'story_heading',
        'story_paragraph_1',
        'story_paragraph_2',
        'milestone1_year',
        'milestone1_title',
        'milestone1_text',
        'milestone2_year',
        'milestone2_title',
        'milestone2_text',
        'milestone3_year',
        'milestone3_title',
        'milestone3_text',
        'milestone4_year',
        'milestone4_title',
        'milestone4_text',
        'milestone5_year',
        'milestone5_title',
        'milestone5_text',
        'values_title',
        'values_heading',
        'value1_icon',
        'value1_title',
        'value1_text',
        'value2_icon',
        'value2_title',
        'value2_text',
        'value3_icon',
        'value3_title',
        'value3_text',
        'value4_icon',
        'value4_title',
        'value4_text',
        'cta_title',
        'cta_heading',
        'cta_description',
        'cta_button_text',
    ];

    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'About';

        $this->data['variables'] = CMS::where('page', 'about')->get();

        return view('backoffice.cms.about', $this->data);
    }

    public function update(AboutRequest $request)
    {
        DB::beginTransaction();

        try {
            $fields = $request->only(self::TEXT_FIELDS);

            foreach ($fields as $section => $value) {
                if (blank($value)) {
                    CMS::where('page', 'about')->where('section', $section)->delete();
                    continue;
                }

                $row = CMS::firstOrNew([
                    'page' => 'about',
                    'section' => $section,
                ]);

                $row->content = $value;
                $row->save();
            }

            if ($request->hasFile('hero_image')) {
                $row = CMS::firstOrNew([
                    'page' => 'about',
                    'section' => 'hero_image',
                ]);

                if ($row->content) {
                    Storage::disk('public')->delete($row->content);
                }

                $row->content = $request->file('hero_image')->store('cms/about', 'public');
                $row->save();
            } elseif ($request->boolean('remove_hero_image')) {
                $row = CMS::where('page', 'about')->where('section', 'hero_image')->first();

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
        return redirect()->route('backoffice.cms.about.index');
    }
}
