@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Edit Completed Contact</h1>

        <form action="{{ route('completedContacts.update', $contact->id) }}" method="POST"
            class="p-4 border rounded shadow-sm bg-light">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" id="name" name="name" value="{{ $contact->name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ $contact->email }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="number" class="form-label">Number</label>
                <input type="text" id="number" name="number" value="{{ $contact->number }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" id="city" name="city" value="{{ $contact->city }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea id="message" name="message" rows="4" class="form-control">{{ $contact->message }}</textarea>
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label">Description (Staff)</label>
                <textarea id="reason" name="reason" rows="4" class="form-control">{{ $contact->reason }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Update Contact
            </button>
        </form>
    </div>
@endsection
