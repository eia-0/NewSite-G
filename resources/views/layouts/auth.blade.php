<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Auth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
EOF