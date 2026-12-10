
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bincom Test')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <header class="bg-emerald-900 text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-5 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-1">
                <h1 class="text-lg font-bold tracking-tight sm:text-xl">
                    BINCOM TEST - Delta State Election Results
                </h1>

                <p class="text-xs text-emerald-200 sm:text-sm">
                    @yield('state_line', 'State: Delta (State ID: 25)')
                </p>
            </div>

            <nav class="-mb-px flex flex-wrap gap-1 border-b border-emerald-800">

                <a href="{{ route('polling.results') }}"
                   @class([
                       'relative px-4 py-2.5 text-sm font-semibold transition',
                       'text-white' => request()->routeIs('polling.results'),
                       'text-emerald-300 hover:bg-emerald-800 hover:text-white' => ! request()->routeIs('polling.results'),
                   ])>
                    Question 1

                    @if(request()->routeIs('polling.results'))
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-white"></span>
                    @endif
                </a>

                <a href="{{ route('lga.results') }}"
                   @class([
                       'relative px-4 py-2.5 text-sm font-semibold transition',
                       'text-white' => request()->routeIs('lga.results'),
                       'text-emerald-300 hover:bg-emerald-800 hover:text-white' => ! request()->routeIs('lga.results'),
                   ])>
                    Question 2

                    @if(request()->routeIs('lga.results'))
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-white"></span>
                    @endif
                </a>

                <a href="{{ route('polling.create') }}"
                   @class([
                       'relative px-4 py-2.5 text-sm font-semibold transition',
                       'text-white' => request()->routeIs('polling.create') || request()->routeIs('polling.store'),
                       'text-emerald-300 hover:bg-emerald-800 hover:text-white' => ! request()->routeIs('polling.create') && ! request()->routeIs('polling.store'),
                   ])>
                    Question 3

                    @if(request()->routeIs('polling.create') || request()->routeIs('polling.store'))
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-white"></span>
                    @endif
                </a>

            </nav>

        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please fix the following:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    @stack('scripts')

</body>
</html>
