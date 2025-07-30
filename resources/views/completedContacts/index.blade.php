@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-10">
        <h1 class="text-xl font-semibold mb-4">Completed Contacts</h1>

        <div class="overflow-x-auto bg-white shadow-lg rounded-lg border border-gray-200">
            <table class="min-w-full table-auto text-left">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-6 py-3 text-sm font-semibold">Name</th>
                        <th class="px-6 py-3 text-sm font-semibold">Email</th>
                        <th class="px-6 py-3 text-sm font-semibold">Number</th>
                        <th class="px-6 py-3 text-sm font-semibold">City</th>
                        <th class="px-6 py-3 text-sm font-semibold">Message</th>
                        <th class="px-6 py-3 text-sm font-semibold">Description (Staff)</th>
                        <th class="px-6 py-3 text-sm font-semibold">Completed At</th>
                        <th class="px-6 py-3 text-sm font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse ($completedContacts as $contact)
                        <tr class="border-b hover:bg-blue-50">
                            <td class="px-6 py-4 text-sm">{{ $contact->name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->email }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->number }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->city }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->message }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->reason }}</td>
                            <td class="px-6 py-4 text-sm">{{ $contact->completed_at }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex space-x-2">
                                    <a href="{{ route('completedContacts.edit', $contact->id) }}"
                                        class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                                        Edit
                                    </a>
                                    <form action="{{ route('completedContacts.destroy', $contact->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600"
                                            onclick="return confirm('Are you sure you want to delete this contact?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-gray-500 py-4">No completed contacts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mb-4 mt-4 flex justify-start">
            <!-- Back to Contacts Button -->
            <a href="{{ route('contacts.index') }}"
                class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
                Back to Contacts
            </a>
        </div>
    </div>
@endsection
