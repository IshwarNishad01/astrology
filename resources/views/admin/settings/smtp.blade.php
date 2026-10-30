@extends('admin.layouts.app')

@section('title', 'SMTP Settings')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">SMTP Settings</h4>
            <p class="text-muted mb-0">
                Configure outgoing email settings
            </p>
        </div>
    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="card-title mb-0">
                SMTP Configuration
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.smtp.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mailer</label>

                        <input type="text"
                            name="mail_mailer"
                            class="form-control"
                            value="{{ $settings['mail_mailer'] ?? 'smtp' }}"
                            placeholder="smtp">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Host</label>

                        <input type="text"
                            name="mail_host"
                            class="form-control"
                            value="{{ $settings['mail_host'] ?? '' }}"
                            placeholder="smtp.gmail.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Port</label>

                        <input type="number"
                            name="mail_port"
                            class="form-control"
                            value="{{ $settings['mail_port'] ?? '587' }}"
                            placeholder="587">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Encryption</label>

                        <select class="form-select" name="mail_encryption">

                            <option value="tls"
                                {{ ($settings['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>
                                TLS
                            </option>

                            <option value="ssl"
                                {{ ($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>
                                SSL
                            </option>

                            <option value=""
                                {{ empty($settings['mail_encryption']) ? 'selected' : '' }}>
                                None
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>

                        <input type="email"
                            name="mail_username"
                            class="form-control"
                            value="{{ $settings['mail_username'] ?? '' }}"
                            placeholder="example@gmail.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>

                        <input type="password"
                            name="mail_password"
                            class="form-control"
                            value="{{ $settings['mail_password'] ?? '' }}"
                            placeholder="********">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">From Email</label>

                        <input type="email"
                            name="mail_from_address"
                            class="form-control"
                            value="{{ $settings['mail_from_address'] ?? '' }}"
                            placeholder="noreply@brainthinks.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">From Name</label>

                        <input type="text"
                            name="mail_from_name"
                            class="form-control"
                            value="{{ $settings['mail_from_name'] ?? '' }}"
                            placeholder="Brainthinks">
                    </div>

                </div>

                <div class="text-end">

                    <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-content-save"></i>
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection