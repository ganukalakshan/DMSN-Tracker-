<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'number' => 'required|string|max:20',
                'city' => 'nullable|string|max:255',
                'message' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $contact = Contact::create($request->all());

            $contacts = Contact::orderBy('created_at', 'desc')->paginate(10);
            $tableHtml = view('contacts.table', compact('contacts'))->render();

            return response()->json([
                'status' => 'success',
                'message' => 'Contact form submitted successfully',
                'data' => $contact,
                'tableHtml' => $tableHtml
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while submitting the form'
            ], 500);
        }
    }

    public function export()
    {
        $fileName = 'contacts_' . date('Y-m-d') . '.csv';
        $contacts = Contact::all();

        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );

        $columns = array('Name', 'Email', 'Number', 'City', 'Message', 'Submitted At');

        $callback = function () use ($contacts, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($contacts as $contact) {
                $row = [
                    $contact->name,
                    $contact->email,
                    $contact->number,
                    $contact->city,
                    $contact->message,
                    $contact->created_at,
                ];
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $contacts = Contact::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $completedContacts = DB::table('completed_contacts')->orderBy('completed_at', 'desc')->get();

        if ($request->ajax()) {
            return response()->json([
                'table' => view('contacts.table', compact('contacts'))->render(),
                'completedTable' => view('contacts.completed', compact('completedContacts'))->render(),
                'pagination' => $contacts->links()->toHtml(),
            ]);
        }

        return view('contacts.index', compact('contacts', 'completedContacts'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->status = $validated['status'];
        $contact->save();

        return redirect()->route('contacts.index')->with('success', 'Status updated successfully!');
    }

    public function submitReason(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $contact = Contact::findOrFail($id);

        DB::table('completed_contacts')->insert([
            'name' => $contact->name,
            'email' => $contact->email,
            'number' => $contact->number,
            'city' => $contact->city,
            'message' => $contact->message,
            'reason' => $validated['reason'],
            'completed_at' => now(),
        ]);

        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Reason submitted and contact moved to completed!');
    }
    // Method to check for new contacts after the last check
    public function checkNewContacts(Request $request)
    {
        // Get the time of the last check, default to 1 minute ago if none provided
        $lastCheck = $request->input('last_check', now()->subMinutes(1));

        // Get new contacts created after the last check
        $newContacts = Contact::where('created_at', '>', $lastCheck)->first();

        // If new contacts are found, return the first one; otherwise, return null
        return response()->json([
            'new_contacts' => $newContacts ? [
                'id' => $newContacts->id,
                'name' => $newContacts->name,
                'email' => $newContacts->email,
                'created_at' => $newContacts->created_at->toDateTimeString(),
            ] : null
        ]);
    }
    public function updateNote(Request $request, $id)
    {
        $request->validate([
            'note' => 'nullable|string|max:255',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->note = $request->note;
        $contact->save();

        return redirect()->back()->with('success', 'Note updated successfully.');
    }
    /**
     * Remove the specified contact from storage.
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id); // Find the contact or throw 404
        $contact->delete(); // Delete the contact

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }
    public function edit($id)
    {
        $contact = Contact::findOrFail($id); // Find the contact or throw 404
        return view('contacts.edit', compact('contact')); // Return the edit view with the contact data
    }
    /**
     * Update the specified contact in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'number' => 'required|string|max:15',
            'city' => 'required|string|max:100',
            'message' => 'nullable|string',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update($validatedData);

        // Flash success message
        session()->flash('success', 'Contact updated successfully!');

        // Redirect back to the contacts index route
        return redirect()->route('contacts.index');
    }

}
