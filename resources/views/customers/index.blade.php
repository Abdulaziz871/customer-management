@extends('layouts.app')

@section('title', 'Customer List')

@section('content')
<!-- Page Header -->
<div class="top-bar">
    <div>
        <h1 class="page-title">Customer Management</h1>
        <p class="page-subtitle">Manage and view all your customers</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add New Customer
    </a>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('customers.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="gender" class="form-label"><i class="fas fa-venus-mars me-2"></i>Filter by Gender</label>
                <select name="gender" id="gender" class="form-select">
                    <option value="">All Genders</option>
                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="after_2000" class="form-label"><i class="fas fa-calendar me-2"></i>Filter by Birthday</label>
                <select name="after_2000" id="after_2000" class="form-select">
                    <option value="">All Birthdays</option>
                    <option value="1" {{ request('after_2000') == '1' ? 'selected' : '' }}>Born After 2000</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-2"></i>Apply Filters
                </button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-redo me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: var(--primary-color);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="opacity: 0.9; font-size: 0.925rem;">Total Customers</div>
                    <div class="stat-value">{{ $customers->total() }}</div>
                </div>
                <div style="font-size: 3rem; opacity: 0.3;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: var(--secondary-color);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="opacity: 0.9; font-size: 0.925rem;">Current Page</div>
                    <div class="stat-value">{{ $customers->currentPage() }}</div>
                </div>
                <div style="font-size: 3rem; opacity: 0.3;">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: #06b6d4;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="opacity: 0.9; font-size: 0.925rem;">Per Page</div>
                    <div class="stat-value">{{ $customers->perPage() }}</div>
                </div>
                <div style="font-size: 3rem; opacity: 0.3;">
                    <i class="fas fa-list"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Table -->
@if($customers->count() > 0)
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Phone Number</th>
                    <th>Gender</th>
                    <th>Birthday</th>
                    <th class="text-center" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td><strong>#{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</strong></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="me-3" style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: var(--text-dark);">{{ $customer->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <i class="fas fa-envelope text-muted me-2" style="font-size: 0.875rem;"></i>
                        {{ $customer->email }}
                    </td>
                    <td>{{ Str::limit($customer->address, 40) }}</td>
                    <td>
                        <i class="fas fa-phone text-muted me-2" style="font-size: 0.875rem;"></i>
                        {{ $customer->phoneNumber }}
                    </td>
                    <td>
                        <span class="badge" style="background: {{ $customer->gender == 'Male' ? '#06b6d4' : '#ec4899' }}; color: #fff;">
                            <i class="fas fa-{{ $customer->gender == 'Male' ? 'mars' : 'venus' }} me-1"></i>
                            {{ $customer->gender }}
                        </span>
                    </td>
                    <td>
                        <i class="fas fa-birthday-cake text-muted me-2" style="font-size: 0.875rem;"></i>
                        {{ $customer->birthday->format('M d, Y') }}
                        <small class="text-muted d-block">({{ $customer->birthday->age }} years)</small>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('customers.show', $customer) }}" 
                               class="btn btn-info btn-action" 
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('customers.edit', $customer) }}" 
                               class="btn btn-warning btn-action" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('customers.destroy', $customer) }}" 
                                  method="POST" 
                                  class="d-inline m-0"
                                  onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger btn-action" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $customers->links('vendor.pagination.bootstrap-5') }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <div style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;">
                <i class="fas fa-users-slash"></i>
            </div>
            <h4 style="color: #64748b;">No customers found</h4>
            <p class="text-muted mb-4">Get started by adding your first customer</p>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add Customer
            </a>
        </div>
    </div>
@endif
@endsection
