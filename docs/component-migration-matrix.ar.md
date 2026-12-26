<div dir="rtl" lang="ar">

# مصفوفة ترحيل المكوّنات

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [تقرير التحقّق](migration-progress.ar.md) / [English](component-migration-matrix.md)

افتح الفئة للاطّلاع على صنف PHP، وصنفه الأساسي في Filament، وأمثلة التشغيل، ونتائج المقارنة البصرية لكل مكوّن. لتنزيل البيانات وفرزها استخدم [المصفوفة الكاملة ذات الأعمدة التسعة](component-migration-matrix.csv).

> **مشروع مجتمعي مستقل وغير رسمي**
>
> تصف النتائج أمثلة الاختبار الموجودة في هذا المستودع. لم تعتمد هيئة الحكومة الرقمية السعودية هذه الحزمة.

## ملخّص النتائج

| القياس | النتيجة |
| --- | ---: |
| أصناف PHP وواجهات Blade المخصّصة | 70 / 70 |
| المكوّنات التي تطابقت فيها كل الصور الأصلية | 68 / 70 |
| الصور المقارنة مع React الأصلي | 1380 / 1400 |
| الصور بعد تعديل التباين | 1400 / 1400 |

تضم الحزمة **24 امتدادات أصلية** و**46 مكوّنًا مخصصًا**. اجتاز كل سجل 12 فحصًا للشاشات الضيقة و12 فحصًا لتغيير الحجم وARIA. تختبر [اختبارات الفهرس](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/GalleryExampleTest.php) اللغتين العربية والإنجليزية.

## طريقة قراءة النتائج

- يحدّد **الأسلوب** أساس Filament. يخصص الامتداد عنصر تحكم أصليًا، بينما يستخدم المكوّن المخصص عنصر schema أو field كأساس.
- يصف **توافق الواجهة** تكييف Laravel. راجع [خرائط الخصائص](component-inventory.ar.md) للدوال الراجعة والمحتوى والإعدادات. قد تختلف دوال Filament الأصلية عن واجهة Blade.
- يوضح **التطابق البصري** عدد المطابقات الأصلية ثم المطابقات بعد تعديل التباين من أصل 20. تستخدم [طريقة المقارنة](migration-progress.ar.md#visual-comparison) خمسة عروض وكلتا اللغتين والوضعين، وتتحقق من تساوي الارتفاعات وفروق البكسل بعتبة 0.1.
- يبيّن **RTL والوضع الداكن** معاينات المعرض لمساري العرض. وتدل كلمة **مُعدّل** على تعديل موثّق بقياس التباين. راجع [فحوص إمكانية الوصول اليدوية](accessibility.ar.md) لبقية المراجعة.

<details>
<summary>التنقّل (8)</summary>

**[أكورديون](component-inventory.ar.md#accordion) · [`DgaAccordion`](../src/Components/DgaAccordion.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#accordion)

---

**[مسار تنقل](component-inventory.ar.md#breadcrumb) · [`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#breadcrumb)

---

**[معرض متحرك](component-inventory.ar.md#carousel) · [`DgaCarousel`](../src/Components/DgaCarousel.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#carousel)

---

**[عنصر قابل للطي](component-inventory.ar.md#collapsible) · [`DgaCollapsible`](../src/Components/DgaCollapsible.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#collapsible)

---

**[ترقيم صفحات](component-inventory.ar.md#pagination) · [`DgaPagination`](../src/Components/DgaPagination.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#pagination)

---

**[مؤشر خطوات](component-inventory.ar.md#progress-indicator) · [`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#progress-indicator)

---

**[منطقة تمرير](component-inventory.ar.md#scroll-area) · [`DgaScrollArea`](../src/Components/DgaScrollArea.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#scroll-area)

---

**[تبويبات](component-inventory.ar.md#tabs) · [`DgaTabs`](../src/Components/DgaTabs.php)**

امتداد Filament · `Tabs` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#tabs)

</details>

<details>
<summary>عرض البيانات (16)</summary>

**[نسبة الأبعاد](component-inventory.ar.md#aspect-ratio) · [`DgaAspectRatio`](../src/Components/DgaAspectRatio.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#aspect-ratio)

---

**[صورة رمزية](component-inventory.ar.md#avatar) · [`DgaAvatar`](../src/Components/DgaAvatar.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#avatar)

---

**[بطاقة](component-inventory.ar.md#card) · [`DgaCard`](../src/Components/DgaCard.php)**

امتداد Filament · `Section` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#card)

---

**[مقتطف كود](component-inventory.ar.md#code-snippet) · [`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#code-snippet)

---

**[قائمة وصف](component-inventory.ar.md#description-list) · [`DgaDescriptionList`](../src/Components/DgaDescriptionList.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#description-list)

---

**[ختم رقمي](component-inventory.ar.md#digital-stamp) · [`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#digital-stamp)

---

**[فاصل](component-inventory.ar.md#divider) · [`DgaDivider`](../src/Components/DgaDivider.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#divider)

---

**[قائمة](component-inventory.ar.md#list) · [`DgaList`](../src/Components/DgaList.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#list)

---

**[مؤشر أداء](component-inventory.ar.md#metric) · [`DgaMetric`](../src/Components/DgaMetric.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#metric)

---

**[اقتباس](component-inventory.ar.md#quote) · [`DgaQuote`](../src/Components/DgaQuote.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#quote)

---

**[الريال السعودي](component-inventory.ar.md#saudi-riyal) · [`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#saudi-riyal)

---

**[وسم الحالة](component-inventory.ar.md#status-tag) · [`DgaStatusTag`](../src/Components/DgaStatusTag.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#status-tag)

---

**[قائمة منظمة](component-inventory.ar.md#structured-list) · [`DgaStructuredList`](../src/Components/DgaStructuredList.php)**

مكوّن مخصص · `Component` · مصفوفات الصفوف وقوالب العرض

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#structured-list)

---

**[جدول](component-inventory.ar.md#table) · [`DgaTable`](../src/Components/DgaTable.php)**

مكوّن مخصص · `Component` · مصفوفات الصفوف وقوالب العرض

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#table)

---

**[وسم](component-inventory.ar.md#tag) · [`DgaTag`](../src/Components/DgaTag.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#tag)

---

**[مخطط زمني](component-inventory.ar.md#timeline) · [`DgaTimeline`](../src/Components/DgaTimeline.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#timeline)

</details>

<details>
<summary>الأزرار والإجراءات (5)</summary>

**[زر](component-inventory.ar.md#button) · [`DgaButton`](../src/Components/DgaButton.php)**

امتداد Filament · `Action` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#button)

---

**[مبدل المحتوى](component-inventory.ar.md#content-switcher) · [`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php)**

امتداد Filament · `ToggleButtons` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#content-switcher)

---

**[زر عائم](component-inventory.ar.md#floating-button) · [`DgaFloatingButton`](../src/Components/DgaFloatingButton.php)**

امتداد Filament · `Action` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#floating-button)

---

**[رابط](component-inventory.ar.md#link) · [`DgaLink`](../src/Components/DgaLink.php)**

امتداد Filament · `Action` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#link)

---

**[زر تبديل](component-inventory.ar.md#toggle) · [`DgaToggle`](../src/Components/DgaToggle.php)**

امتداد Filament · `Toggle` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#toggle)

</details>

<details>
<summary>الرسوم البيانية (1)</summary>

**[مخططات](component-inventory.ar.md#charts) · [`DgaCharts`](../src/Components/DgaCharts.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#charts)

</details>

<details>
<summary>حقول النماذج (18)</summary>

**[مربع اختيار](component-inventory.ar.md#checkbox) · [`DgaCheckbox`](../src/Components/DgaCheckbox.php)**

امتداد Filament · `Checkbox` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#checkbox)

---

**[شريحة](component-inventory.ar.md#chip) · [`DgaChip`](../src/Components/DgaChip.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#chip)

---

**[منتقي التاريخ](component-inventory.ar.md#date-picker) · [`DgaDatePicker`](../src/Components/DgaDatePicker.php)**

امتداد Filament · `DatePicker` · قيم ISO وتحرير التاريخ الأصلي

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#date-picker)

---

**[منتقي نطاق التاريخ](component-inventory.ar.md#date-range-picker) · [`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php)**

مكوّن مخصص · `Field` · قيم ISO وتحرير التاريخ الأصلي

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#date-range-picker)

---

**[قائمة منسدلة](component-inventory.ar.md#dropdown) · [`DgaDropdown`](../src/Components/DgaDropdown.php)**

امتداد Filament · `Select` · قائمة Filament الأصلية وواجهة Blade المنسدلة

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#dropdown)

---

**[مجموعة الحقل](component-inventory.ar.md#field) · [`DgaField`](../src/Components/DgaField.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#field)

---

**[رفع الملفات](component-inventory.ar.md#file-upload) · [`DgaFileUpload`](../src/Components/DgaFileUpload.php)**

امتداد Filament · `FileUpload` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#file-upload)

---

**[رمز تحقق](component-inventory.ar.md#input-otp) · [`DgaInputOTP`](../src/Components/DgaInputOTP.php)**

امتداد Filament · `OneTimeCodeInput` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#input-otp)

---

**[حقل رقمي](component-inventory.ar.md#number-input) · [`DgaNumberInput`](../src/Components/DgaNumberInput.php)**

امتداد Filament · `TextInput` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#number-input)

---

**[زر اختيار](component-inventory.ar.md#radio) · [`DgaRadio`](../src/Components/DgaRadio.php)**

امتداد Filament · `Radio` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#radio)

---

**[تقييم](component-inventory.ar.md#rating) · [`DgaRating`](../src/Components/DgaRating.php)**

مكوّن مخصص · `Field` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#rating)

---

**[مربع بحث](component-inventory.ar.md#search-box) · [`DgaSearchBox`](../src/Components/DgaSearchBox.php)**

امتداد Filament · `TextInput` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#search-box)

---

**[قائمة اختيار](component-inventory.ar.md#select) · [`DgaSelect`](../src/Components/DgaSelect.php)**

امتداد Filament · `Select` · قائمة Filament الأصلية وواجهة Blade المنسدلة

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#select)

---

**[شريط تمرير](component-inventory.ar.md#slider) · [`DgaSlider`](../src/Components/DgaSlider.php)**

امتداد Filament · `Slider` · [المحاذاة والترتيب والمسافات](commands-and-sliders.ar.md)

التطابق البصري 10 → 20 · RTL 2/2 · الوضع الداكن 2/2 · [مُعدّل](migration-progress.ar.md#visual-comparison) · [الأمثلة](examples.ar.md#slider)

---

**[مفتاح تبديل](component-inventory.ar.md#switch) · [`DgaSwitch`](../src/Components/DgaSwitch.php)**

امتداد Filament · `Toggle` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#switch)

---

**[حقل الوسوم](component-inventory.ar.md#tag-input) · [`DgaTagInput`](../src/Components/DgaTagInput.php)**

امتداد Filament · `TagsInput` · [التحقق من القيم والإرسال](notifications-and-tags.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#tag-input)

---

**[حقل نصي](component-inventory.ar.md#text-input) · [`DgaTextInput`](../src/Components/DgaTextInput.php)**

امتداد Filament · `TextInput` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#text-input)

---

**[منطقة نصية](component-inventory.ar.md#textarea) · [`DgaTextarea`](../src/Components/DgaTextarea.php)**

امتداد Filament · `Textarea` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#textarea)

</details>

<details>
<summary>النوافذ والقوائم (8)</summary>

**[لوحة أوامر](component-inventory.ar.md#command) · [`DgaCommand`](../src/Components/DgaCommand.php)**

مكوّن مخصص · `Component` · [ترتيب النتائج في المتصفح وPHP](commands-and-sliders.ar.md)

التطابق البصري 10 → 20 · RTL 2/2 · الوضع الداكن 2/2 · [مُعدّل](migration-progress.ar.md#visual-comparison) · [الأمثلة](examples.ar.md#command)

---

**[لوح جانبي](component-inventory.ar.md#drawer) · [`DgaDrawer`](../src/Components/DgaDrawer.php)**

مكوّن مخصص · `Component` · [النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#drawer)

---

**[قائمة إجراءات](component-inventory.ar.md#dropdown-menu) · [`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php)**

مكوّن مخصص · `Component` · [النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#dropdown-menu)

---

**[لوح تصفية](component-inventory.ar.md#filtration) · [`DgaFiltration`](../src/Components/DgaFiltration.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#filtration)

---

**[شريط قوائم](component-inventory.ar.md#menubar) · [`DgaMenubar`](../src/Components/DgaMenubar.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#menubar)

---

**[نافذة حوار](component-inventory.ar.md#modal) · [`DgaModal`](../src/Components/DgaModal.php)**

مكوّن مخصص · `Component` · [النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#modal)

---

**[لوح منبثق](component-inventory.ar.md#popover) · [`DgaPopover`](../src/Components/DgaPopover.php)**

مكوّن مخصص · `Component` · [النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#popover)

---

**[قائمة منزلقة](component-inventory.ar.md#slideout-menu) · [`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php)**

مكوّن مخصص · `Component` · [النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#slideout-menu)

</details>

<details>
<summary>اللغة والمظهر (1)</summary>

**[المزود](component-inventory.ar.md#dga-provider) · [`DgaProvider`](../src/Components/DgaProvider.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#dga-provider)

</details>

<details>
<summary>التنبيهات وحالات الانتظار (8)</summary>

**[حالة فارغة](component-inventory.ar.md#empty-state) · [`DgaEmptyState`](../src/Components/DgaEmptyState.php)**

امتداد Filament · `EmptyState` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#empty-state)

---

**[تنبيه مضمن](component-inventory.ar.md#inline-alert) · [`DgaInlineAlert`](../src/Components/DgaInlineAlert.php)**

امتداد Filament · `Callout` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#inline-alert)

---

**[إشعار](component-inventory.ar.md#notification) · [`DgaNotification`](../src/Components/DgaNotification.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#notification)

---

**[إشعار منبثق](component-inventory.ar.md#notification-toast) · [`DgaNotificationToast`](../src/Components/DgaNotificationToast.php)**

امتداد Filament · `Notification` · [قوائم الإشعارات الخاصة وFilament](notifications-and-tags.ar.md)

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#notification-toast)

---

**[مؤشر تقدم](component-inventory.ar.md#progress) · [`DgaProgress`](../src/Components/DgaProgress.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#progress)

---

**[هيكل تحميل](component-inventory.ar.md#skeleton) · [`DgaSkeleton`](../src/Components/DgaSkeleton.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#skeleton)

---

**[مؤشر تحميل](component-inventory.ar.md#spinner) · [`DgaSpinner`](../src/Components/DgaSpinner.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#spinner)

---

**[تلميح](component-inventory.ar.md#tooltip) · [`DgaTooltip`](../src/Components/DgaTooltip.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#tooltip)

</details>

<details>
<summary>هيكل الصفحة (5)</summary>

**[التذييل](component-inventory.ar.md#footer) · [`DgaFooter`](../src/Components/DgaFooter.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#footer)

---

**[الترويسة](component-inventory.ar.md#header) · [`DgaHeader`](../src/Components/DgaHeader.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#header)

---

**[موضع الشعار](component-inventory.ar.md#logo-placeholder) · [`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#logo-placeholder)

---

**[شريط التنقل الثانوي](component-inventory.ar.md#second-nav-header) · [`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#second-nav-header)

---

**[شريط جانبي](component-inventory.ar.md#sidebar) · [`DgaSidebar`](../src/Components/DgaSidebar.php)**

مكوّن مخصص · `Component` · واجهة متوافقة مع Filament

التطابق البصري 20 → 20 · RTL 2/2 · الوضع الداكن 2/2 · ناجح · [الأمثلة](examples.ar.md#sidebar)

</details>

## تغطية Filament الإضافية

تقع خصائص اللوحة التالية خارج عدّ المكوّنات السبعين. راجع [أنماط الحقول الأصلية](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/fields.css) و[محدّدات اللوحة](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/panel.css).

**هيكل التطبيق** — يضيف الوضع الكامل الشريط الجانبي والروابط النشطة والمجموعات والشريط العلوي وعناوين الصفحات ومشغّلات القوائم ومسارات التنقّل والتذييل. تحتاج اختبارات نطاق اللوحة وتبديل المستأجر والتنقّل المطوي وكل مسار للهواتف إلى التحقّق في التطبيق المضيف.

**النماذج** — تغطي الاختبارات أغلفة الحقول الأصلية والتركيز والتسميات وعناصر التحكّم والتحقّق والرفع والنص المنسّق والحاويات المتداخلة. تحتاج إضافات Builder وأشرطة أدوات المحرر إلى أمثلة من التطبيق المضيف.

**الجداول** — تغطي الاختبارات حاويات الجداول والعناوين والصفوف والتحديد والمرشّحات الأصلية وعمود الحالة ومرشّحه. ترث الإجراءات الجماعية والملخصات والتجميع من Filament، لذلك تحقّق منها في التطبيق المضيف.

**التخطيط** — تغطي الاختبارات الأقسام والتبويبات والمخططات المتداخلة ونوافذ الحوار والقوائم المنسدلة. تحتاج الشرائح الأصلية والشبكات المخصصة إلى مراجعة في التطبيق المضيف.

**التنبيهات** — تغطي العينات جسر إشعارات Filament ومشاهد الحالة والوسوم والإشعارات المنبثقة ومؤشرات التقدم في Blade. راجع الإعلانات المباشرة باستخدام التقنية المساعدة.

**المصادقة** — تشترك الصفحات البسيطة والنماذج والأزرار في القواعد نفسها. يستخدم تسجيل الدخول التجريبي بيانات عينة، فتحقّق من التسجيل وإعادة ضبط كلمة المرور والتحقق في التطبيق المضيف.

**لوحات المعلومات** — تغطي الأسطح والمؤشرات والرسوم SVG والحقول. تحتاج إضافات الرسوم البيانية الأصلية ومرشّحات لوحة التطبيق إلى مراجعة إضافية.

</div>
