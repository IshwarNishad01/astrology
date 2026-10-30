<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('admin.questions.store') }}" method="POST">

                @csrf

                <input type="hidden" name="contest_id" value="{{ $contest->id }}">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add Question
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Contest
                        </label>

                        <input type="text" class="form-control" value="{{ $contest->title }}" readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Question
                        </label>

                        <textarea name="question" class="form-control" rows="3" required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Question (Hindi)
                        </label>

                        <textarea name="question_hi" class="form-control" rows="3" required></textarea>

                    </div>
                    <!-- English Options -->
                    <h6 class="mb-3">English Options</h6>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option A</label>
                            <input type="text" name="option_a" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option B</label>
                            <input type="text" name="option_b" class="form-control" required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option C</label>
                            <input type="text" name="option_c" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option D</label>
                            <input type="text" name="option_d" class="form-control" required>
                        </div>

                    </div>

                    <hr>

                    <!-- Hindi Options -->
                    <h6 class="mb-3">Hindi Options</h6>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option A (Hindi)</label>
                            <input type="text" name="option_a_hi" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option B (Hindi)</label>
                            <input type="text" name="option_b_hi" class="form-control" required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option C (Hindi)</label>
                            <input type="text" name="option_c_hi" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Option D (Hindi)</label>
                            <input type="text" name="option_d_hi" class="form-control" required>
                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Correct Answer
                        </label>

                        <select name="correct_answer" class="form-select" required>

                            <option value="">Select Answer</option>

                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                        Close

                    </button>

                    <button type="submit" class="btn btn-primary">

                        <i class="mdi mdi-content-save"></i>

                        Save Question

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
