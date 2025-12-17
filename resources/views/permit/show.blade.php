@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>My Permits</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($permits->isEmpty())
        <p>You have not applied for any permits yet.</p>
    @else
        <div class="row">
            @foreach($permits as $permit)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $permit->permitType->name ?? 'N/A' }}</h5>
                            <p class="card-text">Purpose: {{ $permit->purpose }} <br>
                            Status:
                            <span class="badge rounded-pill px-3 fw-bold text-dark bg-opacity-25
                                @if($permit->status === 'Pending') bg-warning
                                @elseif($permit->status === 'Approved') bg-success
                                @elseif($permit->status === 'Cancelled') bg-secondary
                                @elseif($permit->status === 'Rejected') bg-danger
                                @endif
                            ">
                                {{ strtoupper($permit->status) }}
                            </span>



                            <br>

                            Permit Code: {{ $permit->permit_code }} <br>
                            Filed: {{ \Carbon\Carbon::parse($permit->created_at)->format('Y-m-d') }}<br>
                            Needed at: {{ \Carbon\Carbon::parse($permit->needed_at)->format('Y-m-d') }} <br>
                        </p>

                        </div>

                        @if($permit->documents->count())
                        <div class="card-footer">
                            <strong>Documents:</strong>
                            <ul class="mb-0">
                                @foreach($permit->documents as $doc)
                                    <li>
                                        <a href="{{ Storage::url($doc->filepath) }}" target="_blank">
                                            {{ $doc->filename }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Update/Delete Buttons --}}
                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('permits.edit', $permit->id) }}" class="btn btn-sm btn-warning">Update</a>

                            <form action="{{ route('permits.destroy', $permit->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this permit?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
