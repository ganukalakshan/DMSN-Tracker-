@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4 text-center">Completed Pickups</h1>

        @if ($completedPickups->count() > 0)
            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Pickup Date</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($completedPickups as $key => $pickup)
                            <tr>
                                <td>{{ ($completedPickups->currentPage() - 1) * $completedPickups->perPage() + $key + 1 }}
                                </td>
                                <td>{{ $pickup->name }}</td>
                                <td>{{ $pickup->email }}</td>
                                <td>{{ $pickup->pDate }}</td>
                                <td>{{ $pickup->reason }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $completedPickups->links() }}
            </div>
        @else
            <div class="alert alert-warning text-center">
                No completed pickups found.
            </div>
        @endif
    </div>
    <div class="mb-4 mt-4 flex justify-start">
        <!-- Back to Contacts Button -->
        <a href="{{ route('contacts.index') }}"
            class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
            Back to Contacts
        </a>
    </div>
@endsection
