@extends('admin.layouts.admin')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <h2 class="section-title">لیست ادمین ها</h2>

            <table class="table table-striped w-100 mt-4">
                <thead>
                <tr>
                    <th>نام</th>
                    <th>شماره تماس</th>
                    <th>تاریخ پیوستن</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                    <tr style="color: goldenrod">
                        <td>👑 {{ $master_admin->name }}</td>
                        <td>{{ $master_admin->phone_number }}</td>
                        <td>{{ $master_admin->created_at ? $master_admin->created_at->format('Y-m-d') : '-'  }}</td>
                        <td></td>
                    </tr>

                @foreach ($admin_list as $admin)
                    <tr>
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->phone_number }}</td>
                        <td>{{ $admin->created_at ? $admin->created_at->format('Y-m-d') : '-'  }}</td>
                        @if($user->role->name == 'master')
                            <td class="text-center">
                                <form action="{{ route('admin.admins.destroy',['user'=>$admin]) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این ادمین را حذف کنید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">حذف</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-4">
                {{ $admin_list->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection
