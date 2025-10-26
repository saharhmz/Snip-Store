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
        <h4 class="text-center mb-4">ورود کد تایید</h4>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <div class="form-group">
                <label for="otp">کد تایید ۶ رقمی</label>
                <input type="text" name="otp" class="form-control" id="otp" placeholder="مثلاً 123456">
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3">تایید</button>
            <a class="btn btn-outline-secondary btn-block mt-3" href="{{ route('login') }}">ثبت مجدد شماره موبایل</a>
        </form>

    </div>
</div>
</body>
