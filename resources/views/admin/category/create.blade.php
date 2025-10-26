@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">ایجاد دسته‌بندی جدید</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="name">نام دسته‌بندی</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">ذخیره</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">انصراف</a>
            </form>
        </div>
    </section>
@endsection
