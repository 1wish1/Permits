@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Welcome, {{ Auth::user()->name }}!</h2>
    <p class="text-center text-muted mb-5">You are logged in and can manage your account and permits below.</p>

    <div class="row g-4 justify-content-center">

        <!-- Profile Card -->
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle display-4 text-primary"></i>
                    </div>
                    <h5 class="card-title">Profile</h5>
                    <p class="card-text text-muted">View and update your account details.</p>
                    <a href="{{ route('user.profile') }}" class="btn btn-primary mt-auto">Go</a>
                </div>
            </div>
        </div>

        <!-- Resident Permits -->
        @if(Auth::user()->role === 'resident')
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-file-earmark-text display-4 text-success"></i>
                    </div>
                    <h5 class="card-title">My Permits</h5>
                    <p class="card-text text-muted">View all your submitted permit requests.</p>
                    <a href="{{ route('permits.index') }}" class="btn btn-success mt-auto">Go</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-plus-circle display-4 text-success"></i>
                    </div>
                    <h5 class="card-title">Apply Permit</h5>
                    <p class="card-text text-muted">Submit a new permit request easily.</p>
                    <a href="{{ route('permits.create') }}" class="btn btn-outline-success mt-auto">Go</a>
                </div>
            </div>
        </div>
        @endif

        <!-- Admin Cards -->
        @if(Auth::user()->role === 'admin')
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-clipboard2-check display-4 text-success"></i>
                    </div>
                    <h5 class="card-title">All Permits</h5>
                    <p class="card-text text-muted">Manage and review all permit requests.</p>
                    <a href="{{ route('permit.permit') }}" class="btn btn-success mt-auto">Go</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-card-list display-4 text-success"></i>
                    </div>
                    <h5 class="card-title">Permit Types</h5>
                    <p class="card-text text-muted">Manage all types of permits available in the system.</p>
                    <a href="{{ route('permit-types.index') }}" class="btn btn-outline-success mt-auto">Go</a>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
