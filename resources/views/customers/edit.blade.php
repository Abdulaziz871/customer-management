@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<!-- Page Header -->
<div class="top-bar">
    <div>
        <h1 class="page-title">Edit Customer</h1>
        <p class="page-subtitle">Update customer information</p>
    </div>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body" style="padding: 2rem;">
                <form action="{{ route('customers.update', $customer) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $customer->name) }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $customer->email) }}" 
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Address <span class="text-danger">*</span>
                        </label>
                        <textarea 
                               class="form-control @error('address') is-invalid @enderror" 
                               id="address" 
                               name="address" 
                               rows="3"
                               required>{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phoneNumber" class="form-label">
                            <i class="fas fa-phone"></i> Phone Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('phoneNumber') is-invalid @enderror" 
                               id="phoneNumber" 
                               name="phoneNumber" 
                               value="{{ old('phoneNumber', $customer->phoneNumber) }}"
                               required>
                        @error('phoneNumber')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">
                                <i class="fas fa-venus-mars"></i> Gender <span class="text-danger">*</span>
                            </label>
                            <select 
                                   class="form-select @error('gender') is-invalid @enderror" 
                                   id="gender" 
                                   name="gender"
                                   required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $customer->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $customer->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="birthday" class="form-label">
                                <i class="fas fa-birthday-cake"></i> Birthday <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('birthday') is-invalid @enderror" 
                                   id="birthday" 
                                   name="birthday" 
                                   value="{{ old('birthday', $customer->birthday->format('Y-m-d')) }}"
                                   required>
                            @error('birthday')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Customer
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
