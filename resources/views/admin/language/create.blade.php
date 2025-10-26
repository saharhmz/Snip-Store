@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">ایجاد زبان جدید</h2>

            <form action="{{ route('admin.languages.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="name">نام زبان</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="extension"> پسوند</label>
                    <input type="text" name="extension" id="extension"
                           class="form-control @error('extension') is-invalid @enderror"
                           value="{{ old('extension') }}" >

                    @error('extension')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">ذخیره</button>
                <a href="{{ route('admin.languages.index') }}" class="btn btn-secondary">انصراف</a>
            </form>
        </div>
    </section>
@endsection
