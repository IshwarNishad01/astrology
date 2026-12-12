@extends('admin.layouts.app')

@section('title', 'Edit Contest')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Edit Contest</h4>
                <p class="text-muted mb-0">Update contest details</p>
            </div>

            <a href="{{ route('admin.contest.index') }}" class="btn btn-light">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.contest.update', $contest->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Contest Information</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contest Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $contest->title) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $contest->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Banner</label>
                            <input type="file" name="banner" class="form-control">

                            @if ($contest->banner)
                                <img src="{{ custom_asset('storage/' . $contest->banner) }}" class="img-thumbnail mt-2"
                                    width="120">
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Entry Fee (Including Taxes)</label>
                            <input type="number" step="0.01" min="0" id="entry_fee" name="entry_fee"
                                value="{{ old('entry_fee', $contest->entry_fee) }}" class="form-control"
                                oninput="calculateContestAmount()">
                            <small class="text-muted">
                                Enter the final amount payable by the customer.
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Base Amount</label>
                            <input type="number" step="0.01" min="0" id="base_amount" name="base_amount"
                                value="{{ old('base_amount', $contest->base_amount ?? 0) }}" class="form-control" readonly>
                        </div>

                        @if ($settings['allow_tax'] == 1)
                            <div class="col-md-6 mb-3">
                                <input type="hidden" name="is_tax" value="1">

                                <label class="form-label">Tax Amount</label>
                                <input type="number" step="0.01" min="0" id="tax_amount" name="tax_amount"
                                    value="{{ old('tax_amount', $contest->tax_amount ?? 0) }}" class="form-control"
                                    readonly>

                                <small class="text-muted">
                                    Tax rate: {{ $settings['tax_amount'] }}%
                                </small>
                            </div>
                        @endif

                        @if ($settings['allow_platform_charge'] == 1)
                            <div class="col-md-6 mb-3">
                                <input type="hidden" name="is_platform_charge" value="1">

                                <label class="form-label">Platform Charge</label>
                                <input type="number" step="0.01" min="0" id="platform_charge"
                                    name="platform_charge"
                                    value="{{ old('platform_charge', $contest->platform_charge ?? 0) }}"
                                    class="form-control" readonly>

                                <small class="text-muted">
                                    Platform charge: {{ $settings['platform_charge'] }}%
                                    + 18% GST on platform charge
                                </small>
                            </div>
                        @endif

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control">{{ old('description', $contest->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Contest Schedule</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Registration Start</label>
                            <input type="datetime-local" name="registration_start" class="form-control"
                                value="{{ old('registration_start', $contest->registration_start->format('Y-m-d\TH:i')) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Registration End</label>
                            <input type="datetime-local" name="registration_end" class="form-control"
                                value="{{ old('registration_end', $contest->registration_end->format('Y-m-d\TH:i')) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Quiz Start</label>
                            <input type="datetime-local" name="quiz_start_time" class="form-control"
                                value="{{ old('quiz_start_time', $contest->quiz_start_time->format('Y-m-d\TH:i')) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Quiz End</label>
                            <input type="datetime-local" name="quiz_end_time" class="form-control"
                                value="{{ old('quiz_end_time', $contest->quiz_end_time->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Prize Pool</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addPrize">Add Prize Range</button>
                </div>

                <div class="card-body">
                    <div id="prizeContainer">
                        @forelse($contest->prizes as $prize)
                            <div class="row prize-row align-items-center mb-3">
                                <div class="col-md-2">
                                    <label class="fw-semibold text-primary rank-label"></label>
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="rank_start[]" class="form-control"
                                        value="{{ $prize->rank }}" min="1">
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="rank_end[]" class="form-control"
                                        value="{{ $prize->end_rank !== $prize->rank ? $prize->end_rank : '' }}"
                                        min="1" placeholder="End Rank (optional)">
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="number" name="prize_amount[]" class="form-control"
                                            value="{{ $prize->prize_amount }}" min="1" step="0.01">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-danger w-100 removePrize">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="row prize-row align-items-center mb-3">
                                <div class="col-md-2">
                                    <label class="fw-semibold text-primary rank-label"></label>
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="rank_start[]" class="form-control" min="1"
                                        placeholder="Start Rank">
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="rank_end[]" class="form-control" min="1"
                                        placeholder="End Rank (optional)">
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-text">&#8377;</span>
                                        <input type="number" name="prize_amount[]" class="form-control" min="1"
                                            step="0.01" placeholder="Per Rank">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-danger w-100 removePrize d-none">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <small class="text-muted d-block mt-2">
                        Leave the end rank blank for a single-rank prize. Example: start 4, end 10, amount 100 means ranks 4
                        through 10 get ₹100 each.
                    </small>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Contest Settings</h5>
                </div>

                <div class="card-body row">
                    <div class="col-md-4 mb-3">
                        <label>Max Participants</label>
                        <input type="number" name="max_participants" class="form-control"
                            value="{{ old('max_participants', $contest->max_participants) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $contest->status) == 1 ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $contest->status) == 0 ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Quiz Status</label>
                        <select name="quiz_status" class="form-select">
                            <option value="0" {{ old('quiz_status', $contest->quiz_status) == 0 ? 'selected' : '' }}>
                                Pending</option>
                            <option value="1" {{ old('quiz_status', $contest->quiz_status) == 1 ? 'selected' : '' }}>
                                Live</option>
                            <option value="2" {{ old('quiz_status', $contest->quiz_status) == 2 ? 'selected' : '' }}>
                                Completed</option>
                            <option value="3" {{ old('quiz_status', $contest->quiz_status) == 3 ? 'selected' : '' }}>
                                Waiting</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('admin.contest.index') }}" class="btn btn-light">Cancel</a>
                <button class="btn btn-primary">Update Contest</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function calculateContestAmount() {
                const entryInput = document.getElementById('entry_fee');
                const baseInput = document.getElementById('base_amount');

                if (!entryInput || !baseInput) {
                    return;
                }

                const entryFee = Math.max(
                    0,
                    parseFloat(entryInput.value) || 0
                );

                const taxEnabled = @json((int) $settings['allow_tax'] === 1);
                const platformEnabled = @json((int) $settings['allow_platform_charge'] === 1);

                const taxRate = taxEnabled
                    ? (parseFloat(@json($settings['tax_amount'])) || 0) / 100
                    : 0;

                const platformRate = platformEnabled
                    ? (parseFloat(@json($settings['platform_charge'])) || 0) / 100
                    : 0;

                const platformGstRate = 0.18;
                const platformFeeBeforeGst = platformEnabled
                    ? roundMoney(entryFee * platformRate)
                    : 0;

                const platformGst = platformEnabled
                    ? roundMoney(platformFeeBeforeGst * platformGstRate)
                    : 0;

                const totalPlatformCharge = roundMoney(
                    platformFeeBeforeGst + platformGst
                );

                const remainingAmount = roundMoney(
                    Math.max(0, entryFee - totalPlatformCharge)
                );

                const baseAmount = taxEnabled
                    ? roundMoney(remainingAmount / (1 + taxRate))
                    : remainingAmount;

                const taxAmount = taxEnabled
                    ? roundMoney(remainingAmount - baseAmount)
                    : 0;

                baseInput.value = baseAmount.toFixed(2);

                const taxField = document.getElementById('tax_amount');
                if (taxField) {
                    taxField.value = taxAmount.toFixed(2);
                }

                const platformField = document.getElementById('platform_charge');
                if (platformField) {
                    platformField.value = totalPlatformCharge.toFixed(2);
                }
            }

            function roundMoney(value) {
                return Math.round((value + Number.EPSILON) * 100) / 100;
            }

            document.addEventListener('DOMContentLoaded', calculateContestAmount);


            function updateRanges() {
                $('.prize-row').each(function(index) {
                    $(this).find('.rank-label').text('Range #' + (index + 1));

                    if ($('.prize-row').length === 1) {
                        $(this).find('.removePrize').addClass('d-none');
                    } else {
                        $(this).find('.removePrize').removeClass('d-none');
                    }
                });
            }

            $('#addPrize').click(function() {
                $('#prizeContainer').append(`
                    <div class="row prize-row align-items-center mb-3">
                        <div class="col-md-2">
                            <label class="fw-semibold text-primary rank-label"></label>
                        </div>

                        <div class="col-md-3">
                            <input type="number" name="rank_start[]" class="form-control" placeholder="Start Rank" min="1">
                        </div>

                        <div class="col-md-3">
                            <input type="number" name="rank_end[]" class="form-control" placeholder="End Rank (optional)" min="1">
                        </div>

                        <div class="col-md-2">
                            <div class="input-group">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" name="prize_amount[]" class="form-control" placeholder="Per Rank" min="1" step="0.01">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger w-100 removePrize">
                                <i class="mdi mdi-delete"></i>
                            </button>
                        </div>
                    </div>
                `);

                updateRanges();
            });

            $(document).on('click', '.removePrize', function() {
                $(this).closest('.prize-row').remove();
                updateRanges();
            });

            updateRanges();
        </script>
    @endpush
@endsection
