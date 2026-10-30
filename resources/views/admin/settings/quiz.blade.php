@extends('admin.layouts.app')

@section('title', 'Quiz Settings')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    Quiz Settings
                </h4>
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <h5 class="card-title mb-0">
                    Quiz Settings
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.settings.quiz.store') }}" method="POST">

                    @csrf

                    <div class="row">

                        <!-- Default Quiz Duration -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Default Quiz Duration (Minutes)
                            </label>

                            <input type="number" name="default_quiz_duration" class="form-control"
                                value="{{ $settings['default_quiz_duration'] ?? '' }}">
                        </div> --}}

                        <!-- Passing Percentage -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Passing Percentage
                            </label>

                            <input type="number" name="passing_percentage" class="form-control"
                                value="{{ $settings['passing_percentage'] ?? '' }}">
                        </div> --}}

                        <!-- Marks Per Question -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Marks Per Question
                            </label>

                            <input type="number" step="0.01" name="marks_per_question" class="form-control"
                                value="{{ $settings['marks_per_question'] ?? '' }}">
                        </div>

                        <!-- Negative Marks -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Negative Marks
                            </label>

                            <input type="number" step="0.01" name="negative_marks" class="form-control"
                                value="{{ $settings['negative_marks'] ?? '' }}">
                        </div>

                        <!-- Negative Marking -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Negative Marking
                            </label>

                            <select class="form-select" name="negative_marking">
                                <option value="1" {{ ($settings['negative_marking'] ?? '') == 1 ? 'selected' : '' }}>
                                    Enable
                                </option>
                                <option value="0" {{ ($settings['negative_marking'] ?? '') == 0 ? 'selected' : '' }}>
                                    Disable
                                </option>
                            </select>
                        </div>


                            
                        <!-- platform charge -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Apply Platform Charge
                            </label>

                            <select class="form-select" name="allow_platform_charge">
                                <option value="1"
                                    {{ ($settings['allow_platform_charge'] ?? '') == 1 ? 'selected' : '' }}>
                                    Enable
                                </option>
                                <option value="0"
                                    {{ ($settings['allow_platform_charge'] ?? '') == 0 ? 'selected' : '' }}>
                                    Disable
                                </option>
                            </select>
                        </div>


                        <!-- platform charge amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Platform Charge Amount + 18% GST on platform charge
                            </label>

                            <input type="number" step="0.01" name="platform_charge" class="form-control"
                                value="{{ $settings['platform_charge'] ?? '' }}">
                        </div>


                        <!-- allow_tax -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Apply Tax
                            </label>

                            <select class="form-select" name="allow_tax">
                                <option value="1"
                                    {{ ($settings['allow_tax'] ?? '') == 1 ? 'selected' : '' }}>
                                    Enable
                                </option>
                                <option value="0"
                                    {{ ($settings['allow_tax'] ?? '') == 0 ? 'selected' : '' }}>
                                    Disable
                                </option>
                            </select>
                        </div>


                        <!-- tax amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Tax Amount
                            </label>

                            <input type="number" step="0.01" name="tax_amount" class="form-control"
                                value="{{ $settings['tax_amount'] ?? '' }}">
                        </div>

                        <!-- Shuffle Questions -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Shuffle Questions
                            </label>

                            <select class="form-select" name="shuffle_questions">
                                <option value="1" {{ ($settings['shuffle_questions'] ?? '') == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0" {{ ($settings['shuffle_questions'] ?? '') == 0 ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div> --}}

                        <!-- Shuffle Options -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Shuffle Options
                            </label>

                            <select class="form-select" name="shuffle_options">
                                <option value="1" {{ ($settings['shuffle_options'] ?? '') == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0" {{ ($settings['shuffle_options'] ?? '') == 0 ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div> --}}

                        <!-- Multiple Attempts -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Allow Multiple Attempts
                            </label>

                            <select class="form-select" name="allow_multiple_attempts">
                                <option value="1"
                                    {{ ($settings['allow_multiple_attempts'] ?? '') == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0"
                                    {{ ($settings['allow_multiple_attempts'] ?? '') == 0 ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div> --}}

                        <!-- Show Result -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Show Result After Quiz
                            </label>

                            <select class="form-select" name="show_result_after_quiz">
                                <option value="1"
                                    {{ ($settings['show_result_after_quiz'] ?? '') == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0"
                                    {{ ($settings['show_result_after_quiz'] ?? '') == 0 ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div> --}}

                        <!-- Show Correct Answer -->
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Show Correct Answers After Quiz
                            </label>

                            <select class="form-select" name="show_correct_answers">
                                <option value="1"
                                    {{ ($settings['show_correct_answers'] ?? '') == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0"
                                    {{ ($settings['show_correct_answers'] ?? '') == 0 ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div> --}}

                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
