<div class="mb-3">
    <label for="name" class="form-label">Department Name <span class="text-danger">*</span></label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $department->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        maxlength="120"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Description</label>
    <textarea
        id="description"
        name="description"
        rows="3"
        class="form-control @error('description') is-invalid @enderror"
        maxlength="1000"
    >{{ old('description', $department->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
