<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $type = request('tipo', 'all');
        $status = request('estado', 'all');

        $query = Contact::latest();
        if ($type !== 'all') $query->where('type', $type);
        if ($status !== 'all') $query->where('status', $status);

        $contacts = $query->paginate(20);
        return view('admin.contacts.index', compact('contacts', 'type', 'status'));
    }

    public function show(Contact $contact)
    {
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }
        return view('admin.contacts.show', compact('contact'));
    }

    public function updateStatus(Request $request, Contact $contact)
    {
        $request->validate(['status' => 'required|in:new,read,replied,archived']);
        $contact->update(['status' => $request->status]);
        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Registro eliminado.');
    }
}
