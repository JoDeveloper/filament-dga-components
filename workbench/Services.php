<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Pages\Page;
use Livewire\Attributes\Locked;
use Livewire\WithFileUploads;

class Services extends Page
{
    use WithFileUploads;

    public const PAGES = [
        'dashboard' => 'لوحة التحكم', 'login' => 'تسجيل الدخول', 'profile' => 'الملف الشخصي',
        'applications' => 'قائمة الطلبات', 'create' => 'إنشاء طلب جديد', 'detail' => 'تفاصيل الطلب',
        'wizard' => 'نموذج متعدد الخطوات', 'approval' => 'سير الموافقات', 'users' => 'إدارة المستخدمين',
        'settings' => 'الإعدادات', 'notifications' => 'الإشعارات', 'uploads' => 'رفع المرفقات',
        'search' => 'نتائج البحث', 'empty' => 'حالات عدم وجود بيانات', 'errors' => 'صفحات الأخطاء',
    ];

    protected string $view = 'services';

    #[Locked]
    public string $screen = 'dashboard';

    public string $applicant = '';

    public string $city = '';

    public string $query = '';

    public string $reference = '';

    public string $message = '';

    public bool $notifications = true;

    public bool $active = true;

    public array $files = [];

    #[Locked]
    public int $step = 1;

    #[Locked]
    public int $page = 1;

    #[Locked]
    public int $record = 2048;

    public function mount(): void
    {
        $this->screen = (string) request('screen', 'dashboard');
        abort_unless(isset(self::PAGES[$this->screen]), 404);
        $this->page = max(1, min(3, (int) request('page', 1)));
        $this->record = max(2040, min(2048, (int) request('id', 2048)));
        if ($this->screen === 'profile') {
            $this->applicant = ThemeSamples::accountName(true);
            $this->city = 'riyadh';
        }
    }

    public function submit(): void
    {
        if (in_array($this->screen, ['create', 'profile', 'wizard'])) {
            $this->validate(['applicant' => 'required|string|max:80', 'city' => 'required|in:riyadh,jeddah'], [
                'applicant.required' => 'أدخل اسم المستفيد', 'city.required' => 'اختر المدينة',
            ]);
        }
        if ($this->screen === 'wizard' && $this->step < 3) {
            $this->step++;

            return;
        }
        if ($this->screen === 'uploads') {
            $this->validate(['files' => 'required|array|min:1', 'files.*' => 'file|mimes:pdf,jpg,png|max:2048'], [
                'files.required' => 'اختر ملفاً لإرفاقه', 'files.*.mimes' => 'أرفق ملف PDF أو صورة', 'files.*.max' => 'حجم الملف أكبر من الحد المسموح',
            ]);
        }
        if ($this->screen === 'login') {
            $this->validate(['reference' => 'required|digits:6'], ['reference.*' => 'أدخل الرمز التجريبي المكون من ست خانات']);
        }
        $this->message = match ($this->screen) {
            'approval' => 'تم اعتماد الطلب التجريبي رقم ٢٠٤٨',
            'login' => 'اكتملت محاكاة تسجيل الدخول',
            'uploads' => 'تم التحقق من المرفقات المؤقتة',
            'create','wizard' => 'تم إرسال الطلب التجريبي رقم ٢٠٤٨',
            default => 'تم حفظ التغييرات في المعاينة',
        };
    }

    public function back(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function getTitle(): string
    {
        return self::PAGES[$this->screen];
    }

    public function getHeading(): string
    {
        return '';
    }
}
