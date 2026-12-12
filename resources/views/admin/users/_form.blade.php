@php
    $user = $user ?? null;
    $isEdit = isset($user);
    $submitLabel = $isEdit ? 'Update User' : 'Save User';
    $avatarSrc = $isEdit && $user->avatar
        ? custom_asset('storage/' . $user->avatar)
        : custom_asset('admin/assets/images/users/avatar-1.jpg');
@endphp

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ $isEdit ? 'Edit User' : 'Create User' }}</h5>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-lg-4 text-center mb-4">
                <img src="{{ $avatarSrc }}" class="rounded-circle border mb-3" width="140" height="140"
                    style="object-fit: cover;">

                <input type="file" name="avatar" class="form-control">
            </div>

            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $user->name ?? '') }}" placeholder="Enter full name">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $user->email ?? '') }}" placeholder="Enter email">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password {{ $isEdit ? '(optional)' : '*' }}</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="{{ $isEdit ? 'Leave blank to keep existing password' : 'Enter password' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password {{ $isEdit ? '(optional)' : '*' }}</label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="{{ $isEdit ? 'Confirm new password' : 'Confirm password' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $user->phone ?? '') }}" placeholder="Enter mobile number">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select Gender</option>
                            <option value="Male" @selected(old('gender', $user->gender ?? '') == 'Male')>Male</option>
                            <option value="Female" @selected(old('gender', $user->gender ?? '') == 'Female')>Female</option>
                            <option value="Other" @selected(old('gender', $user->gender ?? '') == 'Other')>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control"
                            value="{{ old('dob', isset($user->dob) && $user->dob ? $user->dob->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                            value="{{ old('pincode', $user->pincode ?? '') }}" placeholder="Enter pincode">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $user->city ?? '') }}" placeholder="Enter city">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control"
                            value="{{ old('state', $user->state ?? '') }}" placeholder="Enter state">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter address">{{ old('address', $user->address ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Verified</label>
                        <select name="is_verified" class="form-select">
                            <option value="1" @selected(old('is_verified', isset($user) ? (int) $user->is_verified : 0) == 1)>Verified</option>
                            <option value="0" @selected(old('is_verified', isset($user) ? (int) $user->is_verified : 0) == 0)>Pending</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" @selected(old('status', isset($user) ? (int) $user->status : 1) == 1)>Active</option>
                            <option value="0" @selected(old('status', isset($user) ? (int) $user->status : 1) == 0)>Blocked</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-end mt-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
