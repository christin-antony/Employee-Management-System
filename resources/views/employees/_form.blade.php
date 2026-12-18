@php
    $selectedDepartment = old('department_id', $employee->department_id ?? '');
    $selectedGender = old('gender', $employee->gender ?? '');
    $dobValue = old('date_of_birth', isset($employee) && $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $employee->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            maxlength="150"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $employee->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            maxlength="150"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
        <input
            type="text"
            id="phone_number"
            name="phone_number"
            value="{{ old('phone_number', $employee->phone_number ?? '') }}"
            class="form-control @error('phone_number') is-invalid @enderror"
            maxlength="30"
            placeholder="+91 9876543210"
            required
        >
        @error('phone_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
        <select
            id="department_id"
            name="department_id"
            class="form-select @error('department_id') is-invalid @enderror"
            required
        >
            <option value="">-- Select Department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" {{ (string) $selectedDepartment === (string) $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
        <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            value="{{ $dobValue }}"
            max="{{ now()->subDay()->format('Y-m-d') }}"
            class="form-control @error('date_of_birth') is-invalid @enderror"
            required
        >
        @error('date_of_birth')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
        <select
            id="gender"
            name="gender"
            class="form-select @error('gender') is-invalid @enderror"
            required
        >
            <option value="">-- Select Gender --</option>
            @foreach ($genders as $gender)
                <option value="{{ $gender }}" {{ $selectedGender === $gender ? 'selected' : '' }}>
                    {{ $gender }}
                </option>
            @endforeach
        </select>
        @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
        <textarea
            id="address"
            name="address"
            rows="3"
            class="form-control @error('address') is-invalid @enderror"
            maxlength="1000"
            required
        >{{ old('address', $employee->address ?? '') }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="profile_photo" class="form-label">Profile Photo</label>
        <input
            type="file"
            id="profile_photo"
            name="profile_photo"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('profile_photo') is-invalid @enderror"
        >
        <div class="form-text">Accepted formats: JPG, JPEG, PNG, WebP (max 2 MB).</div>
        @error('profile_photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (isset($employee) && $employee->profile_photo_url)
            <div class="mt-3 d-flex align-items-center gap-3">
                <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="avatar-thumb" style="width: 64px; height: 64px;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                    <label class="form-check-label small text-danger" for="remove_photo">
                        Remove current profile photo
                    </label>
                </div>
            </div>
        @endif
    </div>
</div>
