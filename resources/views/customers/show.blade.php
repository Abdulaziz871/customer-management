@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<!-- Page Header -->
<div class="top-bar">
    <div>
        <h1 class="page-title">Customer Details</h1>
        <p class="page-subtitle">View complete customer information</p>
    </div>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body" style="padding: 2rem;">
                <!-- Customer Avatar -->
                <div class="text-center mb-4">
                    <div style="width: 100px; height: 100px; background: var(--primary-color); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 2.5rem; box-shadow: 0 10px 25px rgba(247, 155, 114, 0.3);">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <h3 class="mt-3 mb-0" style="color: var(--text-dark);">{{ $customer->name }}</h3>
                    <p class="text-muted">{{ $customer->email }}</p>
                </div>

                <hr style="margin: 2rem 0;">
                <!-- Information Grid -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div style="padding: 1.25rem; background: var(--light-bg); border-radius: 12px; border-left: 4px solid var(--secondary-color);">
                            <div style="color: #64748b; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                                <i class="fas fa-envelope me-2"></i>Email Address
                            </div>
                            <div style="color: var(--text-dark); font-weight: 600; font-size: 1.125rem; word-break: break-all;">
                                <a href="mailto:{{ $customer->email }}" style="color: var(--primary-color); text-decoration: none;">{{ $customer->email }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="padding: 1.25rem; background: var(--light-bg); border-radius: 12px; border-left: 4px solid var(--primary-color);">
                            <div style="color: #64748b; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                                <i class="fas fa-phone me-2"></i>Phone Number
                            </div>
                            <div style="color: var(--text-dark); font-weight: 600; font-size: 1.125rem;">
                                {{ $customer->phoneNumber }}
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="padding: 1.25rem; background: var(--light-bg); border-radius: 12px; border-left: 4px solid #ef4444;">
                            <div style="color: #64748b; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                                <i class="fas fa-map-marker-alt me-2"></i>Address
                            </div>
                            <div style="color: var(--text-dark); font-weight: 600; font-size: 1.125rem;">
                                {{ $customer->address }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="padding: 1.25rem; background: var(--light-bg); border-radius: 12px; border-left: 4px solid #10b981;">
                            <div style="color: #64748b; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                                <i class="fas fa-venus-mars me-2"></i>Gender
                            </div>
                            <div style="color: var(--text-dark); font-weight: 600; font-size: 1.125rem;">
                                <span class="badge" style="background: {{ $customer->gender == 'Male' ? '#06b6d4' : '#ec4899' }}; color: #fff; font-size: 1rem;">
                                    <i class="fas fa-{{ $customer->gender == 'Male' ? 'mars' : 'venus' }} me-1"></i>
                                    {{ $customer->gender }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="padding: 1.25rem; background: var(--light-bg); border-radius: 12px; border-left: 4px solid #f59e0b;">
                            <div style="color: #64748b; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                                <i class="fas fa-birthday-cake me-2"></i>Birthday
                            </div>
                            <div style="color: var(--text-dark); font-weight: 600; font-size: 1.125rem;">
                                {{ $customer->birthday->format('F d, Y') }}
                                <small class="text-muted d-block">({{ $customer->birthday->age }} years old)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <div style="padding: 1rem; background: var(--light-bg); border: 2px solid var(--primary-color); border-radius: 10px; text-align: center;">
                            <div style="color: var(--text-dark); font-size: 0.875rem; font-weight: 500;">Created Date</div>
                            <div style="color: var(--primary-color); font-weight: 600; margin-top: 0.25rem;">
                                {{ $customer->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="padding: 1rem; background: var(--light-bg); border: 2px solid var(--secondary-color); border-radius: 10px; text-align: center;">
                            <div style="color: var(--text-dark); font-size: 0.875rem; font-weight: 500;">Last Updated</div>
                            <div style="color: var(--secondary-color); font-weight: 600; margin-top: 0.25rem;">
                                {{ $customer->updated_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" 
                          method="POST" 
                          class="d-inline m-0"
                          onsubmit="return confirm('Are you sure you want to delete this customer?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Delete
                        </button>
                    </form>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
