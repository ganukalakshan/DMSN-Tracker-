@extends('layouts.app')

@section('content')
    <div class="container mt-4">



        <!-- Check if there are any contacts -->
        @if ($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Number</th>
                            <th>City</th>
                            <th>Message</th>
                            <th>Submitted At</th>

                            <th>Actions</th>
                            <th>Note (Staff) </th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $key => $contact)
                            <tr>
                                <td>{{ ($contacts->currentPage() - 1) * $contacts->perPage() + $key + 1 }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->number }}</td>
                                <td>{{ $contact->city }}</td>
                                <td>{{ $contact->message }}</td>
                                <td>{{ $contact->created_at->format('Y-m-d H:i:s') }}</td>

                                <td>
                                    <a href="{{ route('contacts.edit', $contact->id) }}"
                                        class="btn btn-warning btn-sm justify-content-center m-2 mb-1"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                            class="bi bi-pencil-square" viewBox="0 0 16 16">
                                            <path
                                                d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                            <path fill-rule="evenodd"
                                                d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                        </svg></a>
                                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-danger btn-sm d-flex justify-content-center m-2"
                                            onclick="return confirm('Are you sure you want to delete this contact?');"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                            </svg>

                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form action="{{ route('contacts.updateNote', $contact->id) }}" method="POST"
                                        style="display: flex; gap: 5px;">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="note" id="" cols="30" rows="3" class="form-control form-control-sm"
                                            value="{{ $contact->note }}" placeholder="Enter note">{{ $contact->note }}</textarea>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
                                    </form>
                                </td>

                                <td>
                                    <form action="{{ route('contacts.updateStatus', $contact->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class="form-select">
                                            <option value="pending" {{ $contact->status === 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="approved"
                                                {{ $contact->status === 'approved' ? 'selected' : '' }}>Completed</option>

                                        </select>
                                    </form>
                                    @if ($contact->status === 'approved')
                                        <form action="{{ route('contacts.submitReason', $contact->id) }}" method="POST"
                                            style="margin-top:10px;">
                                            @csrf
                                            <textarea name="reason" class="form-control" placeholder="Enter the Description" required></textarea>
                                            <button type="submit" class="btn btn-primary mt-2">Submit Description</button>
                                        </form>
                                    @endif
                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $contacts->links() }}
                </div>
            </div>
        @else
            <!-- Show this message if no results are found -->
            <div class="alert alert-warning text-center" role="alert">
                No contacts found for your search.
            </div>
        @endif
    </div>
@endsection
