@extends('admin.layouts.admin')

@section('content')
    <section class="section py-4">
        <div class="container">
            <h2 class="mb-4">جزئیات سفارش شماره {{ $order->id }}</h2>

            <div class="mb-4">
                <p><strong>کاربر:</strong> {{ $order->user->name }}</p>
                <p><strong>وضعیت:</strong>
                    @if($order->status === 'completed')
                        <span class="badge bg-success">تکمیل شده</span>
                    @else
                        <span class="badge bg-warning text-dark">در انتظار</span>
                    @endif
                </p>
                <p><strong>درگاه:</strong> {{ $order->gateway }}</p>
                <p><strong>مبلغ کل:</strong> {{ number_format($order->total_price) }} تومان</p>
                <p><strong>تاریخ پرداخت:</strong> {{ $order->paid_at ? $order->paid_at->format('Y-m-d H:i') : '-' }}</p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ردیف</th>
                        <th>عنوان اسنیپت</th>
                        <th>کاربر سازنده</th>
                        <th>زبان</th>
                        <th>قیمت</th>
                        <th>تاریخ ایجاد اسنیپت</th>
                        <th>لینک اسنیپت</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->snippet->title }}</td>
                            <td>{{ $item->snippet->user->name }}</td>
                            <td>{{ $item->snippet->language->name }}</td>
                            <td>{{ number_format($item->snippet->price) }} تومان</td>
                            <td>{{ $item->snippet->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.snippets.show', $item->snippet->id) }}" class="btn btn-sm btn-info">نمایش</a>
                            </td>
                        </tr>
                    @endforeach
                    @if($order->items->isEmpty())
                        <tr>
                            <td colspan="7">هیچ آیتمی در این سفارش وجود ندارد.</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">بازگشت به لیست سفارشات</a>
        </div>
    </section>
@endsection
