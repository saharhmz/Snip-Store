@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">ویرایش زبان</h2>

            <form action="{{ route('admin.languages.update', $language->id) }}"  method="POST" class="bg-white p-4 rounded shadow-sm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">نام زبان</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $language->name) }}" required>
                    @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="extension"> پسوند</label>
                    <input type="text" name="extension" id="extension"
                           class="form-control @error('extension') is-invalid @enderror"
                           value="{{ old('extension', $language->extension ) }}" >

                    @error('extension')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.languages.index') }}" class="btn btn-secondary me-2">بازگشت</a>
                    <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </section>
@endsection
