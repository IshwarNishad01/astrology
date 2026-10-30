@extends('admin.layouts.app')

@section('title', 'Referral Settings')

@section('content')

<div class="container-fluid">

    <div class="py-3">
        <h4 class="fs-18 fw-semibold">Referral Settings</h4>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Referral Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.referral.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Enable Referral</label>

                        <select name="enable_referral" class="form-select">
                            <option value="1" {{ ($settings['enable_referral'] ?? '') == 1 ? 'selected' : '' }}>Enable</option>
                            <option value="0" {{ ($settings['enable_referral'] ?? '') == 0 ? 'selected' : '' }}>Disable</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Signup Bonus (₹)</label>

                        <input type="number"
                               step="0.01"
                               name="signup_bonus"
                               class="form-control"
                               value="{{ $settings['signup_bonus'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Referral Bonus (₹)</label>

                        <input type="number"
                               step="0.01"
                               name="referral_bonus"
                               class="form-control"
                               value="{{ $settings['referral_bonus'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Per Invite Reward (₹)</label>

                        <input type="number"
                               step="0.01"
                               name="per_invite_reward"
                               class="form-control"
                               value="{{ $settings['per_invite_reward'] ?? '' }}">
                    </div>

                </div>

                <div class="text-end">
                    <button class="btn btn-primary">
                        <i class="mdi mdi-content-save"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection