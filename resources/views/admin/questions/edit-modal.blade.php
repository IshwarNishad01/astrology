<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="editQuestionForm" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Question
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Contest</label>
                        <input type="text" class="form-control" value="{{ $contest->title }}" readonly>
                    </div>

                    <!-- Question -->
                    <div class="mb-3">
                        <label class="form-label">Question (English)</label>
                        <textarea name="question" id="edit_question" rows="3" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Question (Hindi)</label>
                        <textarea name="question_hi" id="edit_question_hi" rows="3" class="form-control" required></textarea>
                    </div>

                    <div class="row">

                        <!-- Option A -->
                        <div class="col-md-6 mb-3">
                            <label>Option A (English)</label>
                            <input type="text" name="option_a" id="edit_option_a" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Option A (Hindi)</label>
                            <input type="text" name="option_a_hi" id="edit_option_a_hi" class="form-control"
                                required>
                        </div>

                        <!-- Option B -->
                        <div class="col-md-6 mb-3">
                            <label>Option B (English)</label>
                            <input type="text" name="option_b" id="edit_option_b" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Option B (Hindi)</label>
                            <input type="text" name="option_b_hi" id="edit_option_b_hi" class="form-control"
                                required>
                        </div>

                        <!-- Option C -->
                        <div class="col-md-6 mb-3">
                            <label>Option C (English)</label>
                            <input type="text" name="option_c" id="edit_option_c" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Option C (Hindi)</label>
                            <input type="text" name="option_c_hi" id="edit_option_c_hi" class="form-control"
                                required>
                        </div>

                        <!-- Option D -->
                        <div class="col-md-6 mb-3">
                            <label>Option D (English)</label>
                            <input type="text" name="option_d" id="edit_option_d" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Option D (Hindi)</label>
                            <input type="text" name="option_d_hi" id="edit_option_d_hi" class="form-control"
                                required>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correct Answer</label>

                        <select name="correct_answer" id="edit_correct_answer" class="form-select" required>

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

                        Update Question

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
