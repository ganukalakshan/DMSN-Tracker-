<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pickup;
use App\Models\CompletedPickup;

class PickupController extends Controller
{
    public function submit(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'recName' => 'required|string|max:255',
            'recNumber' => 'required|string|max:20',
            'recEmail' => 'required|email|max:255',
            'recAddress' => 'required|string',
            'pDate' => 'required|date',
            'payment' => 'required|string',
            'vehicle' => 'required|string',
            'pDescription' => 'required|string',
            'pAddress' => 'required|string',
            'pSpectial' => 'nullable|string',
        ]);

        Pickup::create($validatedData);

        return response()->json([
            'message' => 'Pickup data submitted successfully',
        ], 201);
    }

    // Method to display the table view
    public function index()
    {
        $pickups = Pickup::paginate(10); // Adjust the number as needed
        return view('pickups.table', compact('pickups'));
    }
    public function edit($id)
    {
        $pickup = Pickup::findOrFail($id);
        return view('pickups.edit', compact('pickup'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'number' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            // Validate other fields as necessary
        ]);

        $pickup = Pickup::findOrFail($id);
        $pickup->update($request->all());

        return redirect()->route('pickups.index')->with('success', 'Pickup updated successfully.');
    }

    public function destroy($id)
    {
        $pickup = Pickup::findOrFail($id);
        $pickup->delete();

        return redirect()->route('pickups.index')->with('success', 'Pickup deleted successfully.');
    }
    public function updateNote(Request $request, $id)
    {
        $pickup = Pickup::findOrFail($id);
        $request->validate([
            'note' => 'nullable|string|max:255',
        ]);
        $pickup->note = $request->note;
        $pickup->save();

        return redirect()->back()->with('success', 'Note updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $pickup = Pickup::findOrFail($id);

        if ($request->status === 'approved') {
            $request->validate([
                'reason' => 'required|string|max:255',
            ]);

            // Move data to completed_pickups
            CompletedPickup::create($pickup->toArray() + ['reason' => $request->reason]);

            // Delete from pickups table
            $pickup->delete();

            return redirect()->route('completed.pickups.index')->with('success', 'Pickup approved and moved to completed pickups.');
        }

        $pickup->status = $request->status;
        $pickup->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    public function completedPickups()
    {
        $completedPickups = CompletedPickup::paginate(10);
        return view('completed_pickups.index', compact('completedPickups'));
    }
}