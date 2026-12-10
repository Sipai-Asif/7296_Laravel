<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lab Work 6 - Products')</title>
</head>
<body style="margin: 0; font-family: Arial, sans-serif; background: #f9fafb;">
    @include('partials.navbar')

    <main style="max-width: 900px; margin: 24px auto; padding: 0 16px;">
        @if (session('success'))
            <div style="padding: 10px 14px; background: #dcfce7; color: #166534; margin-bottom: 16px; border-radius: 6px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="padding: 10px 14px; background: #fee2e2; color: #991b1b; margin-bottom: 16px; border-radius: 6px;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>