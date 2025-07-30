@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4>Edit Contact</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Name Field -->
                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name', $contact->name) }}" placeholder="Enter Name" required>
                            </div>

                            <!-- Email Field -->
                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    value="{{ old('email', $contact->email) }}" placeholder="Enter Email" required>
                            </div>

                            <!-- Number Field -->
                            <div class="form-group mb-3">
                                <label for="number" class="form-label">Phone Number</label>
                                <input type="text" name="number" id="number" class="form-control"
                                    value="{{ old('number', $contact->number) }}" placeholder="Enter Phone Number" required>
                            </div>

                            <!-- City Field -->
                            <div class="form-group mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" name="city" id="city" class="form-control"
                                    value="{{ old('city', $contact->city) }}" placeholder="Enter City" required>
                            </div>

                            <!-- Message Field -->
                            <div class="form-group mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea name="message" id="message" class="form-control" rows="3" placeholder="Enter Message">{{ old('message', $contact->message) }}</textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mb-4 mt-4 flex justify-start">
        <!-- Back to Contacts Button -->
        <a href="{{ route('contacts.index') }}"
            class="inline-block px-6 py-2.5 bg-blue-500 text-white font-semibold text-sm leading-tight uppercase rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-0 active:bg-blue-700 transition duration-150 ease-in-out">
            Back to Home
        </a>
    </div>
@endsection
