@extends('admin.layouts.app')

@section('title', 'Reviews & Testimonials')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="mb-0">Reviews & Testimonials</h4>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
            <i class="mdi mdi-plus me-1"></i> Add Custom Testimonial
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table id="reviewsTable" class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                        <th>Show on Website</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>
                                <strong>{{ $review->name }}</strong>
                                @if (!$review->consultation_request_id)
                                    <span class="badge bg-info-subtle text-info ms-1">Custom</span>
                                @endif
                            </td>
                            <td>{{ $review->consultation?->service ?? ($review->service_name ?: 'Consultation') }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $review->rating }} ★</span></td>
                            <td style="max-width:360px;">{{ $review->comment }}</td>
                            <td>{{ $review->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input js-review-toggle"
                                           type="checkbox"
                                           role="switch"
                                           data-url="{{ route('admin.reviews.toggle', $review->id) }}"
                                           @checked($review->is_approved)>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this review permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-delete me-1"></i>Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Custom Testimonial Modal -->
<div class="modal fade" id="addTestimonialModal" tabindex="-1" aria-labelledby="addTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.reviews.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addTestimonialModalLabel">Add Custom Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="review_name" class="form-label">Client Name <span class="text-danger">*</span></label>
                    <input type="text" id="review_name" name="name" class="form-control"
                           value="{{ old('name') }}" maxlength="150" placeholder="e.g. Rajesh Sharma, Mumbai" required>
                </div>

                <div class="mb-3">
                    <label for="review_service" class="form-label">Service (Optional)</label>
                    <input type="text" id="review_service" name="service_name" class="form-control"
                           list="testimonialServiceOptions" value="{{ old('service_name') }}" maxlength="150"
                           placeholder="e.g. Astro-Vastu Consultation">
                    <datalist id="testimonialServiceOptions">
                        <option value="Astro-Vastu Consultation">
                        <option value="Remote Vastu Consultation">
                        <option value="On-Site Vastu Assessment">
                        <option value="Vedic Astrology Consultation">
                        <option value="Interior Design Concept">
                    </datalist>
                </div>

                <div class="mb-3">
                    <label for="review_rating" class="form-label">Rating <span class="text-danger">*</span></label>
                    <select id="review_rating" name="rating" class="form-select" required>
                        @for ($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" @selected((int) old('rating', 5) === $r)>{{ $r }} ★</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-3">
                    <label for="review_comment" class="form-label">Client Feedback <span class="text-danger">*</span></label>
                    <textarea id="review_comment" name="comment" class="form-control" rows="4"
                              maxlength="1000" placeholder="Enter genuine client review..." required>{{ old('comment') }}</textarea>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="review_approved" name="is_approved" value="1"
                           @checked(old('is_approved', true))>
                    <label class="form-check-label" for="review_approved">
                        Show on website immediately
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Testimonial</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('#reviewsTable').DataTable({
            order: [[0, 'desc']]
        });
    }

    @if ($errors->any())
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addTestimonialModal')).show();
        }
    @endif

    document.querySelectorAll('.js-review-toggle').forEach(function (sw) {
        sw.addEventListener('change', function () {
            var url = sw.getAttribute('data-url');
            sw.disabled = true;
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.ok) {
                    sw.checked = !!data.is_approved;
                } else {
                    sw.checked = !sw.checked;
                }
            })
            .catch(function () {
                sw.checked = !sw.checked;
            })
            .finally(function () {
                sw.disabled = false;
            });
        });
    });
});
</script>
@endsection
