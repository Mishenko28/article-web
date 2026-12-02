<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Contact;
use App\Laravel\Requests\PageRequest;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->data['title_page'] = 'Contact Messages';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Contact::latest('updated_at')->paginate(15);
        return view('backoffice.contact-message.index', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Contact::find($id);
        return view('backoffice.contact-message.show', $this->data);
    }
}
