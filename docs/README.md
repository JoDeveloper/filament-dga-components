# Documentation · التوثيق

[Install in English](../README.md) · [التثبيت بالعربية](../README.ar.md) · [Release notes](../CHANGELOG.md)

Start with the **[English component guide](components.en.md)**, **[الدليل العربي](components.ar.md)** or **[both languages together](components.md)**. Each of the 70 entries includes a Filament example, a Blade example, bindings and an accessibility check.

اختر الدليل العربي أو الإنجليزي، أو افتح الدليل المزدوج لمقارنة المثالين. لكل مكوّن شرح لاستخدامه، ومثالان في Filament وBlade، وطريقة الربط، وخطوة لفحص إتاحة الوصول.

> **Unofficial community project · مشروع مستقل غير رسمي**
>
> Independent of Saudi Arabia’s Digital Government Authority. لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

## Start building · ابدأ التطبيق

1. **Install and register** the [panel plugin](../README.md#register-the-panel-plugin) or set up a [standalone Blade layout](architecture.md#standalone-layout).
2. **Build a form** with a [text input](components.en.md#text-input), [city selector](components.en.md#select) and [submit button](components.en.md#button).
3. **Connect the form** to [Livewire](examples.md), then [customize the theme](design-token-mapping.md) and test both directions.

لإنشاء نموذج، ابدأ [بحقل الاسم](components.ar.md#text-input) و[اختيار المدينة](components.ar.md#select) و[زر الإرسال](components.ar.md#button). جرّب [ربط الحقول](examples.md) واضبط [الخطوط والألوان](design-token-mapping.md) ثم اختبر الاتجاهين.

## Work with components · استخدام المكوّنات

| Guide | What it covers |
| --- | --- |
| [PHP API](php-api.md) | Factories, native methods and schema composition |
| [Commands and sliders](commands-and-sliders.md) | Search ranking, range limits and thumb order |
| [Dialogs and menus](overlays.md) | Modal behavior, Escape and focus return |
| [Notifications and tags](notifications-and-tags.md) | Named queues, delivery and validation |
| [Architecture](architecture.md) | Panel modes, assets, state and trusted content |
| [Performance](performance.md) | Local measurements and production checks |

## Migrate or verify · الترحيل والتحقق

- Use the [upstream inventory](component-inventory.md) for source types and defaults. Compare the [migration matrix](component-migration-matrix.md) with the [Laravel API differences](migration-progress.md#changes-in-the-laravel-api).
- Review the [six contrast adjustments](migration-progress.md#visual-comparison) and [ten property checks](migration-progress.md#property-verification).
- Check [DGA guidance and accessibility](accessibility.md) and the [Safari and VoiceOver checklist](safari.md) before deploying. VoiceOver speech still needs manual review.

راجع [فروق التنفيذ](migration-progress.md) و[متطلبات الوصول](accessibility.md). يتطلب التحقق من نطق VoiceOver اختبارًا يدويًا في [سفاري](safari.md).

<a id="troubleshooting"></a>

## Troubleshooting · حل المشكلات

**Styles or fonts are missing.** Run `php artisan filament:assets`. Confirm that the application serves the published CSS and WOFF2 files at the URLs in the browser’s network panel.

**A menu does not open.** Load `@dgaScripts` before Alpine starts. Livewire already supplies Alpine. Check the browser console for a blocked script or a second Alpine installation.

**A selection disappears on update.** Compare the option keys with the stored value and check the field’s state path. Inspect validation errors on the host.

**Arabic text appears in an English layout.** Set the Laravel request locale, the document’s `lang` and `dir`, and any nested provider together. Check for a theme or direction override.

**بالعربية** — عند غياب التنسيق أعد نشر الأصول. إذا تعذّر فتح القوائم تحقّق من ترتيب تحميل Alpine. عند فقد اختيار بعد التحديث راجع مفاتيح الخيارات ومسار الحالة. طابق لغة التطبيق واتجاه الصفحة مع إعدادات المزوّد.

## Maintain the package · صيانة الحزمة

[Contribute and run tests](../CONTRIBUTING.md) · [Report security issues](../SECURITY.md) · [Prepare a release](release.md) · [License](../LICENSE)
