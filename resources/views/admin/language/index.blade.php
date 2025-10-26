@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title">لیست زبان ها</h2>

            <table class="table table-striped w-100 mt-4">
                <thead>
                <tr>
                    <th>نام زبان</th>
                    <th>پسوند زبان</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($languages as $language)
                    <tr>
                        <td>{{ $language['name'] }}</td>
                        <td>{{ $language['extension'] }}</td>
                        <td class="text-center">
                            <a class="btn btn-primary" href="{{ route('admin.languages.edit',['language'=>$language]) }}" >ویرایش</a>
                            <form action="{{ route('admin.languages.destroy',['language'=>$language]) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این زبان را حذف کنید؟')">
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
                {{ $languages->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>

@endsection
