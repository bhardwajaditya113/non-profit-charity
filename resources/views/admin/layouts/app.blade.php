<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('uploads/favicon.png') }}">

    <title>Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    @include('admin.layouts.styles')

    @include('admin.layouts.scripts')

    <script>
        // Setup CSRF token for all AJAX requests
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (token && typeof axios !== 'undefined') {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('content');
            }
            if (token && typeof jQuery !== 'undefined') {
                jQuery.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': token.getAttribute('content')
                    }
                });
            }
        });
    </script>

</head>

<body>
<div id="app">
    <div class="main-wrapper">
        
        @if(!Request::is('admin/login') && !Request::is('admin/forget-password') && !Request::is('admin/reset-password/*/*'))
            @include('admin.layouts.nav')
            @include('admin.layouts.sidebar')
        @endif

        @yield('main_content')

    </div>
</div>

@include('admin.layouts.scripts-footer')

</body>
</html>