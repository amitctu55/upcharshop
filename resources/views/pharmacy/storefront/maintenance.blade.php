<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $tenant->name }} — Maintenance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 max-w-md text-center space-y-3 shadow-sm">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $tenant->name }}</h1>
        <p class="text-sm text-slate-600">This pharmacy storefront is currently undergoing scheduled maintenance.</p>
    </div>
</body>
</html>
