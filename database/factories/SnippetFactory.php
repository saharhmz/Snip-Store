<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Language;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Snippet>
 */
class SnippetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
//            'user_id' => rand(2,11),
//            'category_id' =>rand(1,5),
//            'language_id' => rand(1,10),
//            'title' => $this->faker->sentence(3),
//            'description' => $this->faker->paragraph(),
//            'file_path' => $this->faker->filePath(),
//            'image' => $this->faker->imageUrl(),
//            'price' => $this->faker->randomFloat(2, 0, 100),
//            'difficulty' => $this->faker->randomElement(['easy','medium','hard']),
//            'status' => $this->faker->randomElement(['draft','published']),
        ];
    }

    public function defaultSnippets(): static
    {
        return $this->sequence(
            [
                'user_id'=> 31,
                'category_id' => 7,
                'language_id'=> 3,
                'title' => 'بازی مسابقه‌ای فرمول یک با Python',
                'description' => 'این پروژه یک بازی ساده مسابقه‌ای به سبک فرمول یک است که با استفاده از زبان برنامه‌نویسی Python و کتابخانه Pygame ساخته شده. در این بازی، کاربر باید از برخورد با موانع جلوگیری کرده و امتیاز کسب کند. رابط کاربری گرافیکی ساده و جذاب و کدنویسی ساخت‌یافته از ویژگی‌های این پروژه است. مناسب برای علاقه‌مندان به برنامه‌نویسی بازی‌های دوبعدی و یادگیری ساخت بازی با پایتون.',
                'image_path' => '/uploads/images/snippets/game-development',
                'image'=>'snippet_1.png',
                'file_name'=>'snippet_1.zip',
                'file_path'=>'/uploads/files/snippets/game-development',
                'price' => 0.00,
                'difficulty' => 'easy',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 1,
                'language_id'=> 11,
                'title' => 'قالب سایت واکنش‌گرا HTML/CSS/JS',
                'description' => 'این پروژه شامل یک قالب حرفه‌ای و واکنش‌گرا است که با HTML، CSS و JavaScript طراحی شده و برای سایت‌های شرکتی، شخصی یا نمونه‌کار بسیار مناسب می‌باشد. طراحی کاملاً ریسپانسیو است و در دستگاه‌های مختلف به خوبی نمایش داده می‌شود.',
                'image_path' => '/uploads/images/snippets/frontend',
                'image'=>'snippet_2.jpg',
                'file_name'=>'snippet_2.zip',
                'file_path'=>'/uploads/files/snippets/frontend',
                'price' => 120000.00,
                'difficulty' => 'medium',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 2,
                'language_id'=> 1,
                'title' => 'عملیات CRUD دانش‌آموزی با PHP',
                'description' => 'این پروژه یک سیستم ساده مدیریت دانش‌آموز با استفاده از PHP در ساختار OOP و PDO است. تنها بخش ادمین دارد و امکان ایجاد، مشاهده، ویرایش و حذف اطلاعات دانش‌آموزان را فراهم می‌کند. طراحی ساده و مناسب جهت یادگیری CRUD در PHP است.',
                'image_path' => '/uploads/images/snippets/backend',
                'image'=>'snippet_3.png',
                'file_name'=>'snippet_3.zip',
                'file_path'=>'/uploads/files/snippets/backend',
                'price' => 60000.00,
                'difficulty' => 'easy',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 1,
                'language_id'=> 2,
                'title' => 'مسابقه فیلم (Movie Quiz) با JavaScript',
                'description' => 'این پروژه یک بازی ساده سؤال‌و‌پاسخ آنلاین درباره فیلم‌ها است که با HTML و JavaScript ساخته شده. در بازی ۱۰ سؤال وجود دارد و کاربر می‌تواند سطح سختی (آسان، متوسط، سخت) را انتخاب کند. میزان امتیاز بر اساس سطح انتخاب‌شده متفاوت است و کاربر می‌تواند نام و امتیاز خود را ثبت کرده و جدول بالاترین امتیازها را مشاهده کند. پروژه مناسب برای یادگیری مبانی JavaScript و ساخت اپلیکیشن تعاملی است.',
                'image_path' => '/uploads/images/snippets/frontend',
                'image'=>'snippet_4.png',
                'file_name'=>'snippet_4.zip',
                'file_path'=>'/uploads/files/snippets/frontend',
                'price' => 50000.00,
                'difficulty' => 'easy',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 2,
                'language_id'=> 1,
                'title' => 'ثبت و مدیریت اطلاعات کارکنان با PHP',
                'description' => 'این پروژه یک سیستم CRUD ساده برای ثبت، مشاهده، ویرایش و حذف اطلاعات کارکنان است که با PHP به سبک OOP و PDO توسعه داده شده. فقط شامل بخش مدیریت (Admin) است و برای مؤسسات آموزشی یا اداری جهت ساخت سیستم مدیریت کارکنان مناسب است.',
                'image_path' => '/uploads/images/snippets/backend',
                'image'=>'snippet_5.png',
                'file_name'=>'snippet_5.zip',
                'file_path'=>'/uploads/files/snippets/backend',
                'price' => 200000.00,
                'difficulty' => 'hard',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 1,
                'language_id'=> 2,
                'title' => 'لیست کارها (TODO) با JavaScript',
                'description' => 'این پروژه یک اپ ساده جهت مدیریت لیست وظایف است (CRUD) که با HTML، CSS و JavaScript ساخته شده. در آن می‌توان وظایف را اضافه، ویرایش و حذف کرد و وضعیت هر آیتم را ذخیره و خواند. داده‌ها در مرورگر با استفاده از localStorage ذخیره می‌شوند. پروژه مناسب جهت یادگیری مفاهیم DOM، ذخیره‌سازی محلی و مدیریت وظایف است',
                'image_path' => '/uploads/images/snippets/frontend',
                'image'=>'snippet_6.jpg',
                'file_name'=>'snippet_6.zip',
                'file_path'=>'/uploads/files/snippets/frontend',
                'price' => 0.00,
                'difficulty' => 'easy',
                'status'=>'published',
            ],
            [
                'user_id'=> 31,
                'category_id' => 2,
                'language_id'=> 3,
                'title' => 'سیستم مدیریت داروخانه با Python',
                'description' => 'این پروژه شامل یک نرم‌افزار مدیریتی ساده برای داروخانه است که با زبان Python و رابط کاربری گرافیکی Tkinter نوشته شده. کاربر می‌تواند داروها را اضافه، مشاهده، ویرایش، حذف و جست‌وجو کند. همچنین امکان اعمال تخفیف و مدیریت موجودی کالا وجود دارد. بانک اطلاعاتی با SQLite یا MySQL برقرار می‌شود. پروژه مناسب برای آموزش CRUD و ساخت اپ دسکتاپ ساده است.',
                'image_path' => '/uploads/images/snippets/backend',
                'image'=>'snippet_7.png',
                'file_name'=>'snippet_7.zip',
                'file_path'=>'/uploads/files/snippets/backend',
                'price' => 0.00,
                'difficulty' => 'easy',
                'status'=>'published',
            ],
        );
    }


}
