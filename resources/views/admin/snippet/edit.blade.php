@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">ویرایش اسنیپ: {{ $snippet->title }}</h2>

            <form action="{{ route('admin.snippets.update', $snippet->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="category_id" class="form-label">دسته‌بندی</label>
                    <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                        <option value="">بدون دسته‌بندی</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $snippet->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="language_id" class="form-label">زبان</label>
                    <select name="language_id" id="language_id" class="form-control @error('language_id') is-invalid @enderror" required>
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}" {{ old('language_id', $snippet->language_id) == $language->id ? 'selected' : '' }}>
                                {{ $language->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('language_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tag_ids" class="form-label">برچسب ها</label>
                    <select name="tag_ids[]" id="tag_ids" class="form-control @error('tag_ids') is-invalid @enderror" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tag_ids', $snippet->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('tag_ids')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">عنوان</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $snippet->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">توضیحات</label>
                    <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $snippet->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">تصویر (در صورت تمایل تغییر دهید)</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($snippet->image)
                        <img src="{{ asset($snippet->image_path . '/' . $snippet->image) }}" alt="تصویر اسنیپ" class="img-thumbnail mt-2" style="max-width: 150px;">
                    @endif
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">قیمت (تومان)</label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', $snippet->price) }}" required>
                    @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="difficulty" class="form-label">سطح دشواری</label>
                    <select name="difficulty" id="difficulty" class="form-control @error('difficulty') is-invalid @enderror" required>
                        @foreach(['easy' => 'آسان', 'medium' => 'متوسط', 'hard' => 'سخت'] as $key => $label)
                            <option value="{{ $key }}" {{ old('difficulty', $snippet->difficulty) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('difficulty')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="file_name" class="form-label">فایل (در صورت تمایل تغییر دهید)</label>
                    <input type="file" name="file_name" id="file_name" class="form-control @error('file_name') is-invalid @enderror">
                    @error('file_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">وضعیت</label>
                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="draft" {{ old('status', $snippet->status) == 'draft' ? 'selected' : '' }}>در انتظار انتشار</option>
                        <option value="published" {{ old('status', $snippet->status) == 'published' ? 'selected' : '' }}>منتشر شده</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
                <a href="{{ route('admin.snippets.show', $snippet->id) }}" class="btn btn-secondary">بازگشت</a>
            </form>
        </div>
    </section>
@endsection
