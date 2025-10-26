@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title">لیست دسته‌بندی ‌ها</h2>

            <table class="table table-striped w-100 mt-4">
                <thead>
                <tr>
                    <th>نام</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category['name'] }}</td>
                        <td class="text-center">
                            <a class="btn btn-primary" href="{{ route('admin.categories.edit',['category'=>$category]) }}" >ویرایش</a>
                            <form action="{{ route('admin.categories.destroy',['category'=>$category]) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این دسته‌بندی را حذف کنید؟')">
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
                {{ $categories->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection
