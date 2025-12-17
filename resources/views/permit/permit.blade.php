@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>All Permit Requests</h3>

    {{-- Filter Buttons by Permit Type --}}
    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="{{ route('permit.permit', ['type' => 'all']) }}" class="btn btn-outline-primary btn-sm">All</a>
        @foreach($permitTypes as $type)
            <a href="{{ route('permit.permit', ['type' => $type->id]) }}" class="btn btn-outline-primary btn-sm">
                {{ $type->name }}
            </a>
        @endforeach
    </div>

    @if($permits->isEmpty())
        <p>No permit requests found.</p>
    @else
        {{-- Make table horizontally scrollable on small screens --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Permit Code</th>
                        <th>Filed At</th>
                        <th>Needed At</th>
                        <th>Documents</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permits as $permit)
                    <tr>
                        <td>{{ $permit->user->name }}</td>
                        <td>{{ $permit->user->email }}</td>
                        <td>{{ $permit->purpose }}</td>
                        <td>
                            <span class="badge bg-opacity-25
                                @if($permit->status === 'Pending') bg-warning text-dark
                                @elseif($permit->status === 'Approved') bg-success text-dark
                                @elseif($permit->status === 'Rejected') bg-danger text-dark
                                @elseif($permit->status === 'Cancelled') bg-secondary text-dark
                                @endif">
                                {{ strtoupper($permit->status) }}
                            </span>
                        </td>
                        <td>{{ $permit->permit_code }}</td>
                        <td>{{ $permit->created_at->format('Y-m-d') }}</td>
                        <td>{{ $permit->needed_at->format('Y-m-d') }}</td>
                        <td>
                            @foreach($permit->documents as $doc)
                                <a href="{{ Storage::url($doc->filepath) }}" target="_blank">{{ $doc->filename }}</a><br>
                            @endforeach
                        </td>
                        <td>
                            {{-- Admin Actions --}}
                            <div class="d-flex flex-column gap-1">
                                @foreach(['Approved' => 'success', 'Rejected' => 'danger', 'Cancelled' => 'secondary'] as $status => $color)
                                    <form action="{{ route('permits.changeStatus', $permit->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="status" value="{{ $status }}" class="btn btn-sm btn-{{ $color }}">
                                            {{ $status }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
