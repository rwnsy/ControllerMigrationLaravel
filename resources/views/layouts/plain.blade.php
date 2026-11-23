<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Buku')</title>
    {{-- Layout sementara tanpa Bootstrap. Digantikan layouts.app + Bootstrap pada Pertemuan 9. --}}
    <style>
        body { font-family: sans-serif; margin: 2rem auto; max-width: 960px; padding: 0 1rem; }
        table { border-collapse: collapse; width: 100%; margin: 1rem 0; }
        th, td { border: 1px solid #ccc; padding: .4rem .6rem; text-align: left; }
        .alert { padding: .6rem .8rem; margin: 1rem 0; border: 1px solid; }
        .alert-success { background: #e6f4ea; border-color: #2e7d32; }
        .alert-danger { background: #fdecea; border-color: #c62828; }
        .statistik-item { display: inline-block; margin-right: 1.5rem; }
        .pagination { display: flex; list-style: none; padding: 0; gap: .3rem; }
        .page-link { border: 1px solid #ccc; padding: .2rem .6rem; text-decoration: none; display: block; }
        .active .page-link { background: #333; color: #fff; }
        .form-row { margin-bottom: .8rem; }
        label { display: block; margin-bottom: .2rem; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <h1>@yield('heading', 'Data Buku')</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</body>
</html>
