@extends('admin.layouts.admin')

@section('content')
    <section class="section py-4">
        <div class="container">
            <h2 class="mb-4">لیست سفارشات</h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ردیف</th>
                        <th>کاربر</th>
                        <th>وضعیت</th>
                        <th>درگاه</th>
                        <th>مبلغ کل (تومان)</th>
                        <th>تاریخ پرداخت</th>
                        <th>جزئیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($orders as $index => $order)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>
                                @if($order->status === 'completed')
                                    <span class="badge bg-success">تکمیل شده</span>
                                @else
                                    <span class="badge bg-warning text-dark">در انتظار</span>
                                @endif
                            </td>
                            <td>{{ $order->gateway }}</td>
                            <td>{{ number_format($order->total_price) }} تومان </td>
                            <td>{{ $order->paid_at ? $order->paid_at->format('Y-m-d') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">نمایش</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">هیچ سفارشی ثبت نشده است.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection
