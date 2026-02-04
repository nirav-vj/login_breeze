<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::where('user_id', auth()->id())->latest()->get();
        return view('contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();
        $input = $request->except('images');

        if ($request->hasFile('images')) {
            $input['images'] = array_map(fn($file) => $file->store('images', 'public'), $request->file('images'));
        }

        $input['user_id'] = auth()->id();

        \App\Models\Contact::create($input);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Contact $contact)
    {
        $contacts = \App\Models\Contact::all();
        return view('contacts.edit', compact('contact', 'contacts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        // Validation handled by UpdateContactRequest
        $validated = $request->validated();

        $input = $request->except('images');

        if ($request->hasFile('images')) {
            $input['images'] = array_map(fn($file) => $file->store('images', 'public'), $request->file('images'));
        } else {
            $input['images'] = $contact->images;
        }

        $contact->update($input);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact deleted successfully');
    }
}
