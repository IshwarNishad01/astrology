@extends('admin.layouts.app')

@section('title', 'Reviews & Testimonials')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="mb-0">Reviews & Testimonials</h4>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td><strong>{{ $review->name }}</strong></td>
                            <td>{{ $review->consultation?->service ?? 'Consultation' }}</td>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('#reviewsTable').DataTable({
            order: [[0, 'desc']]
        });
    }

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
