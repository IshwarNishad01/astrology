@extends('admin.layouts.app')

@section('title', 'Wallet Settings')

@section('content')

<div class="container-fluid">

    <div class="py-3">
        <h4 class="fs-18 fw-semibold">Wallet Settings</h4>
    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">Wallet Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.wallet.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Enable Wallet</label>

                        <select name="wallet_enable" class="form-select">
                            <option value="1" {{ ($settings['wallet_enable'] ?? '') == 1 ? 'selected' : '' }}>Enable</option>
                            <option value="0" {{ ($settings['wallet_enable'] ?? '') == 0 ? 'selected' : '' }}>Disable</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Minimum Withdraw (₹)</label>

                        <input type="number"
                               step="0.01"
                               name="minimum_withdraw"
                               class="form-control"
                               value="{{ $settings['minimum_withdraw'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Maximum Withdraw (₹)</label>

                        <input type="number"
                               step="0.01"
                               name="maximum_withdraw"
                               class="form-control"
                               value="{{ $settings['maximum_withdraw'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Withdrawal Charge (%)</label>

                        <input type="number"
                               step="0.01"
                               name="withdrawal_charge"
                               class="form-control"
                               value="{{ $settings['withdrawal_charge'] ?? '' }}">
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