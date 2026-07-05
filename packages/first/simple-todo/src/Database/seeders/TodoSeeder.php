<?php

namespace First\SimpleTodo\Database\Seeders;

use Illuminate\Database\Seeder;
use First\SimpleTodo\Models\Todo;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $todos = [
            // کارهای خونه
            [
                'title' => 'خرید مواد غذایی',
                'description' => 'لیست خرید هفته رو بنویس و برو سوپرمارکت',
                'status' => 'pending'
            ],
            [
                'title' => 'شستن لباس‌ها',
                'description' => 'لباس‌های کثیف رو بنداز تو ماشین لباس‌شویی',
                'status' => 'in_progress'
            ],
            [
                'title' => 'تمیز کردن خونه',
                'description' => 'جارو کردن و گردگیری خونه',
                'status' => 'pending'
            ],
            [
                'title' => 'درست کردن نهار',
                'description' => 'نهار امروز رو آماده کن',
                'status' => 'pending'
            ],
            [
                'title' => 'ظرف شستن',
                'description' => 'ظرف‌های بعد از غذا رو بشور',
                'status' => 'pending'
            ],
            
            // کارهای بچه‌ها
            [
                'title' => 'رسوندن بچه به مدرسه',
                'description' => 'بچه رو برسون به مدرسه',
                'status' => 'completed'
            ],
            [
                'title' => 'کمک به تکالیف بچه',
                'description' => 'تکالیف مدرسه رو باهاش انجام بده',
                'status' => 'pending'
            ],
            [
                'title' => 'بازی با بچه',
                'description' => 'حداقل ۱ ساعت بازی با بچه',
                'status' => 'pending'
            ],
            [
                'title' => 'قصه گفتن قبل از خواب',
                'description' => 'شب براش قصه بگو',
                'status' => 'pending'
            ],
            
            // کارهای برنامه‌نویسی
            [
                'title' => 'رفع باگ پروژه',
                'description' => 'باگ شماره ۴۵ رو برطرف کن',
                'status' => 'pending'
            ],
            [
                'title' => 'تکمیل پکیج Todo',
                'description' => 'اضافه کردن قابلیت جستجو به پکیج',
                'status' => 'pending'
            ],
            [
                'title' => 'نوشتن تست',
                'description' => 'تست بنویس برای پروژه جدید',
                'status' => 'pending'
            ],
            [
                'title' => 'کامیت روزانه',
                'description' => 'تغییرات امروز رو کامیت کن',
                'status' => 'pending'
            ],
            
            // کارهای شخصی
            [
                'title' => 'ورزش کردن',
                'description' => 'حداقل ۳۰ دقیقه پیاده‌روی',
                'status' => 'pending'
            ],
            [
                'title' => 'چک کردن ایمیل',
                'description' => 'پاسخ به ایمیل‌های کاری',
                'status' => 'completed'
            ],
            [
                'title' => ' شبکه های اجتماعی',
                'description' => 'چک کردن شبکه های اجتماعی',
                'status' => 'pending'
            ],
            [
                'title' => 'استراحت',
                'description' => 'یک ساعت استراحت و چای خوردن',
                'status' => 'completed'
            ],
        ];

        foreach ($todos as $todo) {
            Todo::create($todo);
        }
    }
}