<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Backoffice\CMS\ContactRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    private const TEXT_FIELDS = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'form_heading',
        'form_submit_text',
        'form_note',
        'contact_heading',
        'email_label',
        'email',
        'telephone_label',
        'telephone',
        'address_label',
        'address',
        'twitter',
        'instagram',
        'linkedin',
        'facebook',
        'office_hours',
        'faq_title',
        'faq_heading',
        'faq_description',
        'faq_button_text',
        'faq1_question',
        'faq1_answer',
        'faq2_question',
        'faq2_answer',
        'faq3_question',
        'faq3_answer',
        'faq4_question',
        'faq4_answer',
        'faq5_question',
        'faq5_answer',
    ];

    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['title_page'] = 'Contact';

        $this->data['variables'] = CMS::where('page', 'contact')->get();

        return view('backoffice.cms.contact', $this->data);
    }

    public function update(ContactRequest $request)
    {
        DB::beginTransaction();

        try {
            $fields = $request->only(self::TEXT_FIELDS);

            foreach ($fields as $section => $value) {
                if (blank($value)) {
                    CMS::where('page', 'contact')->where('section', $section)->delete();
                    continue;
                }

                $row = CMS::firstOrNew([
                    'page' => 'contact',
                    'section' => $section,
                ]);

                $row->content = $value;
                $row->save();
            }

            if ($request->hasFile('hero_image')) {
                $row = CMS::firstOrNew([
                    'page' => 'contact',
                    'section' => 'hero_image',
                ]);

                if ($row->content) {
                    Storage::disk('public')->delete($row->content);
                }

                $row->content = $request->file('hero_image')->store('cms/contact', 'public');
                $row->save();
            } elseif ($request->boolean('remove_hero_image')) {
                $row = CMS::where('page', 'contact')->where('section', 'hero_image')->first();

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
        return redirect()->route('backoffice.cms.contact.index');
    }
}
