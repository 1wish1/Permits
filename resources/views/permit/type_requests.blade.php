@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Permit Requests</h3>

    @if($permits->isEmpty())
        <p>No requests yet.</p>
    @else
        <!-- Responsive table wrapper -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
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
                        @if(Auth::user()->role === 'admin')
                        <th>Actions</th>
                        @endif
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
                        <td>{{ \Carbon\Carbon::parse($permit->needed_at)->format('Y-m-d') }}</td>
                        <td>
                            @if($permit->documents->count())
                                <ul class="mb-0 ps-3">
                                    @foreach($permit->documents as $doc)
                                        <li>
                                            <a href="{{ Storage::url($doc->filepath) }}" target="_blank">
                                                {{ $doc->filename }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                N/A
                            @endif
                        </td>
                        @if(Auth::user()->role === 'admin')
                        <td>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <form action="{{ route('permits.changeStatus', $permit->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="Approved" class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form action="{{ route('permits.changeStatus', $permit->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="Rejected" class="btn btn-sm btn-danger">Reject</button>
                                </form>
                                <form action="{{ route('permits.changeStatus', $permit->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="Cancelled" class="btn btn-sm btn-secondary">Cancel</button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
