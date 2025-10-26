@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title">لیست تگ ها</h2>

            <table class="table table-striped w-100 mt-4">
                <thead>
                <tr>
                    <th>نام تگ</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($tags as $tag)
                    <tr>
                        <td>{{ $tag['name'] }}</td>
                        <td class="text-center">
                            <a class="btn btn-primary" href="{{ route('admin.tags.edit',['tag'=>$tag]) }}" >ویرایش</a>
                            <form action="{{ route('admin.tags.destroy',['tag'=>$tag]) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این تگ را حذف کنید؟')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-4">
                {{ $tags->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>

@endsection
