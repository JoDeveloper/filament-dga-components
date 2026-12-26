# Safari and VoiceOver checks · فحص سفاري وقارئ الشاشة

**Unofficial community project.** The Saudi Digital Government Authority (DGA) does not issue, maintain, endorse or certify this package.

**مشروع مستقل غير رسمي.** لا تتبع هيئة الحكومة الرقمية السعودية هذه الحزمة، ولم تصدرها الهيئة أو تعتمدها.

## What this checklist covers

On 26 December 2026, the native Safari accessibility tree on macOS was inspected for all 70 Blade samples in Arabic and English, light and dark. Each entry below gives an expected name or state, one interaction and the event or host binding to review. It is a repeatable checklist, not a claim that every interaction passed in Safari.

The skeleton is intentionally decorative. The file picker exposes one labeled action. Chip, ContentSwitcher and Toggle expose their initial pressed state before JavaScript starts. Safari may expose the Mac date system while another calendar is displayed. Each input references its selected calendar and full date.

> **Speech remains unverified.** VoiceOver started, but the session disconnected before reliable component speech could be captured. Mac permissions were left unchanged. Safari tree inspection, browser accessibility snapshots and focus checks cannot establish pronunciation, timing, rotor order or a complete VoiceOver pass. WebKit results refer to Playwright’s engine. This review does not confer WCAG or DGA certification.

**بالعربية** — شمل فحص شجرة الوصول في سفاري العينات السبعين باللغتين والوضعين. انقطع الاتصال قبل التحقق من النطق الفعلي في VoiceOver، وبقيت أذونات الجهاز دون تغيير. لا تثبت النتائج الآلية صحة النطق أو ترتيب القراءة أو المطابقة الرسمية.

## Reproduce in the workbench

1. Start the [local workbench](../CONTRIBUTING.md). Open the [Arabic screen](http://127.0.0.1:8731/screen-reader?lang=ar) or [English screen](http://127.0.0.1:8731/screen-reader?lang=en) in Safari. Select a theme and a group of ten.
2. Start VoiceOver with Command–F5. Move by heading and use the VoiceOver modifier with Right Arrow. Compare names, roles, values, descriptions and disabled states in both languages.
3. Use Option–Tab and Shift–Option–Tab to check traversal when Safari’s Tab setting skips links. The timed focus walk visits one real element per nondecorative sample. Any key or pointer press stops it. The walk never synthesizes speech.
4. Repeat the individual controls. Check announcements after validation, updates and dismissal, then check focus after each overlay. Record language, theme, component, action, spoken result and any difference. Restore VoiceOver’s starting state.

## Component checklist · قائمة الفحص

Expand an entry to see its expected interaction, binding or event and code link. Groups follow the Safari test page order.

افتح اسم المكوّن لعرض التفاعل المتوقع والحدث المرتبط به ورابط الشيفرة. تتطابق المجموعات مع ترتيب صفحة اختبار سفاري.

<!-- catalog:start -->

### Group 1 · المجموعة 1

<details>
<summary>Accordion · أكورديون</summary>

Expand New request with Space. Move between section headers with arrows and verify the open state.

افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع.

[English example](components.en.md#accordion) · [المثال العربي](components.ar.md#accordion) · `dga-change`

</details>

<details>
<summary>AspectRatio · نسبة الأبعاد</summary>

Keep the license description in reading order when the container changes width. Supply alternatives for media.

تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط.

[English example](components.en.md#aspect-ratio) · [المثال العربي](components.ar.md#aspect-ratio) · Slot

</details>

<details>
<summary>Avatar · صورة رمزية</summary>

Read the initials SM and the Online image label. Supply alt text for a meaningful portrait.

تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى.

[English example](components.en.md#avatar) · [المثال العربي](components.ar.md#avatar) · Image and fallback

</details>

<details>
<summary>Breadcrumb · مسار تنقل</summary>

Follow License applications. New request identifies the current page.

اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد.

[English example](components.en.md#breadcrumb) · [المثال العربي](components.ar.md#breadcrumb) · `href`

</details>

<details>
<summary>Button · زر</summary>

Activate Submit request once with Enter or Space. Loading must prevent a second submission.

فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل.

[English example](components.en.md#button) · [المثال العربي](components.ar.md#button) · `wire:click`

</details>

<details>
<summary>Card · بطاقة</summary>

Read the License applications heading before its body. Keep actions independently focusable.

اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز.

[English example](components.en.md#card) · [المثال العربي](components.ar.md#card) · Heading and slot

</details>

<details>
<summary>Carousel · معرض متحرك</summary>

Move from slide 1 of 3 to the next slide. Verify that hidden slides are skipped and autoplay can pause.

انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف.

[English example](components.en.md#carousel) · [المثال العربي](components.ar.md#carousel) · `dga-index-change`

</details>

<details>
<summary>Charts · مخططات</summary>

Reach the License applications data table and compare 12, 8 and 18 with the plotted values.

راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم.

[English example](components.en.md#charts) · [المثال العربي](components.ar.md#charts) · `data` or `series`

</details>

<details>
<summary>Checkbox · مربع اختيار</summary>

Toggle Receive notifications with Space. Test checked and mixed states.

بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل.

[English example](components.en.md#checkbox) · [المثال العربي](components.ar.md#checkbox) · `wire:model`, `dga-change`

</details>

<details>
<summary>Chip · شريحة</summary>

Press Under review and verify the pressed state changes without replacing its name.

اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم.

[English example](components.en.md#chip) · [المثال العربي](components.ar.md#chip) · `dga-change`

</details>

### Group 2 · المجموعة 2

<details>
<summary>CodeSnippet · مقتطف كود</summary>

Read code in its source order. Activate Copy code and verify feedback.

اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة.

[English example](components.en.md#code-snippet) · [المثال العربي](components.ar.md#code-snippet) · `dga-copy`

</details>

<details>
<summary>Collapsible · عنصر قابل للطي</summary>

Expand Review request and collapse it again. Hidden content must leave the tab order.

افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي.

[English example](components.en.md#collapsible) · [المثال العربي](components.ar.md#collapsible) · `dga-open-change`

</details>

<details>
<summary>Command · لوحة أوامر</summary>

Type in Search, move among results with arrows and commit with Enter. Check the active option.

اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال.

[English example](components.en.md#command) · [المثال العربي](components.ar.md#command) · `dga-value-change`, `dga-select`

</details>

<details>
<summary>ContentSwitcher · مبدل المحتوى</summary>

Change City from Riyadh to Jeddah with the directional arrow. Only the selected choice is pressed.

غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد.

[English example](components.en.md#content-switcher) · [المثال العربي](components.ar.md#content-switcher) · `dga-change`

</details>

<details>
<summary>DatePicker · منتقي التاريخ</summary>

Inspect Application date and the selected calendar. Open with Alt+Down, change the calendar, then Escape back to the trigger.

راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب.

[English example](components.en.md#date-picker) · [المثال العربي](components.ar.md#date-picker) · `dga-change`, `dga-calendar-change`

</details>

<details>
<summary>DateRangePicker · منتقي نطاق التاريخ</summary>

Distinguish Start date from End date for Application period. Verify each full date separately.

ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ.

[English example](components.en.md#date-range-picker) · [المثال العربي](components.ar.md#date-range-picker) · `wire:model` with `from` and `to`

</details>

<details>
<summary>DescriptionList · قائمة وصف</summary>

Read each term with its value, including City and Riyadh.

اقرأ كل مصطلح مع قيمته مثل المدينة والرياض.

[English example](components.en.md#description-list) · [المثال العربي](components.ar.md#description-list) · `items`

</details>

<details>
<summary>DgaProvider · المزود</summary>

Check that the license description inherits the chosen language, direction and theme.

تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد.

[English example](components.en.md#dga-provider) · [المثال العربي](components.ar.md#dga-provider) · `locale`, `dir`, `mode`

</details>

<details>
<summary>DigitalStamp · ختم رقمي</summary>

Expand the government website verification guidance. Replace demonstration content only with valid issuer details.

وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر.

[English example](components.en.md#digital-stamp) · [المثال العربي](components.ar.md#digital-stamp) · `dga-open-change`

</details>

<details>
<summary>Divider · فاصل</summary>

Read License applications as the separator name. Omit names for decorative lines.

تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية.

[English example](components.en.md#divider) · [المثال العربي](components.ar.md#divider) · Label or slot

</details>

### Group 3 · المجموعة 3

<details>
<summary>Drawer · لوح جانبي</summary>

Open Review request. Check the drawer title, focus containment in modal mode and return on Escape.

افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق.

[English example](components.en.md#drawer) · [المثال العربي](components.ar.md#drawer) · `dga-open-change`

</details>

<details>
<summary>Dropdown · قائمة منسدلة</summary>

Open the City combobox, select a city by keyboard and confirm its value.

افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة.

[English example](components.en.md#dropdown) · [المثال العربي](components.ar.md#dropdown) · `wire:model`, `dga-change`

</details>

<details>
<summary>DropdownMenu · قائمة إجراءات</summary>

Open Review request and use arrows to reach a submenu. Escape should return to the parent.

افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب.

[English example](components.en.md#dropdown-menu) · [المثال العربي](components.ar.md#dropdown-menu) · `dga-select`, `dga-open-change`

</details>

<details>
<summary>EmptyState · حالة فارغة</summary>

Read No requests and the next action in order. Keep the empty message visible.

اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة.

[English example](components.en.md#empty-state) · [المثال العربي](components.ar.md#empty-state) · Title and description

</details>

<details>
<summary>Field · مجموعة الحقل</summary>

Focus Applicant name. Check that its label, required state and ID guidance belong to the supplied control.

ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل.

[English example](components.en.md#field) · [المثال العربي](components.ar.md#field) · Bind the slotted control

</details>

<details>
<summary>FileUpload · رفع الملفات</summary>

Activate Browse files for Attachments. Check rejection and removal feedback and focus after the last removal.

فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف.

[English example](components.en.md#file-upload) · [المثال العربي](components.ar.md#file-upload) · `wire:model`, `dga-files-added`, `dga-files-rejected`, `dga-file-remove`

</details>

<details>
<summary>Filtration · لوح تصفية</summary>

Open Filter, select a status, apply it and verify focus returns. Test clearing separately.

افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح.

[English example](components.en.md#filtration) · [المثال العربي](components.ar.md#filtration) · `dga-apply`, `dga-clear`

</details>

<details>
<summary>FloatingButton · زر عائم</summary>

Reach New request by keyboard. Check that the floating control does not obscure focused content.

انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز.

[English example](components.en.md#floating-button) · [المثال العربي](components.ar.md#floating-button) · `wire:click`

</details>

<details>
<summary>Footer · التذييل</summary>

Navigate to Footer links and follow the links under License applications.

انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص.

[English example](components.en.md#footer) · [المثال العربي](components.ar.md#footer) · Grouped links

</details>

<details>
<summary>Header · الترويسة</summary>

Locate Main navigation and the current item. Repeat with the compact menu at narrow widths.

حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق.

[English example](components.en.md#header) · [المثال العربي](components.ar.md#header) · Links and mobile menu

</details>

### Group 4 · المجموعة 4

<details>
<summary>InlineAlert · تنبيه مضمن</summary>

Read Application saved and its description. Choose live behavior for messages inserted after an action.

اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء.

[English example](components.en.md#inline-alert) · [المثال العربي](components.ar.md#inline-alert) · `live`, optional `dga-dismiss`

</details>

<details>
<summary>InputOTP · رمز تحقق</summary>

Paste a complete Verification code into the single field. Check the completion event once.

الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة.

[English example](components.en.md#input-otp) · [المثال العربي](components.ar.md#input-otp) · `wire:model`, `dga-complete`

</details>

<details>
<summary>Link · رابط</summary>

Follow License applications with Enter. Keep the destination clear in the link text.

افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة.

[English example](components.en.md#link) · [المثال العربي](components.ar.md#link) · `href`

</details>

<details>
<summary>List · قائمة</summary>

Navigate the list of three request states and verify item boundaries.

تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر.

[English example](components.en.md#list) · [المثال العربي](components.ar.md#list) · `items`

</details>

<details>
<summary>LogoPlaceholder · موضع الشعار</summary>

Confirm the temporary brand label. Replace it with an authorized logo and suitable alternative.

تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب.

[English example](components.en.md#logo-placeholder) · [المثال العربي](components.ar.md#logo-placeholder) · `label`

</details>

<details>
<summary>Menubar · شريط قوائم</summary>

Move between License applications and New request with arrows. Check submenu dismissal.

انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية.

[English example](components.en.md#menubar) · [المثال العربي](components.ar.md#menubar) · `dga-change`, `dga-select`

</details>

<details>
<summary>Metric · مؤشر أداء</summary>

Read 1,280 and Increase 12%. Direction must remain clear without the arrow.

اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم.

[English example](components.en.md#metric) · [المثال العربي](components.ar.md#metric) · `value`, `trend`, `data`

</details>

<details>
<summary>Modal · نافذة حوار</summary>

Open Review request and confirm the dialog title. Escape should close it and return to the opener.

افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز.

[English example](components.en.md#modal) · [المثال العربي](components.ar.md#modal) · `dga-open-change`

</details>

<details>
<summary>Notification · إشعار</summary>

Read Application saved with the message. Reserve interruptive announcements for urgent changes.

اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط.

[English example](components.en.md#notification) · [المثال العربي](components.ar.md#notification) · `live`, optional `dga-dismiss`

</details>

<details>
<summary>NotificationToast · إشعار منبثق</summary>

Find the saved message and Close button. Check timing with focus inside the toast.

راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار.

[English example](components.en.md#notification-toast) · [المثال العربي](components.ar.md#notification-toast) · `send()` or `dispatchTo()`

</details>

### Group 5 · المجموعة 5

<details>
<summary>NumberInput · حقل رقمي</summary>

Start at 3 branches, use arrows and both step buttons, then test the minimum.

ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى.

[English example](components.en.md#number-input) · [المثال العربي](components.ar.md#number-input) · `wire:model`, `dga-change`

</details>

<details>
<summary>Pagination · ترقيم صفحات</summary>

Find page 3 and use Previous and Next. Confirm the new current page after navigation.

حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة.

[English example](components.en.md#pagination) · [المثال العربي](components.ar.md#pagination) · `page` and `href`

</details>

<details>
<summary>Popover · لوح منبثق</summary>

Open Review request. Check that Escape dismisses the panel and returns to the trigger.

افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر.

[English example](components.en.md#popover) · [المثال العربي](components.ar.md#popover) · `dga-open-change`

</details>

<details>
<summary>Progress · مؤشر تقدم</summary>

Check that License applications has a progress value of 65 out of 100. Omit the value for unknown progress.

راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة.

[English example](components.en.md#progress) · [المثال العربي](components.ar.md#progress) · `value`, `max`

</details>

<details>
<summary>ProgressIndicator · مؤشر خطوات</summary>

Read all three steps. Distinguish completed, current and upcoming steps independently of color.

راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون.

[English example](components.en.md#progress-indicator) · [المثال العربي](components.ar.md#progress-indicator) · One-based `current`

</details>

<details>
<summary>Quote · اقتباس</summary>

Read the quotation before the attribution. Include the source when available.

اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره.

[English example](components.en.md#quote) · [المثال العربي](components.ar.md#quote) · Slot and `author`

</details>

<details>
<summary>Radio · زر اختيار</summary>

Move from Riyadh to Jeddah in the City group using arrows. Only one choice can be checked.

انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد.

[English example](components.en.md#radio) · [المثال العربي](components.ar.md#radio) · `wire:model`

</details>

<details>
<summary>Rating · تقييم</summary>

Check Rate the service at 3.5 of 5 stars. Use arrows to change by half a star.

راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم.

[English example](components.en.md#rating) · [المثال العربي](components.ar.md#rating) · `wire:model`, `dga-change`

</details>

<details>
<summary>SaudiRiyal · الريال السعودي</summary>

Read 1,250.50 with the Saudi Riyal currency name, including decimals in both directions.

راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين.

[English example](components.en.md#saudi-riyal) · [المثال العربي](components.ar.md#saudi-riyal) · `value` and `decimals`

</details>

<details>
<summary>ScrollArea · منطقة تمرير</summary>

Focus the License applications region and scroll it by keyboard. Tab must leave the region.

ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة.

[English example](components.en.md#scroll-area) · [المثال العربي](components.ar.md#scroll-area) · Viewport content

</details>

### Group 6 · المجموعة 6

<details>
<summary>SearchBox · مربع بحث</summary>

Enter a query in License applications. Test search and clearing with the keyboard.

أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح.

[English example](components.en.md#search-box) · [المثال العربي](components.ar.md#search-box) · `wire:model`, `dga-search`, `dga-clear`

</details>

<details>
<summary>SecondNavHeader · شريط التنقل الثانوي</summary>

Find Secondary navigation separately from the main header and check its links.

ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط.

[English example](components.en.md#second-nav-header) · [المثال العربي](components.ar.md#second-nav-header) · `items`

</details>

<details>
<summary>Select · قائمة اختيار</summary>

Expand City and confirm Choose an option gives way to the selected value.

وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة.

[English example](components.en.md#select) · [المثال العربي](components.ar.md#select) · `wire:model`, `dga-change`

</details>

<details>
<summary>Sidebar · شريط جانبي</summary>

Locate the License applications navigation and verify its selected destination in the compact view.

حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج.

[English example](components.en.md#sidebar) · [المثال العربي](components.ar.md#sidebar) · `items` and `open`

</details>

<details>
<summary>Skeleton · هيكل تحميل</summary>

The placeholder is hidden from assistive technology. Put a loading status in the surrounding region when needed.

يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة.

[English example](components.en.md#skeleton) · [المثال العربي](components.ar.md#skeleton) · Conditional rendering

</details>

<details>
<summary>SlideoutMenu · قائمة منزلقة</summary>

Activate Menu and follow a link. Verify dismissal and focus return with Escape.

افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز.

[English example](components.en.md#slideout-menu) · [المثال العربي](components.ar.md#slideout-menu) · `dga-open-change`

</details>

<details>
<summary>Slider · شريط تمرير</summary>

Adjust the value 40 with arrows. Check the minimum and maximum with Home and End.

عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية.

[English example](components.en.md#slider) · [المثال العربي](components.ar.md#slider) · `dga-change`, `dga-commit`

</details>

<details>
<summary>Spinner · مؤشر تحميل</summary>

Confirm a single Under review status. Hide a redundant spinner inside an already labeled busy button.

تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى.

[English example](components.en.md#spinner) · [المثال العربي](components.ar.md#spinner) · `label`

</details>

<details>
<summary>StatusTag · وسم الحالة</summary>

Read Approved without depending on the green background.

تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر.

[English example](components.en.md#status-tag) · [المثال العربي](components.ar.md#status-tag) · Tone and slot

</details>

<details>
<summary>StructuredList · قائمة منظمة</summary>

Inspect the caption, row values and column associations for License applications.

راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة.

[English example](components.en.md#structured-list) · [المثال العربي](components.ar.md#structured-list) · `rows` and `columns`

</details>

### Group 7 · المجموعة 7

<details>
<summary>Switch · مفتاح تبديل</summary>

Toggle Receive notifications with Space and verify its on or off state.

بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف.

[English example](components.en.md#switch) · [المثال العربي](components.ar.md#switch) · `wire:model`, `dga-change`

</details>

<details>
<summary>Table · جدول</summary>

Navigate License applications by column. Test sort direction and selection using the keyboard.

تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح.

[English example](components.en.md#table) · [المثال العربي](components.ar.md#table) · `dga-sort`, `dga-select`

</details>

<details>
<summary>Tabs · تبويبات</summary>

Start on New request. Switch to Review request with arrows and verify the associated panel.

ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة.

[English example](components.en.md#tabs) · [المثال العربي](components.ar.md#tabs) · `dga-change`

</details>

<details>
<summary>Tag · وسم</summary>

Read Under review. For a dismissible tag, name the close button for the specific tag.

اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف.

[English example](components.en.md#tag) · [المثال العربي](components.ar.md#tag) · Optional `dga-dismiss`

</details>

<details>
<summary>TagInput · حقل الوسوم</summary>

Inspect Riyadh and Jeddah. Add and remove a city, then check feedback and focus.

راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز.

[English example](components.en.md#tag-input) · [المثال العربي](components.ar.md#tag-input) · `wire:model`, `dga-change`

</details>

<details>
<summary>TextInput · حقل نصي</summary>

Confirm Applicant name, required state and national ID guidance. Check a server validation message.

تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم.

[English example](components.en.md#text-input) · [المثال العربي](components.ar.md#text-input) · `wire:model`

</details>

<details>
<summary>Textarea · منطقة نصية</summary>

Verify Request details is a required multiline control and accepts line breaks.

تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر.

[English example](components.en.md#textarea) · [المثال العربي](components.ar.md#textarea) · `wire:model`

</details>

<details>
<summary>Timeline · مخطط زمني</summary>

Read each time with its event and status, including success at 09:15.

اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15.

[English example](components.en.md#timeline) · [المثال العربي](components.ar.md#timeline) · `items`, optional `statusLabel`

</details>

<details>
<summary>Toggle · زر تبديل</summary>

Press Receive notifications and verify the new pressed state. Keep the label stable.

اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم.

[English example](components.en.md#toggle) · [المثال العربي](components.ar.md#toggle) · `dga-change`

</details>

<details>
<summary>Tooltip · تلميح</summary>

Focus Review request, check the description and dismiss it with Escape. Keep essential information visible.

ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة.

[English example](components.en.md#tooltip) · [المثال العربي](components.ar.md#tooltip) · Trigger and slot

</details>

<!-- catalog:end -->
