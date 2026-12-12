<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
    <meta name="author" content="Zoyothemes">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- App favicon -->
    @php
        $adminFavicon = \App\Models\Setting::where('key', 'favicon')->value('value');
    @endphp
    <link rel="shortcut icon"
        href="{{ $adminFavicon ? custom_asset('storage/' . $adminFavicon) : custom_asset('admin/assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ custom_asset('admin/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style">
    <!-- Icons -->
    <link href="{{ custom_asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- DataTables css -->
    <link href="{{ custom_asset('admin/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ custom_asset('admin/assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 15px;
        }
        .dataTables_wrapper .dataTables_length label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            font-size: 13px !important;
            color: var(--bs-body-color, #495057) !important;
            font-weight: 500 !important;
            margin-bottom: 0 !important;
        }
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_length select.form-select {
            width: 78px !important;
            min-width: 78px !important;
            padding-top: 5px !important;
            padding-bottom: 5px !important;
            padding-left: 12px !important;
            padding-right: 28px !important;
            margin: 0 4px !important;
            font-size: 13px !important;
            border-radius: 6px !important;
            border: 1px solid var(--bs-border-color, #ced4da) !important;
            background-color: var(--bs-card-bg, #fff) !important;
            color: var(--bs-body-color, #495057) !important;
            background-position: right 8px center !important;
            cursor: pointer !important;
            box-shadow: none !important;
        }
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }
        .dataTables_wrapper .dataTables_filter label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            font-size: 13px !important;
            color: var(--bs-body-color, #495057) !important;
            font-weight: 500 !important;
            margin-bottom: 0 !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--bs-border-color, #ced4da) !important;
            background-color: var(--bs-card-bg, #fff) !important;
            color: var(--bs-body-color, #495057) !important;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 13px;
            outline: none;
            min-width: 200px;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #7168EE !important;
            box-shadow: 0 0 0 0.2rem rgba(113, 104, 238, 0.25) !important;
        }
        .dataTables_wrapper .dataTables_info {
            font-size: 13px;
            color: var(--bs-secondary-color, #6c757d) !important;
            padding-top: 12px;
        }
        .dataTables_wrapper .dataTables_paginate {
            padding-top: 10px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 4px !important;
        }

        /* Dark Theme Specific Overrides */
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_length label,
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_filter label {
            color: #ced4da !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_length select,
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_length select.form-select {
            background-color: #2a2b34 !important;
            color: #ced4da !important;
            border-color: #343a40 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ced4da' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_filter input {
            background-color: #2a2b34 !important;
            color: #ced4da !important;
            border-color: #343a40 !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .dataTables_info {
            color: #adb5bd !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .page-link {
            background-color: #2a2b34 !important;
            border-color: #343a40 !important;
            color: #ced4da !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .page-item.active .page-link {
            background-color: #7168EE !important;
            border-color: #7168EE !important;
            color: #ffffff !important;
        }
        html[data-bs-theme=dark] .dataTables_wrapper .page-item.disabled .page-link {
            background-color: #1f2028 !important;
            border-color: #343a40 !important;
            color: #6c757d !important;
        }
    </style>

    <script src="{{ custom_asset('admin/assets/js/head.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body data-menu-color="dark" data-sidebar="default">

    <div id="app-layout">

        @include('admin.layouts.header')

        @include('admin.layouts.sidebar')

        <div class="content-page">
            <div class="content">

                @yield('content')

            </div>

            @include('admin.layouts.footer')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: @json(session('error'))
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: @json(session('warning'))
            });
        @endif
    </script>
    <script>
        $(document).on('click', '.deleteBtn', function() {

            let url = $(this).data('url');
            let name = $(this).data('name');

            Swal.fire({
                title: 'Are you sure?',
                html: `Do you really want to delete <b>${name}</b>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    let form = `
                <form id="deleteForm" action="${url}" method="POST">
                    @csrf
                    @method('DELETE')
                </form>
                `;

                    $('body').append(form);

                    $('#deleteForm').submit();

                }

            });

        });
    </script>

    <!-- Auto-initialize DataTables -->
    <script>
        $(document).ready(function() {
            if ($('.datatable').length && $.fn.DataTable) {
                $('.datatable').each(function() {
                    // Check if table has data rows
                    const $tbody = $(this).find('tbody');
                    const hasEmptyColspan = $tbody.find('td[colspan]').length > 0;
                    if (!hasEmptyColspan && !$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            responsive: true,
                            order: [],
                            columnDefs: [
                                { orderable: false, targets: -1 }
                            ],
                            language: {
                                search: "_INPUT_",
                                searchPlaceholder: "Search records...",
                                lengthMenu: "Show _MENU_ entries",
                                paginate: {
                                    previous: "Prev",
                                    next: "Next"
                                }
                            },
                            initComplete: function() {
                                $('.dataTables_length select').addClass('form-select form-select-sm');
                                $('.dataTables_filter input').addClass('form-control form-control-sm d-inline-block');
                            }
                        });
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
