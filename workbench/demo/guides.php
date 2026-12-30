<?php
// Render both languages at build time so each guide works from a local file.
$originalGuideLocale = app()->getLocale();
foreach (['en', 'ar'] as $locale) {
    app()->setLocale($locale);
    $ar = $locale === 'ar';
    $prefix = $ar ? '#ar/' : '#';
    $panel = $ar ? 'panel-theme.html#ar' : 'panel-theme.html';
    $snippet = static function (string $language, string $code) use ($ar): void { ?>
        <div class="snippet">
            <div class="panel-head">
                <span><?= icon($language === 'Shell' ? 'command-line' : 'code-bracket') ?><?= e($language) ?></span>
                <button class="tool labeled" data-copy><?= icon('clipboard-document') ?><span role="status"><?= $ar ? 'نسخ الكود' : 'Copy code' ?></span></button>
            </div>
            <pre dir="ltr" tabindex="0"><code><?= e($code) ?></code></pre>
        </div>
    <?php }; ?>
    <template id="installation-<?= $locale ?>">
        <div class="requirements">
            <strong><?= $ar ? 'المتطلبات' : 'Requirements' ?></strong>
            <span dir="ltr">PHP 8.3+</span>
            <span dir="ltr">Laravel 12 / 13</span>
            <span dir="ltr">Filament 5.12.7+</span>
            <span dir="ltr">Livewire 4.4.9+</span>
        </div>
        <p><?php if ($ar) { ?>
            إذا كنت تستخدم Laravel 12 مع PHP 8.6، فإن الإصدار v0.1.14 أصلح خطأ بدء الجلسة مع الإبقاء على مشغّل الجلسات الذي ضبطته. ويزيل الإصدار v0.1.15 تحذير إهمال <code>spl_object_hash()</code> من حاوية Laravel. <a href="https://laravel.com/docs/12.x/releases#support-policy">يدعم Laravel 12 رسميًا إصدارات PHP حتى 8.5</a>.
        <?php } else { ?>
            Using Laravel 12 with PHP 8.6? Version v0.1.14 fixed a session startup error while keeping your configured session driver. Version v0.1.15 also removes the container's <code>spl_object_hash()</code> deprecation. <a href="https://laravel.com/docs/12.x/releases#support-policy">Laravel 12 officially supports PHP through 8.5</a>.
        <?php } ?></p>
        <ol class="setup">
            <li>
                <h2><?= $ar ? 'ثبّت الحزمة' : 'Install the package' ?></h2>
                <p><?= $ar
                    ? 'نفّذ الأمرين في مجلّد مشروع Laravel. ينشر المثبّت الأنماط والسكربتات والخطوط دون الحاجة إلى npm.'
                    : 'Run both commands in your Laravel project. The installer publishes styles, scripts and fonts. You can skip npm.' ?></p>
                <?php $snippet('Shell', "composer require filament-dga/filament-dga-components\nphp artisan filament-dga:install --no-interaction"); ?>
                <p><?= $ar ? 'هل الحزمة مثبّتة لديك؟' : 'Already installed?' ?>
                    <a href="<?= $prefix ?>updates"><?= $ar ? 'اتّبع خطوات التحديث' : 'Follow the update steps' ?></a>
                </p>
            </li>
            <li>
                <h2><?= $ar ? 'سجّل الإضافة في اللوحة' : 'Register the panel plugin' ?></h2>
                <p><?php if ($ar) { ?>
                    افتح مزوّد اللوحة في مجلّد <code>app/Providers/Filament/</code>، وعادةً ما يكون اسمه <code>AdminPanelProvider.php</code>. أضف سطر الاستيراد في أعلى الملف.
                <?php } else { ?>
                    Open your panel provider in <code>app/Providers/Filament/</code>, usually <code>AdminPanelProvider.php</code>. Add this import at the top.
                <?php } ?></p>
                <?php $snippet('PHP', 'use FilamentDga\FilamentDgaPlugin;'); ?>
                <p><?php if ($ar) { ?>
                    داخل <code>panel()</code>، أضف هذا السطر قبل <code>return $panel</code>. إذا سبق لك تسجيل الإضافة، عدّل السطر الحالي.
                <?php } else { ?>
                    In <code>panel()</code>, add this line before <code>return $panel</code>. If you already registered the plugin, update that line.
                <?php } ?></p>
                <?php $snippet('PHP', '$panel->plugin(FilamentDgaPlugin::make()->full());'); ?>
            </li>
            <li>
                <h2><?= $ar ? 'افتح موردًا موجودًا' : 'Check an existing resource' ?></h2>
                <p><?php if ($ar) { ?>
                    حدّث صفحة اللوحة. ستظهر سمة DGA في القائمة الجانبية والجداول والحقول وزر الحفظ. احتفظ بأسماء مكوّنات Filament مثل <code>TextInput</code> و<code>Select</code> كما هي.
                <?php } else { ?>
                    Refresh your panel. Look for the DGA theme on the sidebar, tables, fields and Save button. Keep using Filament classes such as <code>TextInput</code> and <code>Select</code>.
                <?php } ?></p>
                <div class="guide-actions">
                    <a href="<?= $panel ?>"><?= icon('swatch') ?><?= $ar ? 'عاين اللوحة' : 'Preview the panel' ?></a>
                    <a href="<?= $prefix ?>examples"><?= icon('code-bracket') ?><?= $ar ? 'جرّب الأمثلة' : 'Try the examples' ?></a>
                    <a href="<?= $prefix ?>button"><?= icon('squares-2x2') ?><?= $ar ? 'تصفّح المكوّنات' : 'Browse components' ?></a>
                </div>
            </li>
        </ol>
        <a class="continue" href="<?= $prefix ?>plugin-modes"><?= $ar ? 'قارن أوضاع الإضافة' : 'Compare plugin modes' ?><?= icon('arrow-right') ?></a>
    </template>

    <template id="plugin-modes-<?= $locale ?>">
        <h2><?= $ar ? 'أيّ وضع يناسب لوحتك؟' : 'Which mode fits your panel?' ?></h2>
        <dl class="modes">
            <dt><code>->full()</code></dt>
            <dd><?= $ar
                ? 'احتفظ بأسماء مكوّنات Filament. تظهر قوائم الاختيار وحقول رفع الملفات والتاريخ والوقت تلقائيًا بسمة DGA مع الجداول والإجراءات والتنقّل. يمكنك أيضًا استخدام أيّ من مكوّنات DGA السبعين.'
                : 'Keep your Filament classes. Select, FileUpload and date and time fields get DGA controls automatically, alongside themed tables, actions and navigation. All 70 DGA components are available too.' ?></dd>
            <dt><code>->panelTheme()</code></dt>
            <dd><?= $ar
                ? 'طبّق السمة الكاملة على لوحة Filament ومكوّناتها الأصلية دون تحميل مكوّنات DGA الإضافية.'
                : 'Apply the same complete theme to the panel and native controls without loading the extra DGA components.' ?></dd>
            <dt><code>->theme()</code></dt>
            <dd><?= $ar
                ? 'أضف تنسيقًا أساسيًا لعناصر Filament ومكوّنات DGA مع الإبقاء على القوائم وتخطيط اللوحة.'
                : 'Add basic styling to native controls and enable DGA components. Keep your current navigation and layout.' ?></dd>
            <dt><code>->componentsOnly()</code></dt>
            <dd><?php if ($ar) { ?>
                استخدم مكوّنات DGA مع الإبقاء على مظهر Filament الحالي. هذا هو الوضع الافتراضي عند استدعاء <code>make()</code> وحدها.
            <?php } else { ?>
                Add DGA components and keep all existing Filament styles. This is the default when you call <code>make()</code> alone.
            <?php } ?></dd>
        </dl>
        <h2><?= $ar ? 'تغيير الوضع' : 'Change modes' ?></h2>
        <p><?php if ($ar) { ?>
            اتّبع <a href="<?= $prefix ?>installation">خطوات التثبيت</a>، ثم استبدل <code>->full()</code> بالوضع الذي اخترته في سطر التسجيل نفسه. يطبّق هذا المثال السمة على مكوّنات Filament الأصلية فقط.
        <?php } else { ?>
            Follow the <a href="<?= $prefix ?>installation">installation steps</a>, then replace <code>->full()</code> in the same registration. This example themes just the native panel and its controls.
        <?php } ?></p>
        <?php $snippet('PHP', '$panel->plugin(FilamentDgaPlugin::make()->panelTheme());'); ?>
        <p><?= $ar ? 'تحتفظ اللوحات الأخرى بأنماطها.' : 'Other panels keep their own styles.' ?></p>
        <a class="continue" href="<?= $prefix ?>examples"><?= $ar ? 'جرّب أمثلة Filament وBlade' : 'Try the Filament and Blade examples' ?><?= icon('arrow-right') ?></a>
    </template>

    <template id="examples-<?= $locale ?>">
        <h2><?= $ar ? 'حقول Filament في الوضع الكامل' : 'Filament fields in full mode' ?></h2>
        <p><?php if ($ar) { ?>
            فعّل <code>->full()</code> واحتفظ بأسماء حقول Filament. جرّب تغيير الحالة وتشغيل الإشعارات وإرفاق ملف. تبقى الملفات على جهازك في هذه المعاينة.
        <?php } else { ?>
            Enable <code>->full()</code> and keep your Filament field names. Try changing the status, turning on notifications and attaching a file. Files stay on your device in this preview.
        <?php } ?></p>
        <?php $draft = $ar ? 'مسودة' : 'Draft'; $live = $ar ? 'منشور' : 'Live'; ?>
        <div class="field-examples" role="group" aria-label="<?= $ar ? 'أمثلة حقول النموذج' : 'Form field examples' ?>">
            <div>
                <?= demoSample('select', $ar, ['label' => $ar ? 'الحالة' : 'Status', 'options' => ['draft' => $draft, 'live' => $live], 'defaultValue' => 'draft'])['html'] ?>
                <?= demoSample('switch', $ar, ['label' => $ar ? 'إرسال الإشعارات' : 'Send notifications'])['html'] ?>
            </div>
            <div>
                <?= demoSample('file-upload', $ar, ['label' => $ar ? 'المرفق' : 'Attachment', 'multiple' => false, 'variant' => 'dropzone'])['html'] ?>
            </div>
        </div>
        <?php $snippet('PHP', <<<'CODE'
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
CODE); ?>
        <?php $snippet('PHP', <<<CODE
Select::make('status')->options(['draft' => '$draft', 'live' => '$live'])->default('draft'),
Toggle::make('send_notifications'),
FileUpload::make('attachment'),
CODE); ?>
        <p><?php if ($ar) { ?>
            تستخدم قوائم النماذج والجداول والمرشّحات تنسيق DGA تلقائيًا. أضف <code>->native(true)</code> إلى قائمة محددة لاستخدام قائمة المتصفح فيها.
        <?php } else { ?>
            Form selects, table selects and filters use DGA dropdowns automatically. Add <code>->native(true)</code> to an individual select to use the browser menu there.
        <?php } ?></p>

        <h2><?= $ar ? 'حقول التاريخ والوقت الأصلية' : 'Filament date and time fields' ?></h2>
        <p><?php if ($ar) { ?>
            استخدم وضع <code>->full()</code> واحتفظ بحقول Filament المعتادة. اضغط على التاريخ للتبديل بين التقويمين الميلادي والهجري، أو على الوقت لضبط الساعة والدقيقة والثانية. يحفظ Filament القيم بصيغتها المعتادة.
        <?php } else { ?>
            Use <code>->full()</code> and keep your Filament fields. Click a date to switch between Gregorian and Hijri calendars. Click a time to edit hours, minutes and seconds. Filament keeps the usual storage format.
        <?php } ?></p>
        <?php $snippet('PHP', <<<'CODE'
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
CODE); ?>
        <?php $snippet('PHP', <<<'CODE'
DatePicker::make('date_of_birth'),
DateTimePicker::make('published_at'),
TimePicker::make('alarm_at'),
CODE); ?>
        <div class="picker-examples" role="group" aria-label="<?= $ar ? 'أمثلة حقول التاريخ والوقت' : 'Date and time field examples' ?>">
            <?php
            $pickerPreview = static fn (string $id, array $options, string $value, string $label): string => view('dga::partials.date-time-picker', [
                'id' => $id,
                'options' => [...$options, 'locale' => $locale],
                'value' => $value,
                'label' => $label,
            ])->render();
            ?>
            <div class="picker-example">
                <h3><?= $ar ? 'التاريخ' : 'Date' ?></h3>
                <label class="picker-example-label" for="guide-date-of-birth-<?= $locale ?>"><?= $ar ? 'تاريخ الميلاد' : 'Date of birth' ?></label>
                <?= $pickerPreview('guide-date-of-birth-'.$locale, ['hasDate' => true, 'hasTime' => false, 'hasSeconds' => true, 'closeOnSelect' => true], '2026-12-20', $ar ? 'تاريخ الميلاد' : 'Date of birth') ?>
            </div>
            <div class="picker-example">
                <h3><?= $ar ? 'التاريخ والوقت' : 'Date and time' ?></h3>
                <label class="picker-example-label" for="guide-published-at-<?= $locale ?>"><?= $ar ? 'تاريخ النشر ووقته' : 'Published at' ?></label>
                <?= $pickerPreview('guide-published-at-'.$locale, ['hasDate' => true, 'hasTime' => true, 'hasSeconds' => true, 'closeOnSelect' => false], '2026-12-20 09:30:00', $ar ? 'تاريخ النشر ووقته' : 'Published at') ?>
            </div>
            <div class="picker-example">
                <h3><?= $ar ? 'الوقت' : 'Time' ?></h3>
                <label class="picker-example-label" for="guide-alarm-at-<?= $locale ?>"><?= $ar ? 'وقت التنبيه' : 'Alarm time' ?></label>
                <?= $pickerPreview('guide-alarm-at-'.$locale, ['hasDate' => false, 'hasTime' => true, 'hasSeconds' => true, 'closeOnSelect' => false], '09:30:00', $ar ? 'وقت التنبيه' : 'Alarm time') ?>
            </div>
        </div>

        <h2><?= $ar ? 'نموذج Filament بتقويم هجري' : 'A Filament form with a Hijri calendar' ?></h2>
        <p><?php if ($ar) { ?>
            بعد <a href="<?= $prefix ?>installation">التثبيت</a> في وضع <code>->full()</code>، أضف أسطر الاستيراد في أعلى ملف المورد.
        <?php } else { ?>
            After <a href="<?= $prefix ?>installation">installing in full mode</a>, add these imports to the top of your resource.
        <?php } ?></p>
        <?php $snippet('PHP', <<<'CODE'
use Filament\Forms\Components\TextInput;
use FilamentDga\Components\DgaDatePicker;
CODE); ?>
        <p><?= $ar ? 'أضف الحقلين إلى مصفوفة مكوّنات النموذج.' : 'Add both fields to the components array in your form schema.' ?></p>
        <?php $snippet('PHP', <<<'CODE'
TextInput::make('name')->required(),
DgaDatePicker::make('start_date')->calendar('hijri'),
CODE); ?>
        <p><?php if ($ar) { ?>
            يبقى حقل الاسم من Filament وتظلّ تعبئته إلزامية. يعرض <a href="<?= $prefix ?>date-picker/hijri">منتقي التاريخ</a> التقويم الهجري ويحفظ التاريخ بصيغة <code>Y-m-d</code>.
        <?php } else { ?>
            The name is a required Filament field. The <a href="<?= $prefix ?>date-picker/hijri">date picker</a> displays a Hijri calendar and stores a <code>Y-m-d</code> date.
        <?php } ?></p>
        <h2><?= $ar ? 'صفحة Blade مستقلة' : 'A standalone Blade page' ?></h2>
        <p><?= $ar
            ? 'خارج اللوحة، أضف هذه التوجيهات مرة واحدة إلى ملف التخطيط. حمّل سكربتات DGA قبل Livewire. ستظهر شارة خضراء عند فتح الصفحة.'
            : 'Outside a panel, include the directives once in the layout. Load DGA scripts before Livewire. Open the page to see a green status tag.' ?></p>
        <?php
        $dir = $ar ? 'rtl' : 'ltr';
        $approved = $ar ? 'معتمد' : 'Approved';
        $title = $ar ? 'الطلبات' : 'Applications';
        $snippet('Blade', <<<CODE
<!doctype html>
<html lang="$locale" dir="$dir">
<head>
    <meta charset="utf-8">
    <title>$title</title>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="$locale" dir="$dir">
        <x-dga::tag variant="success-subtle">$approved</x-dga::tag>
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
</html>
CODE); ?>
        <p><a href="<?= $prefix ?>tag"><?= $ar ? 'جرّب أنماط الشارة' : 'Explore tag variants' ?></a></p>
        <a class="continue" href="<?= $prefix ?>updates"><?= $ar ? 'التحديث وحل المشكلات' : 'Updates and troubleshooting' ?><?= icon('arrow-right') ?></a>
    </template>

    <template id="updates-<?= $locale ?>">
        <h2><?= $ar ? 'حدّث الحزمة وأعد نشر الأصول عند الحاجة' : 'Update the package and republish assets when needed' ?></h2>
        <p><?= $ar
            ? 'إذا كنت تستخدم v0.1.13 أو v0.1.14، حدّث الحزمة فقط. لم تتغيّر ملفات الأصول. أصلح v0.1.14 خطأ بدء الجلسة مع الحفاظ على مشغّلها المضبوط، ويزيل v0.1.15 تحذير إهمال spl_object_hash() في Laravel 12 مع PHP 8.6.'
            : 'Already on v0.1.13 or v0.1.14? Update the package only. The assets are unchanged. v0.1.14 fixed a session startup error while preserving your configured driver. v0.1.15 fixes the spl_object_hash() deprecation in Laravel 12 with PHP 8.6.' ?></p>
        <?php $snippet('Shell', "composer update filament-dga/filament-dga-components"); ?>
        <details>
            <summary><?= $ar ? 'الترقية من إصدار محدّد أو تجريبي' : 'Upgrading from a pinned version or preview' ?></summary>
            <?php $snippet('Shell', "composer require \"filament-dga/filament-dga-components:^0.1.15\""); ?>
        </details>
        <p><?php if ($ar) { ?>
            إذا كنت تحدّث الحزمة من إصدار أقدم من v0.1.13، فشغّل <code>php artisan filament:assets</code> بعد التحديث. احفظ <code>composer.lock</code> في المستودع، ثم شغّل <code>composer install</code> عند النشر.
        <?php } else { ?>
            If upgrading from before v0.1.13, run <code>php artisan filament:assets</code> after the update. Commit <code>composer.lock</code>, then run <code>composer install</code> on deployment.
        <?php } ?></p>
        <h2><?= $ar ? 'هل ما زال المظهر كما هو؟' : 'Still seeing the old styles?' ?></h2>
        <ul>
            <li><?php if ($ar) { ?>
                تحقّق من تسجيل الإضافة في مزوّد اللوحة التي فتحتها. اختر <a href="<?= $prefix ?>plugin-modes">الوضع الكامل</a> لتطبيق السمة على الحقول والقوائم.
            <?php } else { ?>
                Check the provider for the panel you opened. Choose <a href="<?= $prefix ?>plugin-modes">full mode</a> to style both controls and navigation.
            <?php } ?></li>
            <li><?php if ($ar) { ?>
                تأكّد من نشر الأصول على الخادم، ثم أعد بناء ذاكرة الإعدادات والقوالب المؤقتة إذا كان تطبيقك يستخدمها، وحدّث المتصفّح.
            <?php } else { ?>
                Confirm the server has the latest published assets. Rebuild any configuration and view caches your app uses, then refresh the browser.
            <?php } ?></li>
            <li><?php if ($ar) { ?>
                إذا لم تظهر مكوّنات DGA في صفحة Blade مستقلة، تحقّق من <a href="<?= $prefix ?>examples">ترتيب التوجيهات</a>.
            <?php } else { ?>
                For a standalone Blade page, check the <a href="<?= $prefix ?>examples">order of the style and script directives</a>.
            <?php } ?></li>
        </ul>
        <a class="continue" href="<?= $prefix ?>button"><?= $ar ? 'تصفّح المكوّنات' : 'Browse components' ?><?= icon('arrow-right') ?></a>
    </template>
<?php }
app()->setLocale($originalGuideLocale);
?>
