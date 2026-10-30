@extends('admin.layouts.app')

@section('title', 'SEO Settings')

@section('content')

<div class="container-fluid">

    <div class="py-3">
        <h4 class="fs-18 fw-semibold">SEO Settings</h4>
    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">SEO Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.seo.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Meta Title</label>

                        <input type="text"
                               name="meta_title"
                               class="form-control"
                               value="{{ $settings['meta_title'] ?? '' }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Meta Description</label>

                        <textarea name="meta_description"
                                  rows="4"
                                  class="form-control">{{ $settings['meta_description'] ?? '' }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Meta Keywords</label>

                        <textarea name="meta_keywords"
                                  rows="3"
                                  class="form-control"
                                  placeholder="quiz, online quiz, competition">{{ $settings['meta_keywords'] ?? '' }}</textarea>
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