<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Widgets WiseCX</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<div class="bg-white rounded-xl p-5 mb-5 ">
    {{-- <div class="border-b border-gray-200 pb-2 mb-3 font-semibold text-gray-800 text-lg">
        {{ $title ?? 'Widget' }}
    </div> --}}

    <div class="text-gray-600 text-base">
        @yield('content')
    </div>

    {{-- <div class="border-t border-gray-200 mt-3 pt-2 text-gray-400 text-sm text-right">
        @yield('footer')
    </div> --}}
</div>

@stack('scripts')
