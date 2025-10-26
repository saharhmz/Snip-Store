@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title mb-4">جزئیات اسنیپ: {{ $snippet->title }}</h2>

            <div class="card p-4">
                @if($snippet->image)
                    <img src="{{ asset($snippet->image_path . '/' . $snippet->image) }}" alt="تصویر اسنیپ" class="img-fluid mb-3" style="width: 300px;">
                @else
                    <img src="{{ asset('images/no-image.png') }}" alt="تصویر پیش‌فرض" class="img-fluid mb-3" style="max-height: 300px;">
                @endif

                <h3 class="mb-2">{{ $snippet->title }}</h3>

                <p><strong> کاربر:</strong> {{ $snippet->user->name }}</p>
                <p><strong>دسته‌بندی:</strong> {{ $snippet->category ? $snippet->category->name : 'بدون دسته‌بندی' }}</p>
                <p><strong>زبان:</strong> {{ $snippet->language->name }}</p>
                <p><strong>توضیحات:</strong> {!! nl2br(e($snippet->description)) !!}</p>
                <p><strong>قیمت:</strong> {{ $snippet->price == 0 ? 'رایگان' : number_format($snippet->price) . ' تومان' }}</p>
                 <p class="card-text mb-1"><strong>تگ ها:</strong>
                     @foreach($snippet->tags as $tag)
                         {{$tag->name}} -
                     @endforeach
                 </p>
                 <p><strong>سطح دشواری:</strong>
                     @switch($snippet->difficulty)
                         @case('easy') آسان @break
                         @case('medium') متوسط @break
                         @case('hard') سخت @break
                         @default ---
                     @endswitch</p>
                <p><strong>وضعیت:</strong> {{ $snippet->status == 'published' ? 'منتشر شده' : 'در انتظار انتشار' }}</p>
                <p><strong>تاریخ انتشار:</strong> {{ $snippet->created_at->format('Y-m-d H:i') }}</p>

                <a class="mb-5" href="{{ route('admin.snippets.download', $snippet->id) }}">دانلود</a>

                <div class="mt-4">
                    <a href="{{ route('admin.snippets.edit', $snippet->id) }}" class="btn btn-primary">ویرایش</a>
                    <form action="{{ route('admin.snippets.destroy', $snippet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این اسنیپ را حذف کنید؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">حذف</button>
                    </form>
                    <a href="{{ route('admin.snippets.index') }}" class="btn btn-secondary">بازگشت به لیست</a>
                </div>
            </div>
        </div>
    </section>
@endsection
