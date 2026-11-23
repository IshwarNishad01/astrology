@extends('admin.layouts.app')

@section('title', 'Add New Service')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Add New Service</h4>
            <p class="text-muted mb-0">Create a consultation package or additional service for clients</p>
        </div>

        <a href="{{ route('admin.services.index') }}" class="btn btn-light">
            <i class="mdi mdi-arrow-left me-1"></i> Back to Services
        </a>
    </div>

    {{-- Error validation alert --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="alert-heading fs-14 mb-1"><i class="mdi mdi-alert-circle me-1"></i> Please correct the errors below:</h5>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            {{-- Left Column: Main Content & Deliverables --}}
            <div class="col-lg-8">
                {{-- Basic Details Card --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0">1. Service Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label fw-semibold">Service Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="service-title-input" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. Vastu Review or Astrology Consultation" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-semibold">URL Slug (Automatic)</label>
                                <input type="text" name="slug" id="service-slug-input" class="form-control bg-light @error('slug') is-invalid @enderror"
                                    value="{{ old('slug') }}" placeholder="Auto-generated from title" readonly>
                                <small class="text-muted fs-11">URL: <code>/service/details/<span id="slug-preview">{{ old('slug', '...') }}</span></code></small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tagline / Subtitle</label>
                            <input type="text" name="tagline" class="form-control"
                                value="{{ old('tagline') }}" placeholder="e.g. Ideal for quick guidance / Balanced approach for your space">
                            <small class="text-muted fs-12">Shown right below the title on the pricing card.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Short Summary (Card Description)</label>
                            <textarea name="short_desc" rows="2" class="form-control"
                                placeholder="Brief 1-2 sentence summary for preview cards...">{{ old('short_desc') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Overview (Service Details Page)</label>
                            <textarea name="overview" rows="6" class="form-control"
                                placeholder="Detailed description of what this consultation offers, Vedic principles, methodology, etc...">{{ old('overview') }}</textarea>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Who Is This For? (Ideal Clients)</label>
                            <textarea name="ideal_for" rows="2" class="form-control"
                                placeholder="e.g. Home buyers evaluating a new flat, existing homeowners facing minor unrest, tenants before signing a lease...">{{ old('ideal_for') }}</textarea>
                            <small class="text-muted fs-12">Appears in the highlighted callout box on the Service Details page.</small>
                        </div>
                    </div>
                </div>

                {{-- Deliverables Checklist Card (Dynamic Repeater) --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">2. Deliverables / What's Included (Checklist)</h5>
                            <small class="text-muted">These appear as green checkmarks on the card &amp; details page</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-deliverable-btn">
                            <i class="mdi mdi-plus me-1"></i> Add Point
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="deliverables-container">
                            @if(old('deliverables'))
                                @foreach(old('deliverables') as $idx => $item)
                                    <div class="input-group mb-2 deliverable-row">
                                        <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                                        <input type="text" name="deliverables[]" class="form-control" value="{{ $item }}" placeholder="e.g. Detailed review of your floor plan">
                                        <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                                    </div>
                                @endforeach
                            @else
                                {{-- Default 4 empty rows for quick filling --}}
                                <div class="input-group mb-2 deliverable-row">
                                    <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                                    <input type="text" name="deliverables[]" class="form-control" placeholder="e.g. Detailed review of your floor plan">
                                    <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                                </div>
                                <div class="input-group mb-2 deliverable-row">
                                    <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                                    <input type="text" name="deliverables[]" class="form-control" placeholder="e.g. Vastu analysis (residential / commercial)">
                                    <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                                </div>
                                <div class="input-group mb-2 deliverable-row">
                                    <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                                    <input type="text" name="deliverables[]" class="form-control" placeholder="e.g. Identification of Vastu imbalances">
                                    <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                                </div>
                                <div class="input-group mb-2 deliverable-row">
                                    <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                                    <input type="text" name="deliverables[]" class="form-control" placeholder="e.g. Practical and easy-to-implement remedies">
                                    <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                                </div>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="mdi mdi-information-outline me-1"></i> Empty rows will be ignored automatically.
                        </small>
                    </div>
                </div>
            </div>

            {{-- Right Column: Type, Pricing, Timing, Image & Status --}}
            <div class="col-lg-4">
                {{-- Service Type Card --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0">Service Type &amp; Badge</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Service Type <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                                <option value="package" {{ old('service_type', 'package') == 'package' ? 'selected' : '' }}>
                                    Main Package (Top 3 Cards)
                                </option>
                                <option value="additional" {{ old('service_type') == 'additional' ? 'selected' : '' }}>
                                    Additional Service (Bottom Cards)
                                </option>
                            </select>
                            <small class="text-muted fs-12">Controls which section this card will display in.</small>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Badge / Ribbon Text</label>
                            <input type="text" name="badge" class="form-control"
                                value="{{ old('badge') }}" placeholder="e.g. Package 01 / Most Popular / Signature">
                            <small class="text-muted fs-12">Small highlighted pill tag.</small>
                        </div>
                    </div>
                </div>

                {{-- Pricing & Timing Card --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0">Pricing &amp; Timing</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Consultation Fee / Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold text-dark">₹</span>
                                <input type="number" name="price" step="any" min="0" class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price') }}" placeholder="e.g. 5000" required>
                            </div>
                            <small class="text-muted fs-11">Single fixed consultation fee in INR (no range).</small>
                            @error('price')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Price Scope Note</label>
                            <input type="text" name="price_note" class="form-control"
                                value="{{ old('price_note') }}" placeholder="e.g. (Depends on property size & scope)">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Consultation Duration (in Minutes) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror"
                                    value="{{ old('duration_minutes', 60) }}" min="5" step="5" placeholder="e.g. 45, 60, 90" required>
                                <span class="input-group-text bg-light text-muted">Minutes</span>
                            </div>
                            <small class="text-muted fs-11">Apne hisaab se jitne chahe minutes type karein (e.g. 30, 45, 60, 90, 120).</small>
                            @error('duration_minutes')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Display Duration Text</label>
                            <input type="text" name="duration_text" class="form-control"
                                value="{{ old('duration_text') }}" placeholder="e.g. 60–90 Minutes Online Consultation">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Consultation Mode</label>
                            <input type="text" name="mode" class="form-control"
                                value="{{ old('mode', 'Live Video Consultation (Google Meet / Zoom)') }}" placeholder="e.g. Live Video Call / On-Site Visit">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Revisions Included</label>
                            <input type="text" name="revisions" class="form-control"
                                value="{{ old('revisions', '1 Follow-up Review Session') }}" placeholder="e.g. 1 Follow-up Review Session">
                        </div>
                    </div>
                </div>

                {{-- Image & Status Card --}}
                <div class="card mb-3">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0">Image &amp; Publishing</h5>
                    </div>
                    <div class="card-body">
                        {{-- Image Upload --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Service Image</label>
                            <input type="file" name="image" id="service-image-input" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted fs-11">Recommended: 800x600 JPG/PNG/WEBP (Max: 3MB)</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            {{-- Live Image Preview --}}
                            <div class="mt-2 text-center d-none" id="image-preview-wrapper">
                                <img src="" id="image-preview" class="img-fluid rounded border" style="max-height: 180px; width: 100%; object-fit: cover;">
                            </div>
                        </div>

                        {{-- Sort Order --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Display Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0" step="1">
                            <small class="text-muted fs-11">Lower numbers appear first (e.g. 1, 2, 3).</small>
                        </div>

                        {{-- Status Switch --}}
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="statusSwitch" {{ old('status', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="statusSwitch">Publish as Active</label>
                            <small class="text-muted d-block fs-11">Turn off to save as draft / hidden from website.</small>
                        </div>

                        <hr class="my-3">

                        {{-- Submit Buttons --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="mdi mdi-content-save me-1"></i> Save &amp; Publish Service
                            </button>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-light">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Dynamic Deliverables & Image Preview Scripts --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-Generate Slug from Title
        const titleInput = document.getElementById('service-title-input');
        const slugInput = document.getElementById('service-slug-input');
        const slugPreview = document.getElementById('slug-preview');

        if (titleInput && slugInput) {
            titleInput.addEventListener('input', function () {
                const slug = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugInput.value = slug;
                if (slugPreview) slugPreview.textContent = slug || '...';
            });
        }

        // Deliverables Repeater
        const container = document.getElementById('deliverables-container');
        const addBtn = document.getElementById('add-deliverable-btn');

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'input-group mb-2 deliverable-row';
                row.innerHTML = `
                    <span class="input-group-text bg-light text-success"><i class="mdi mdi-check-circle"></i></span>
                    <input type="text" name="deliverables[]" class="form-control" placeholder="e.g. Additional consultation deliverable...">
                    <button type="button" class="btn btn-outline-danger remove-deliverable-btn" title="Remove"><i class="mdi mdi-close"></i></button>
                `;
                container.appendChild(row);
                row.querySelector('input').focus();
            });

            container.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('.remove-deliverable-btn');
                if (removeBtn) {
                    const row = removeBtn.closest('.deliverable-row');
                    if (container.querySelectorAll('.deliverable-row').length > 1) {
                        row.remove();
                    } else {
                        row.querySelector('input').value = '';
                    }
                }
            });
        }

        // Image Preview
        const imgInput = document.getElementById('service-image-input');
        const previewWrap = document.getElementById('image-preview-wrapper');
        const previewImg = document.getElementById('image-preview');

        if (imgInput && previewWrap && previewImg) {
            imgInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewWrap.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewWrap.classList.add('d-none');
                }
            });
        }
    });
</script>
@endpush
@endsection

