{{-- resources/views/permit/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Permit</h4>
        </div>

        <div class="card-body">
            {{-- Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('permits.update', $permit->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Permit Type --}}
                <div class="mb-3">
                    <label class="form-label">Permit Type</label>
                    <select name="permit_type_id" class="form-control" required>
                        @foreach($permitTypes as $type)
                            <option value="{{ $type->id }}"
                                {{ $permit->permit_types_id == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Purpose --}}
                <div class="mb-3">
                    <label class="form-label">Purpose</label>
                    <input type="text"
                           name="purpose"
                           class="form-control"
                           value="{{ $permit->purpose }}"
                           required>
                </div>

                {{-- Needed Date --}}
                <div class="mb-3">
                    <label class="form-label">Needed Date</label>
                    <input type="date"
                           name="needed_at"
                           class="form-control"
                           value="{{ \Carbon\Carbon::parse($permit->needed_at)->format('Y-m-d') }}"
                           required>
                </div>

                {{-- Optional: Upload new document --}}
                <div class="mb-3">
                    <label class="form-label">Replace Document (PDF)</label>
                    <input type="file"
                           name="document"
                           class="form-control"
                           accept=".pdf">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('permits.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Update Permit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>  
@endsection
