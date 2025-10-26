<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Snip Store</title>

    <link href="{{ asset('/css/admin/admin.css') }}" rel="stylesheet">

    @yield('style')

</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4 w-100" style="max-width: 400px;">
        <h4 class="text-center mb-4">ورود با شماره همراه</h4>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.send') }}">
            @csrf
            <div class="form-group">
                <label for="phone_number">شماره موبایل</label>
                <input type="text" name="phone_number" class="form-control" id="phone_number" placeholder="مثلاً 09123456789" value="{{ old('phone_number') }}">
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-3">ارسال کد تایید</button>
        </form>
    </div>
</div>
</body>
