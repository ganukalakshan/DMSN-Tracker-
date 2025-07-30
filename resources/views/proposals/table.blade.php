@extends('layouts.app')

<table class="min-w-full border-collapse border border-gray-300 shadow-sm">
    <thead>
        <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
            <th class="py-3 px-6 text-left border border-gray-300">#</th>
            <th class="py-3 px-6 text-left border border-gray-300">Name</th>
            <th class="py-3 px-6 text-left border border-gray-300">Number</th>
            <th class="py-3 px-6 text-left border border-gray-300">Email</th>
            <th class="py-3 px-6 text-left border border-gray-300">District</th>
            <th class="py-3 px-6 text-left border border-gray-300">Address</th>
            <th class="py-3 px-6 text-left border border-gray-300">Submitted At</th>
            <th class="py-3 px-6 text-center border border-gray-300">Actions</th>
            <th class="py-3 px-6 text-center border border-gray-300">Note(Staff)</th>
            <th class="py-3 px-6 text-center border border-gray-300">Status</th>



        </tr>
    </thead>
    <tbody class="text-gray-700 text-sm font-light">
        @forelse ($proposals as $index => $proposal)
            <tr class="hover:bg-gray-100 border-b border-gray-300">
                <td class="py-3 px-6 border border-gray-300">
                    {{ ($proposals->currentPage() - 1) * $proposals->perPage() + $index + 1 }}
                </td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->name }}</td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->number }}</td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->email }}</td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->district }}</td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->address }}</td>
                <td class="py-3 px-6 border border-gray-300">{{ $proposal->created_at->format('Y-m-d H:i:s') }}</td>
                <td class="py-3 px-6 text-center border border-gray-300">
                    <a href="{{ route('proposals.edit', $proposal->id) }}"
                        class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('proposals.destroy', $proposal->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline ml-2"
                            onclick="return confirm('Are you sure you want to delete this proposal?')">Delete</button>
                    </form>
                </td>
                <td class="py-3 px-6 border border-gray-300">
                    <form action="{{ route('contacts.updateNote', $proposal->id) }}" method="POST"
                        style="display: flex; gap: 5px;">
                        @csrf
                        @method('PUT')
                        <textarea name="note" cols="30" rows="3" class="form-control form-control-sm" placeholder="Enter note">{{ $proposal->note }}</textarea>
                        <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
                    </form>
                </td>
                <td class="py-3 px-6 text-center border border-gray-300">
                    <form action="{{ route('proposals.updateStatus', $proposal->id) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('PUT')
                        <select name="status"
                            onchange="if(this.value === 'approved') { document.getElementById('reason-{{ $proposal->id }}').style.display = 'block'; } else { this.form.submit(); }"
                            class="form-select">
                            <option value="pending" {{ $proposal->status === 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="approved" {{ $proposal->status === 'approved' ? 'selected' : '' }}>Completed
                            </option>
                        </select>
                        <textarea name="reason" id="reason-{{ $proposal->id }}" class="form-control mt-2" placeholder="Enter the reason"
                            style="display:none;"></textarea>
                        <button type="submit" class="btn btn-primary mt-2">Submit</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="py-3 px-6 text-center text-gray-500">No proposals found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
