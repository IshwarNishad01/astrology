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
        href="{{ $adminFavicon ? asset('storage/' . $adminFavicon) : asset('admin/assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('admin/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style">
    <!-- Icons -->
    <link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <script src="{{ asset('admin/assets/js/head.js') }}"></script>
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

    @stack('scripts')
</body>

</html>
