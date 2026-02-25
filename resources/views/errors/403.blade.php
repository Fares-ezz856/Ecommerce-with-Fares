<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | Access Denied</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 flex items-center justify-center h-screen text-white">
    <div class="text-center px-6">
        <div class="mb-6 inline-block p-6 bg-red-500/10 rounded-full">
            <svg class="w-24 h-24 text-red-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m11-3.5a9 9 0 11-18 0 9 9 0 0118 0zM15 7h.01M9 7h.01"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11a3 3 0 106 0H9z"></path>
            </svg>
        </div>
        <h1 class="text-5xl font-black mb-2">403</h1>
        <h2 class="text-2xl font-bold mb-4 text-red-400">Restricted Area</h2>
        <p class="text-slate-400 mb-8 max-w-sm mx-auto">Sorry, you don't have the permissions required to view this resource. Contact your administrator if you think this is a mistake.</p>

        <a href="{{ route('admin.index') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-10 py-3 rounded-md font-bold transition-all uppercase tracking-wider">
            Back to Safety
        </a>
    </div>
</body>
</html>
