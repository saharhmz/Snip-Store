@extends('admin.layouts.admin')

@section('content')
    <section class="section py-5 bg-light">
        <div class="container">
            <h2 class="section-title mb-4">لیست اسنیپ ها</h2>

            <div class="row">
                @forelse($snippets as $snippet)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if($snippet->image)
                                <img src="{{ asset($snippet->image_path . '/' . $snippet->image) }}"
                                     class="card-img-top" alt="{{ $snippet->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/no-image.jpg') }}" class="card-img-top"
                                     alt="بدون تصویر" style="height: 200px; object-fit: cover;">
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $snippet->title }}</h5>

                                <p class="card-text mb-1"><strong>کاربر:</strong> {{ $snippet->user->name ?? '---' }}</p>
                                <p class="card-text mb-1"><strong>دسته‌بندی:</strong> {{ $snippet->category->name ?? '---' }}</p>
                                <p class="card-text mb-1"><strong>زبان:</strong> {{ $snippet->language->name ?? '---' }}</p>
                                <p class="card-text"><strong>توضیح:</strong> {{ \Illuminate\Support\Str::limit($snippet->description, 70, '...') }}</p>

                                <p class="card-text mb-1"><strong>برچسب ها:</strong>
                                    @foreach($snippet->tags as $tag)
                                        {{$tag->name}} -
                                    @endforeach
                                </p>

                                <ul class="list-group list-group-flush mb-2">
                                    <li class="list-group-item"><strong>قیمت:</strong> {{ $snippet->price == 0 ? 'رایگان' : number_format($snippet->price).' تومان' }}</li>
                                    <li class="list-group-item"><strong>سطح:</strong>
                                        @switch($snippet->difficulty)
                                            @case('easy') آسان @break
                                            @case('medium') متوسط @break
                                            @case('hard') سخت @break
                                            @default ---
                                        @endswitch
                                    </li>
                                    <li class="list-group-item"><strong>وضعیت:</strong>
                                        {{ $snippet->status == 'published' ? 'منتشر شده' : 'پیش‌نویس' }}
                                    </li>
                                    <li class="list-group-item"><strong>تاریخ ایجاد:</strong> {{ $snippet->created_at->format('Y/m/d') }}</li>
                                </ul>

                                <div class="d-flex justify-content-between gap-2 mt-auto">
                                    <a href="{{ route('admin.snippets.show', $snippet->id) }}" class="btn btn-sm btn-info text-white">نمایش</a>
                                    <a href="{{ route('admin.snippets.edit', $snippet->id) }}" class="btn btn-sm btn-primary">ویرایش</a>
                                    <form action="{{ route('admin.snippets.destroy', $snippet->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این اسنیپت مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </div>

                                <a class="mt-5 text-center btn btn-sm btn-outline-dark" href="{{ route('admin.snippets.download', $snippet->id) }}"> <i class="fa fa-download"></i> دانلود </a>


                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">هیچ اسنیپی برای نمایش وجود ندارد.</p>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $snippets->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection
