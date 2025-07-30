@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>Edit Pickup</h1>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pickups.update', $pickup->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $pickup->name }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="number">Number</label>
                <input type="text" name="number" id="number" class="form-control" value="{{ $pickup->number }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $pickup->email }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label for="address">Address</label>
                <textarea name="address" id="address" class="form-control" rows="2" required>{{ $pickup->address }}</textarea>
            </div>

            <!-- Add all other fields as required -->

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Pickup</button>
                <a href="{{ route('pickups.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
        <div class="mb-4 mt-4 flex justify-start">
            <!-- Back to Contacts Button -->
            <a href="{{ route('pickups.index') }}"
                class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
                Back to pickups
            </a>
            <a href="{{ route('contacts.index') }}"
                class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
                Back to Home
            </a>
        </div>
    </div>
@endsection
