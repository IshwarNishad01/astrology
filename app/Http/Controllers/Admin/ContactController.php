<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = ContactInquiry::latest()->paginate(15);

        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(ContactInquiry $contact)
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(ContactInquiry $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contact inquiry deleted successfully.');
    }
}
