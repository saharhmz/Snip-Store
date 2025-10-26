@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">افزودن ادمین جدید</h2>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p style="color:red">{{ $error }}</p>
                @endforeach
            @endif

            <form action="{{ route('admin.admins.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="phone_number">شماره تماس</label>
                    <input type="tel" name="phone_number" id="phone_number"
                           class="form-control @error('phone_number') is-invalid @enderror"
                           value="{{ old('phone_number') }}" >

                    @error('phone_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">ذخیره</button>
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">انصراف</a>
            </form>
        </div>
    </section>
@endsection
