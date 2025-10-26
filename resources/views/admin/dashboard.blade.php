@extends('admin.layouts.admin')

@section('content')
    <section class="section py-5 bg-light">
        <div class="container">

            <h2 class="section-title mb-4">داشبورد مدیریت</h2>

            <div class="row mb-5">
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm border-right">
                        <div class="card-body text-center">
                            <h5 class="card-title">تعداد اسنیپ ‌ها</h5>
                            <p class="h4">{{ $snippets_count }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">درآمد ماه جاری</h5>
                            <p class="h4 text-success">{{ number_format($monthly_income) }} تومان</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">تعداد زبان‌ ها</h5>
                            <p class="h4">{{ $language_count }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">تعداد دسته‌بندی ‌ها</h5>
                            <p class="h4">{{ $categories_count }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">تعداد سفارشات تکمیل شده</h5>
                            <p class="h4">{{ $orders_count }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">تعداد تگ ها</h5>
                            <p class="h4">{{ $tag_count }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('admin.snippets.index') }}" class="btn btn-outline-primary">
                    <i class="fa fa-code"></i> مشاهده لیست اسنیپ ‌ها
                </a>
            </div>

        </div>
    </section>
@endsection
