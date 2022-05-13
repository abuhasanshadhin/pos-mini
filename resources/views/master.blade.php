<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    {{-- <link rel="shortcut icon" href="{{ secure_asset('favicon.ico') }}" type="image/x-icon"> --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- <link rel="stylesheet" href="{{ secure_asset('fontAwesome/css/all.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('fontAwesome/css/all.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ secure_asset('css/app.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body>

    <div id="app"></div>

    <script>
        window.laravel = {
            base_url: "{{ url('/') }}/pos-mini"
            public_path: "{{ public_path('/') }}"
            api_base_url: "{{ url('/') }}/pos-mini/api"
        }
    </script>
    {{-- <script src="{{ secure_asset('js/app.js') }}"></script> --}}
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
