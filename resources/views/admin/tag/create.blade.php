@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">ایجاد تگ جدید</h2>

            <form action="{{ route('admin.tags.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="name">نام تگ</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">ذخیره</button>
                <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">انصراف</a>
            </form>
        </div>
    </section>
@endsection
