<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADTORY Promotions - @yield('title')</title>
    <link href="{{ asset('resources/css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('resources/js/app.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- navbar -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <!-- membuat tulisan adotry brakes bisa diklik. Ketika diklik, maka web akan direct ke main pagenya yaitu promotions.index -->
            <a href="{{ route('promotions.index') }}" class="text-2xl font-bold">
                <span class="text-red-500">ADTORY</span> Brakes
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-8">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4">
                <h3 class="text-xl font-bold mb-2">Contact Us</h3>
                <p>0812-8218-6568 | 0822-3127-6905</p>
                <p>adtorybrakes.id | Adtorybrakesindonesia@gmail.com</p>
            </div>
            <p>&copy; {{ date('Y') }} ADTORY Advanced Brakes. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>