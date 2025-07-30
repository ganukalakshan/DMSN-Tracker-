<head>
    <style>
        /* Table Styling */
        .overflow-x-auto {
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #1D4ED8;
            /* Blue background for header */
            color: white;
            font-weight: bold;
        }

        tbody tr {
            border-bottom: 1px solid #E5E7EB;
            /* Light grey border */
        }

        tbody tr:hover {
            background-color: #E0F2FE;
            /* Light blue hover effect */
        }

        td {
            color: #4B5563;
            /* Dark grey text for rows */
            font-size: 14px;
            word-wrap: break-word;
        }

        td.truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* No data row styling */
        .text-center {
            text-align: center;
            font-size: 16px;
            color: #6B7280;
            /* Grey text */
        }

        /* Button Styling */
        a,
        button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3B82F6;
            /* Blue button */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
        }

        a:hover,
        button:hover {
            background-color: #2563EB;
            /* Darker blue on hover */
            transform: translateY(-2px);
            /* Lift effect */
        }

        a:focus,
        a:active,
        button:focus,
        button:active {
            background-color: #1D4ED8;
            outline: none;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
            /* Focus effect */
        }

        /* General Layout */
        .mb-4 {
            margin-bottom: 20px;
        }

        .mt-4 {
            margin-top: 20px;
        }

        .flex {
            display: flex;
        }

        .justify-start {
            justify-content: flex-start;
        }

        .justify-center {
            justify-content: center;
        }

        .space-x-2>*:not(:last-child) {
            margin-right: 8px;
        }
    </style>
</head>

<!-- Table -->
<div class="overflow-x-auto bg-white shadow-lg rounded-lg border border-gray-200">
    <table class="min-w-full table-auto text-left table-striped">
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
                    <td class="px-6 py-4 text-sm truncate">{{ $contact->email }}</td>
                    <td class="px-6 py-4 text-sm">{{ $contact->number }}</td>
                    <td class="px-6 py-4 text-sm">{{ $contact->city }}</td>
                    <td class="px-6 py-4 text-sm">{{ $contact->message }}</td>
                    <td class="px-6 py-4 text-sm">{{ $contact->reason }}</td>
                    <td class="px-6 py-4 text-sm">{{ $contact->completed_at }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex space-x-2 justify-center">
                            <!-- Edit Button -->
                            <a href="{{ route('completedContacts.edit', $contact->id) }}"
                                class="px-4 py-2 bg-yellow-500 text-white font-semibold rounded-md hover:bg-yellow-600 transition">
                                Edit
                            </a>
                            <!-- Delete Button -->
                            <form action="{{ route('completedContacts.destroy', $contact->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-2 bg-red-500 text-white font-semibold rounded-md hover:bg-red-600 transition"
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
        Back to Home
    </a>
</div>
