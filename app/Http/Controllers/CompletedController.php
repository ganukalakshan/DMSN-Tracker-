<?php

namespace App\Http\Controllers;

use App\Models\CompletedContact;
use Illuminate\Http\Request;

class CompletedController extends Controller
{
    public function index()
    {
        $completedContacts = CompletedContact::all(); // Fetch all completed contacts
        return view('completedContacts.index', compact('completedContacts'));
    }
    /**
     * Show the form for editing the specified contact.
     */
    public function edit($id)
    {
        $contact = CompletedContact::findOrFail($id);
        return view('completedContacts.edit', compact('contact'));
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'number' => 'required|string|max:20',
            'city' => 'nullable|string|max:255',
            'message' => 'required|string',
            'reason' => 'required|string',
        ]);

        $contact = CompletedContact::findOrFail($id);
        $contact->update($request->all());

        return redirect()->route('completedContacts.index')
            ->with('success', 'Contact updated successfully.');
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy($id)
    {
        $contact = CompletedContact::findOrFail($id);
        $contact->delete();

        return redirect()->route('completedContacts.index')
            ->with('success', 'Contact deleted successfully.');
    }
}