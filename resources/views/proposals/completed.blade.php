@extends('layouts.app')

@section('content')
    <div class="mb-4 mt-4 flex justify-start">
        <!-- Back to Contacts Button -->
        <a href="{{ route('contacts.index') }}"
            class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
            Back to Home
        </a>
    </div>

    <div class="container">
        <h1 class="text-2xl font-bold mb-4">Completed Proposals</h1>
        <table class="min-w-full border-collapse border border-gray-300 shadow-sm">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left border border-gray-300">#</th>
                    <th class="py-3 px-6 text-left border border-gray-300">Name</th>
                    <th class="py-3 px-6 text-left border border-gray-300">Number</th>
                    <th class="py-3 px-6 text-left border border-gray-300">Email</th>
                    <th class="py-3 px-6 text-left border border-gray-300">District</th>
                    <th class="py-3 px-6 text-left border border-gray-300">Address</th>
                    <th class="py-3 px-6 text-left border border-gray-300">Reason</th>
                    <th class="py-3 px-6 text-center border border-gray-300">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm font-light">
                @forelse ($completedProposals as $index => $completedProposal)
                    <tr class="hover:bg-gray-100 border-b border-gray-300">
                        <td class="py-3 px-6 border border-gray-300">
                            {{ ($completedProposals->currentPage() - 1) * $completedProposals->perPage() + $index + 1 }}
                        </td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->name }}</td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->number }}</td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->email }}</td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->district }}</td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->address }}</td>
                        <td class="py-3 px-6 border border-gray-300">{{ $completedProposal->reason }}</td>
                        <td class="py-3 px-6 text-center border border-gray-300">
                            <a href="{{ route('completedProposals.edit1', $completedProposal->id) }}"
                                class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('completedProposals.delete1', $completedProposal->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this proposal?')">Delete</button>
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-3 px-6 text-center text-gray-500">No completed proposals found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
