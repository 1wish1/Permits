@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Success / Error messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Create Permit Type Form --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header">
            <h4>Create New Permit Type</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('permit-types.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Permit Type Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Create Permit Type</button>
            </form>
        </div>
    </div>

    {{-- List of Permit Types --}}
    <div class="row">
    @foreach($permitTypes as $type)
<div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">{{ $type->name }}</h5>
            <p class="card-text">{{ $type->description }}</p>

            {{-- REQUEST COUNT --}}
            <span class="badge bg-info text-dark">
                {{ $type->permits_count }} Requests
            </span>
        </div>

        <div class="card-footer d-flex justify-content-between">
            {{-- VIEW REQUESTS --}}
            <a href="{{ route('permit-types.show', $type->id) }}"
               class="btn btn-sm btn-primary">
                View Requests
            </a>

            {{-- EDIT --}}
            <a href="{{ route('permit-types.edit', $type->id) }}"
               class="btn btn-sm btn-warning">
                Edit
            </a>

            {{-- DELETE --}}
            <form action="{{ route('permit-types.destroy', $type->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endforeach

    </div>

</div>
@endsection
