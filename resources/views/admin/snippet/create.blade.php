@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title">افزودن اسنیپت جدید</h2>

            <form action="{{ route('admin.snippets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group mt-3">
                    <label for="category_id">دسته‌بندی</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">انتخاب دسته‌بندی</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="language_id">زبان</label>
                    <select name="language_id" id="language_id" class="form-control" required>
                        <option value="">انتخاب زبان</option>
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}">{{ $language->name }}</option>
                        @endforeach
                    </select>
                    @error('language_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="tag_ids">برچسب‌ ها</label>
                    <select name="tag_ids[]" id="tag_ids" class="form-control" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">برای انتخاب چند مورد Ctrl را نگه دارید.</small>
                    @error('tag_ids')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="title">عنوان</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="description">توضیحات</label>
                    <textarea name="description" id="description"  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="image">آپلود تصویر</label>
                    <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror">
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group mt-3">
                    <label for="price">قیمت (تومان)</label>
                    <input type="number" name="price" id="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price') }}" required>
                    @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="difficulty">سطح دشواری</label>
                    <select name="difficulty" id="difficulty" class="form-control" required>
                        <option value="">انتخاب سطح</option>
                        <option value="easy">آسان</option>
                        <option value="medium">متوسط</option>
                        <option value="hard">سخت</option>
                    </select>
                    @error('difficulty')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="file_name">آپلود فایل</label>
                    <input type="file" name="file_name" id="file_name" class="form-control-file @error('file_name') is-invalid @enderror">
                    @error('file_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="status">وضعیت</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="draft">در انتظار انتشار</option>
                        <option value="published">منتشر شده</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary mt-4">ذخیره</button>
            </form>
        </div>
    </section>
@endsection
