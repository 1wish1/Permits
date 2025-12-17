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

    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Permit Type</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('permit-types.update', $permitType->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Permit Type Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $permitType->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3">{{ $permitType->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Permit Type</button>
                <a href="{{ route('permit-types.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
