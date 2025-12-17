@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header"><h4>Apply for Permit</h4></div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('permits.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Permit Type</label>
                    <select name="permit_type_id" class="form-control" required>
                        <option value="">Select Permit Type</option>
                        @foreach($permitTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose</label>
                    <input type="text" name="purpose" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Needed Date</label>
                    <input type="date" name="needed_at" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Document (PDF)</label>
                    <input type="file" name="document" class="form-control" accept=".pdf,.doc,.docx" required>
                </div>

                <button type="submit" class="btn btn-primary">Submit Permit</button>
            </form>
        </div>
    </div>
</div>
@endsection
