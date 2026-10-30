@extends('admin.layouts.app')

@section('title', 'Add Contest')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Add Contest</h4>
                <p class="text-muted mb-0">Create a new contest</p>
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

        <form action="{{ route('admin.contest.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Contest Information</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contest Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title') }}" placeholder="Enter contest title" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Banner</label>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Entry Fee (Including Taxes)</label>
                            <input type="number" step="0.01" min="0" id="entry_fee" name="entry_fee"
                                value="{{ old('entry_fee', 0) }}" class="form-control"
                                oninput="calculateContestAmount()">
                            <small class="text-muted">Enter the final amount payable by the customer.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Base Amount</label>
                            <input type="number" step="0.01" min="0" id="base_amount" name="base_amount"
                                value="{{ old('base_amount', 0) }}" class="form-control" readonly>
                        </div>

                        @if ((int) $settings['allow_tax'] === 1)
                            <div class="col-md-6 mb-3">
                                <input type="hidden" name="is_tax" value="1">
                                <label class="form-label">Tax Amount</label>
                                <input type="number" step="0.01" min="0" id="tax_amount" name="tax_amount"
                                    value="{{ old('tax_amount', 0) }}" class="form-control" readonly>
                                <small class="text-muted">
                                    Tax rate: {{ $settings['tax_amount'] }}%
                                </small>
                            </div>
                        @endif

                        @if ((int) $settings['allow_platform_charge'] === 1)
                            <div class="col-md-6 mb-3">
                                <input type="hidden" name="is_platform_charge" value="1">
                                <label class="form-label">Platform Charge (including GST)</label>
                                <input type="number" step="0.01" min="0" id="platform_charge"
                                    name="platform_charge" value="{{ old('platform_charge', 0) }}"
                                    class="form-control" readonly>
                                <small class="text-muted">
                                    Platform charge: {{ $settings['platform_charge'] }}% + 18% GST on platform charge
                                </small>
                            </div>
                        @endif

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control"
                                placeholder="Contest description">{{ old('description') }}</textarea>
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
                            <label class="form-label">Registration Start</label>
                            <input type="datetime-local" name="registration_start"
                                value="{{ old('registration_start') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration End</label>
                            <input type="datetime-local" name="registration_end"
                                value="{{ old('registration_end') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quiz Start Time</label>
                            <input type="datetime-local" name="quiz_start_time"
                                value="{{ old('quiz_start_time') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quiz End Time</label>
                            <input type="datetime-local" name="quiz_end_time"
                                value="{{ old('quiz_end_time') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-trophy text-warning me-1"></i> Prize Pool
                    </h5>
                    <button type="button" class="btn btn-primary btn-sm" id="addPrize">
                        <i class="mdi mdi-plus"></i> Add Prize Range
                    </button>
                </div>
                <div class="card-body">
                    <div id="prizeContainer">
                        <div class="row prize-row align-items-center mb-3">
                            <div class="col-md-2">
                                <label class="fw-semibold text-primary rank-label mb-0">Range #1</label>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="rank_start[]" class="form-control"
                                    placeholder="Start Rank" min="1">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="rank_end[]" class="form-control"
                                    placeholder="End Rank (optional)" min="1">
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" name="prize_amount[]" class="form-control"
                                        placeholder="Per Rank" min="1" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 removePrize d-none">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Leave the end rank blank for a single-rank prize. Example: start 4, end 10, amount 100
                        means ranks 4 through 10 get ₹100 each.
                    </small>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Contest Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Max Participants</label>
                            <input type="number" min="1" name="max_participants"
                                value="{{ old('max_participants') }}" class="form-control"
                                placeholder="Leave blank for unlimited">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quiz Status</label>
                            <select name="quiz_status" class="form-select">
                                <option value="0" {{ old('quiz_status', 0) == 0 ? 'selected' : '' }}>Pending</option>
                                <option value="1" {{ old('quiz_status') == 1 ? 'selected' : '' }}>Live</option>
                                <option value="2" {{ old('quiz_status') == 2 ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3 mb-4">
                <a href="{{ route('admin.contest.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-content-save"></i> Save Contest
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            (function () {
                const taxEnabled = @json((int) $settings['allow_tax'] === 1);
                const platformEnabled = @json((int) $settings['allow_platform_charge'] === 1);
                const configuredTaxRate = (parseFloat(@json($settings['tax_amount'])) || 0) / 100;
                const platformRate = (parseFloat(@json($settings['platform_charge'])) || 0) / 100;
                const platformGstRate = 0.18;

                function roundMoney(value) {
                    return Math.round((value + Number.EPSILON) * 100) / 100;
                }

                window.calculateContestAmount = function () {
                    const entryInput = document.getElementById('entry_fee');
                    const baseInput = document.getElementById('base_amount');

                    if (!entryInput || !baseInput) return;

                    const entryFee = Math.max(0, parseFloat(entryInput.value) || 0);

                    // 1. Calculate platform fee on the full customer-paid entry fee.
                    const platformFeeBeforeGst = platformEnabled
                        ? roundMoney(entryFee * platformRate)
                        : 0;

                    // 2. Add 18% GST to the platform fee.
                    const platformGst = platformEnabled
                        ? roundMoney(platformFeeBeforeGst * platformGstRate)
                        : 0;

                    const totalPlatformCharge = roundMoney(platformFeeBeforeGst + platformGst);

                    // 3. Deduct the platform fee including its GST first.
                    const remainingAmount = roundMoney(Math.max(0, entryFee - totalPlatformCharge));

                    // 4. Treat the remaining amount as inclusive of configured tax.
                    const baseAmount = taxEnabled
                        ? roundMoney(remainingAmount / (1 + configuredTaxRate))
                        : remainingAmount;

                    // Use the remainder so displayed values add up to the remaining amount.
                    const taxAmount = taxEnabled
                        ? roundMoney(remainingAmount - baseAmount)
                        : 0;

                    baseInput.value = baseAmount.toFixed(2);

                    const taxInput = document.getElementById('tax_amount');
                    if (taxInput) taxInput.value = taxAmount.toFixed(2);

                    const platformInput = document.getElementById('platform_charge');
                    if (platformInput) platformInput.value = totalPlatformCharge.toFixed(2);
                };

                document.addEventListener('DOMContentLoaded', function () {
                    window.calculateContestAmount();

                    if (window.jQuery) {
                        const $ = window.jQuery;

                        function updateRanges() {
                            $('.prize-row').each(function (index) {
                                $(this).find('.rank-label').text('Range #' + (index + 1));
                                $(this).find('.removePrize').toggleClass('d-none', index === 0);
                            });
                        }

                        $('#addPrize').on('click', function () {
                            $('#prizeContainer').append(`
                                <div class="row prize-row align-items-center mb-3">
                                    <div class="col-md-2">
                                        <label class="fw-semibold text-primary rank-label mb-0"></label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="rank_start[]" class="form-control"
                                            placeholder="Start Rank" min="1">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="rank_end[]" class="form-control"
                                            placeholder="End Rank (optional)" min="1">
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="number" name="prize_amount[]" class="form-control"
                                                placeholder="Per Rank" min="1" step="0.01">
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

                        $(document).on('click', '.removePrize', function () {
                            $(this).closest('.prize-row').remove();
                            updateRanges();
                        });

                        updateRanges();
                    }
                });
            })();
        </script>
    @endpush
@endsection
