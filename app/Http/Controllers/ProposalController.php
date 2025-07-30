<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proposal;
use Illuminate\Support\Facades\Validator;
use App\Models\CompletedProposal;

class ProposalController extends Controller
{
    public function submit(Request $request)
    {
        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'number' => 'required|string|max:20',
                'email' => 'required|email|max:255',
                'district' => 'required|string|max:255',
                'address' => 'required|string|max:500',
            ]);

            // Return validation errors
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Save the proposal
            $proposal = Proposal::create($request->all());

            // Retrieve updated proposals data
            $proposals = Proposal::orderBy('created_at', 'desc')->paginate(10);
            $tableHtml = view('proposals.table', compact('proposals'))->render();

            // Return success response
            return response()->json([
                'status' => 'success',
                'message' => 'Proposal submitted successfully',
                'data' => $proposal,
                'tableHtml' => $tableHtml
            ], 201);

        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while submitting the proposal'
            ], 500);
        }
    }
    public function index(Request $request)
    {
        // Start with the base query
        $query = Proposal::query();

        // Check if there's a search input
        if ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');

            // Add filters for the search query
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('district', 'like', "%{$search}%")
                ->orWhere('number', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
        }

        // Sort and paginate results
        $proposals = $query->orderBy('created_at', 'desc')->paginate(10);

        // Pass proposals and search term to the view
        return view('proposals.index', compact('proposals'))
            ->with('search', $request->input('search'));
    }

    public function checkNewProposals(Request $request)
    {
        $lastCheck = $request->input('last_check', now()->subMinutes(1));

        $newProposals = Proposal::where('created_at', '>', $lastCheck)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'new_proposals' => $newProposals ? [
                'id' => $newProposals->id,
                'name' => $newProposals->name,
                'email' => $newProposals->email,
                'district' => $newProposals->district,
                'created_at' => $newProposals->created_at->toDateTimeString(),
            ] : null
        ]);
    }
    public function search(Request $request)
    {
        $query = $request->input('search');

        $proposals = Proposal::query()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('district', 'like', "%{$query}%")
            ->orWhere('number', 'like', "%{$query}%")
            ->orWhere('address', 'like', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['proposals' => $proposals]);
    }

    public function edit($id)
    {
        $proposal = Proposal::findOrFail($id);
        return view('proposals.edit', compact('proposal'));
    }
    public function update(Request $request, $id)
    {
        $proposal = Proposal::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'district' => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $proposal->update($request->all());

        return redirect()->route('proposals.index')->with('success', 'Proposal updated successfully.');
    }
    public function destroy($id)
    {
        $proposal = Proposal::findOrFail($id);
        $proposal->delete();

        return redirect()->route('proposals.index')->with('success', 'Proposal deleted successfully.');
    }
    public function updateNote(Request $request, $id)
    {
        $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        $proposal = Proposal::findOrFail($id);
        $proposal->note = $request->note;
        $proposal->save();

        return redirect()->route('proposals.index')->with('success', 'Note updated successfully!');
    }


    // Submit reason for approved status
    public function submitReason(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $proposal = Proposal::findOrFail($id);
        $proposal->reason = $request->reason;
        $proposal->save();

        return redirect()->route('proposals.index')->with('success', 'Description submitted successfully!');
    }

    public function completed()
    {
        $completedProposals = CompletedProposal::paginate(10);
        return view('proposals.completed', compact('completedProposals'));
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved',
            'reason' => 'required_if:status,approved|max:255',
        ]);

        $proposal = Proposal::findOrFail($id);

        if ($request->status === 'approved') {
            // Move to completed_proposals table
            CompletedProposal::create([
                'name' => $proposal->name,
                'number' => $proposal->number,
                'email' => $proposal->email,
                'district' => $proposal->district,
                'address' => $proposal->address,
                'reason' => $request->input('reason'), // Required reason
            ]);

            // Remove from proposals table
            $proposal->delete();

            return redirect()->route('proposals.index')->with('success', 'Proposal marked as completed and moved.');
        }

        $proposal->status = $request->status;
        $proposal->save();

        return redirect()->route('proposals.index')->with('success', 'Proposal status updated successfully!');
    }
    public function edit1($id)
    {
        $completedProposal = CompletedProposal::findOrFail($id);
        return view('proposals.edit1', compact('completedProposal'));
    }

    // Update completed proposal (Renamed as update1)
    public function update1(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'district' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'reason' => 'required|string|max:255',
        ]);

        $completedProposal = CompletedProposal::findOrFail($id);
        $completedProposal->update($request->all());

        return redirect()->route('proposals.completed')->with('success', 'Proposal updated successfully.');
    }

    // Delete completed proposal (Renamed as delete1)
    public function delete1($id)
    {
        $completedProposal = CompletedProposal::findOrFail($id);
        $completedProposal->delete();

        return redirect()->route('proposals.completed')->with('success', 'Proposal deleted successfully.');
    }
}