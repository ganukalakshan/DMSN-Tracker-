@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-2xl font-bold mb-4">Edit Completed Proposal</h1>
        <form action="{{ route('completedProposals.update1', $completedProposal->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Name</label>
                <input type="text" name="name" id="name" value="{{ $completedProposal->name }}" required
                    class="form-control">
            </div>
            <div class="mb-4">
                <label for="number" class="block text-gray-700">Number</label>
                <input type="text" name="number" id="number" value="{{ $completedProposal->number }}" required
                    class="form-control">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ $completedProposal->email }}" required
                    class="form-control">
            </div>
            <div class="mb-4">
                <label for="district" class="block text-gray-700">District</label>
                <input type="text" name="district" id="district" value="{{ $completedProposal->district }}" required
                    class="form-control">
            </div>
            <div class="mb-4">
                <label for="address" class="block text-gray-700">Address</label>
                <input type="text" name="address" id="address" value="{{ $completedProposal->address }}" required
                    class="form-control">
            </div>
            <div class="mb-4">
                <label for="reason" class="block text-gray-700">Reason</label>
                <textarea name="reason" id="reason" required class="form-control">{{ $completedProposal->reason }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Proposal</button>
        </form>
    </div>
@endsection
