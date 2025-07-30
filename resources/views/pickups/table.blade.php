@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4 text-center">Pickup Submissions</h1>

        <!-- Check if there are any pickups -->
        @if ($pickups->count() > 0)
            @foreach ($pickups as $key => $pickup)
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-dark text-center">
                            <tr>
                                <th colspan="2">Submission
                                    #{{ ($pickups->currentPage() - 1) * $pickups->perPage() + $key + 1 }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td>{{ $pickup->name }}</td>
                            </tr>
                            <tr>
                                <th>Number</th>
                                <td>{{ $pickup->number }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $pickup->email }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $pickup->address }}</td>
                            </tr>
                            <tr>
                                <th>Recipient Name</th>
                                <td>{{ $pickup->recName }}</td>
                            </tr>
                            <tr>
                                <th>Recipient Number</th>
                                <td>{{ $pickup->recNumber }}</td>
                            </tr>
                            <tr>
                                <th>Recipient Email</th>
                                <td>{{ $pickup->recEmail }}</td>
                            </tr>
                            <tr>
                                <th>Recipient Address</th>
                                <td>{{ $pickup->recAddress }}</td>
                            </tr>
                            <tr>
                                <th>Pickup Date</th>
                                <td>{{ $pickup->pDate }}</td>
                            </tr>
                            <tr>
                                <th>Payment</th>
                                <td>{{ $pickup->payment }}</td>
                            </tr>
                            <tr>
                                <th>Vehicle</th>
                                <td>{{ $pickup->vehicle }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $pickup->pDescription }}</td>
                            </tr>
                            <tr>
                                <th>Pickup Address</th>
                                <td>{{ $pickup->pAddress }}</td>
                            </tr>
                            <tr>
                                <th>Special Instructions</th>
                                <td>{{ $pickup->pSpectial }}</td>
                            </tr>
                            <tr>
                                <th>Submitted At</th>
                                <td>{{ $pickup->created_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Actions</th>
                                <td class="d-flex justify-content-start">
                                    <a href="{{ route('pickups.edit', $pickup->id) }}" class="btn btn-warning btn-sm me-2"
                                        title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('pickups.destroy', $pickup->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this submission?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <th>Note</th>
                                <td>
                                    <form action="{{ route('pickups.updateNote', $pickup->id) }}" method="POST"
                                        class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="note" class="form-control form-control-sm" placeholder="Enter note">{{ $pickup->note }}</textarea>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <form action="{{ route('pickups.updateStatus', $pickup->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="status"
                                            onchange="if(this.value === 'approved') { document.getElementById('reason-{{ $pickup->id }}').style.display = 'block'; } else { this.form.submit(); }"
                                            class="form-select">
                                            <option value="pending" {{ $pickup->status === 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="approved"
                                                {{ $pickup->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        </select>
                                        <textarea name="reason" id="reason-{{ $pickup->id }}" class="form-control mt-2" placeholder="Enter the reason"
                                            style="display:none;">{{ $pickup->reason }}</textarea>
                                        <button type="submit" class="btn btn-primary mt-2">Submit</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endforeach
            <div class="d-flex justify-content-center mt-4">
                {{ $pickups->links() }}
            </div>
        @else
            <div class="alert alert-warning text-center" role="alert">
                No pickup submissions found.
            </div>
        @endif
        <div class="text-center mt-4">
            <a href="{{ route('contacts.index') }}" class="btn btn-primary">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>
@endsection
