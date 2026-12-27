<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Widgets\StatsOverviewWidget\Stat;

/** The same fictional data powers the Livewire workbench and GitHub Pages. */
final class ThemeSamples
{
    public const ACCOUNT_EMAIL = 'foo.bar@example.test';

    public static function accountName(bool $ar): string
    {
        return $ar ? 'فو بار' : 'Foo Bar';
    }

    /** @return list<array{name: string, role: string, email: string}> */
    public static function contacts(bool $ar): array
    {
        return [
            ['name' => $ar ? 'مستخدم تجريبي ١' : 'Demo User 1', 'role' => $ar ? 'مالك الخدمة' : 'Service owner', 'email' => 'owner@example.test'],
            ['name' => $ar ? 'مستخدم تجريبي ٢' : 'Demo User 2', 'role' => $ar ? 'مراجع' : 'Reviewer', 'email' => 'reviewer@example.test'],
        ];
    }

    /** @return array<string, string> */
    public static function services(bool $ar): array
    {
        return $ar ? [
            'licence' => 'تجديد الرخصة التجارية',
            'permit' => 'إصدار تصريح نشاط',
            'address' => 'تحديث العنوان الوطني',
        ] : [
            'licence' => 'Renew a business licence',
            'permit' => 'Issue an activity permit',
            'address' => 'Update the national address',
        ];
    }

    /** @return array<int, array<string, string>> */
    public static function requestRecords(bool $ar): array
    {
        return $ar ? [
            ['id' => '2048', 'service' => 'تجديد الرخصة التجارية', 'status' => 'قيد المراجعة', 'updated' => 'منذ ١٠ دقائق'],
            ['id' => '2047', 'service' => 'إصدار تصريح نشاط', 'status' => 'معتمد', 'updated' => 'منذ ساعة'],
            ['id' => '2046', 'service' => 'تحديث العنوان الوطني', 'status' => 'بانتظار المرفقات', 'updated' => 'أمس'],
            ['id' => '2045', 'service' => 'تجديد شهادة المنشأة', 'status' => 'معتمد', 'updated' => 'أمس'],
            ['id' => '2044', 'service' => 'حجز موعد خدمة', 'status' => 'قيد المراجعة', 'updated' => 'قبل يومين'],
        ] : [
            ['id' => '2048', 'service' => 'Renew a business licence', 'status' => 'In review', 'updated' => '10 minutes ago'],
            ['id' => '2047', 'service' => 'Issue an activity permit', 'status' => 'Approved', 'updated' => '1 hour ago'],
            ['id' => '2046', 'service' => 'Update the national address', 'status' => 'Awaiting documents', 'updated' => 'Yesterday'],
            ['id' => '2045', 'service' => 'Renew an establishment certificate', 'status' => 'Approved', 'updated' => 'Yesterday'],
            ['id' => '2044', 'service' => 'Book a service appointment', 'status' => 'In review', 'updated' => 'Two days ago'],
        ];
    }

    /** @return list<Stat> */
    public static function stats(bool $ar): array
    {
        return [
            Stat::make($ar ? 'الطلبات الجديدة' : 'New requests', $ar ? '١٢٨' : '128')->icon('heroicon-o-inbox')->description($ar ? '١٢٪ منذ الشهر الماضي' : '12% from last month')->descriptionIcon('heroicon-m-arrow-trending-up')->color('success'),
            Stat::make($ar ? 'المعاملات المعتمدة' : 'Approved requests', $ar ? '٩٦' : '96')->icon('heroicon-o-check-circle')->description($ar ? '٨٪ منذ الشهر الماضي' : '8% from last month')->descriptionIcon('heroicon-m-arrow-trending-up')->color('success'),
            Stat::make($ar ? 'متوسط المعالجة' : 'Average processing', $ar ? '٣ أيام' : '3 days')->icon('heroicon-o-clock')->description($ar ? 'أسرع من الأسبوع الماضي' : 'Faster than last week')->descriptionIcon('heroicon-m-arrow-trending-up')->color('info'),
        ];
    }
}
