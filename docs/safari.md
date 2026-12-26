# Safari and VoiceOver checks

[Documentation](README.md) / [Component guide](components.md)

> **Unofficial community project.** This package is independent of Saudi Arabia’s Digital Government Authority (DGA). It is not issued, maintained, endorsed or certified by DGA.

## What this checklist covers

On 26 December 2026, the native Safari accessibility tree on macOS was inspected for all 70 Blade samples in Arabic and English, light and dark. Each entry below gives an expected name or state, one interaction and the event or host binding to review. It is a repeatable checklist, not a claim that every interaction passed in Safari.

The skeleton is intentionally decorative. The file picker exposes one labeled action. Chip, ContentSwitcher and Toggle expose their initial pressed state before JavaScript starts. Safari may expose the Mac date system while another calendar is displayed. Each input references its selected calendar and full date.

> **Speech remains unverified.** VoiceOver started, but the session disconnected before reliable component speech could be captured. Mac permissions were left unchanged. Safari tree inspection, browser accessibility snapshots and focus checks cannot establish pronunciation, timing, rotor order or a complete VoiceOver pass. WebKit results refer to Playwright’s engine. This review does not confer WCAG or DGA certification.

## Reproduce in the workbench

1. Start the [local workbench](../CONTRIBUTING.md). Open the [English screen](http://127.0.0.1:8731/screen-reader) or [Arabic screen](http://127.0.0.1:8731/screen-reader?lang=ar) in Safari. Select a theme and a group of ten.
2. Start VoiceOver with Command–F5. Move by heading and use the VoiceOver modifier with Right Arrow. Compare names, roles, values, descriptions and disabled states in both languages.
3. Use Option–Tab and Shift–Option–Tab to check traversal when Safari’s Tab setting skips links. The timed focus walk visits one real element per nondecorative sample. Any key or pointer press stops it. The walk never synthesizes speech.
4. Repeat the individual controls. Check announcements after validation, updates and dismissal, then check focus after each overlay. Record language, theme, component, action, spoken result and any difference. Restore VoiceOver’s starting state.

## Component checklist

Follow the interaction for each component. Expand the entry for the binding or event and the Arabic version. Groups follow the Safari test page order.

<!-- catalog:start -->

### Group 1

**[Accordion](components.md#accordion)** — Expand New request with Space. Move between section headers with arrows and verify the open state.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`

افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع.

[المثال العربي](components.ar.md#accordion)

</details>

**[Aspect ratio](components.md#aspect-ratio)** — Keep the license description in reading order when the container changes width. Supply alternatives for media.

<details>
<summary>Binding and Arabic check</summary>

Slot

تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط.

[المثال العربي](components.ar.md#aspect-ratio)

</details>

**[Avatar](components.md#avatar)** — Read the initials SM and the Online image label. Supply alt text for a meaningful portrait.

<details>
<summary>Binding and Arabic check</summary>

Image and fallback

تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى.

[المثال العربي](components.ar.md#avatar)

</details>

**[Breadcrumb](components.md#breadcrumb)** — Follow License applications. New request identifies the current page.

<details>
<summary>Binding and Arabic check</summary>

`href`

اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد.

[المثال العربي](components.ar.md#breadcrumb)

</details>

**[Button](components.md#button)** — Activate Submit request once with Enter or Space. Loading must prevent a second submission.

<details>
<summary>Binding and Arabic check</summary>

`wire:click`

فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل.

[المثال العربي](components.ar.md#button)

</details>

**[Card](components.md#card)** — Read the License applications heading before its body. Keep actions independently focusable.

<details>
<summary>Binding and Arabic check</summary>

Heading and slot

اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز.

[المثال العربي](components.ar.md#card)

</details>

**[Carousel](components.md#carousel)** — Move from slide 1 of 3 to the next slide. Verify that hidden slides are skipped and autoplay can pause.

<details>
<summary>Binding and Arabic check</summary>

`dga-index-change`

انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف.

[المثال العربي](components.ar.md#carousel)

</details>

**[Charts](components.md#charts)** — Reach the License applications data table and compare 12, 8 and 18 with the plotted values.

<details>
<summary>Binding and Arabic check</summary>

`data` or `series`

راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم.

[المثال العربي](components.ar.md#charts)

</details>

**[Checkbox](components.md#checkbox)** — Toggle Receive notifications with Space. Test checked and mixed states.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل.

[المثال العربي](components.ar.md#checkbox)

</details>

**[Chip](components.md#chip)** — Press Under review and verify the pressed state changes without replacing its name.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`

اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم.

[المثال العربي](components.ar.md#chip)

</details>

### Group 2

**[Code snippet](components.md#code-snippet)** — Read code in its source order. Activate Copy code and verify feedback.

<details>
<summary>Binding and Arabic check</summary>

`dga-copy`

اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة.

[المثال العربي](components.ar.md#code-snippet)

</details>

**[Collapsible](components.md#collapsible)** — Expand Review request and collapse it again. Hidden content must leave the tab order.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي.

[المثال العربي](components.ar.md#collapsible)

</details>

**[Command](components.md#command)** — Type in Search, move among results with arrows and commit with Enter. Check the active option.

<details>
<summary>Binding and Arabic check</summary>

`dga-value-change`, `dga-select`

اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال.

[المثال العربي](components.ar.md#command)

</details>

**[Content switcher](components.md#content-switcher)** — Change City from Riyadh to Jeddah with the directional arrow. Only the selected choice is pressed.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`

غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد.

[المثال العربي](components.ar.md#content-switcher)

</details>

**[Date picker](components.md#date-picker)** — Inspect Application date and the selected calendar. Open with Alt+Down, change the calendar, then Escape back to the trigger.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`, `dga-calendar-change`

راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب.

[المثال العربي](components.ar.md#date-picker)

</details>

**[Date range picker](components.md#date-range-picker)** — Distinguish Start date from End date for Application period. Verify each full date separately.

<details>
<summary>Binding and Arabic check</summary>

`wire:model` with `from` and `to`

ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ.

[المثال العربي](components.ar.md#date-range-picker)

</details>

**[Description list](components.md#description-list)** — Read each term with its value, including City and Riyadh.

<details>
<summary>Binding and Arabic check</summary>

`items`

اقرأ كل مصطلح مع قيمته مثل المدينة والرياض.

[المثال العربي](components.ar.md#description-list)

</details>

**[DGA provider](components.md#dga-provider)** — Check that the license description inherits the chosen language, direction and theme.

<details>
<summary>Binding and Arabic check</summary>

`locale`, `dir`, `mode`

تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد.

[المثال العربي](components.ar.md#dga-provider)

</details>

**[Digital stamp](components.md#digital-stamp)** — Expand the government website verification guidance. Replace demonstration content only with valid issuer details.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر.

[المثال العربي](components.ar.md#digital-stamp)

</details>

**[Divider](components.md#divider)** — Read License applications as the separator name. Omit names for decorative lines.

<details>
<summary>Binding and Arabic check</summary>

Label or slot

تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية.

[المثال العربي](components.ar.md#divider)

</details>

### Group 3

**[Drawer](components.md#drawer)** — Open Review request. Check the drawer title, focus containment in modal mode and return on Escape.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق.

[المثال العربي](components.ar.md#drawer)

</details>

**[Dropdown](components.md#dropdown)** — Open the City combobox, select a city by keyboard and confirm its value.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة.

[المثال العربي](components.ar.md#dropdown)

</details>

**[Dropdown menu](components.md#dropdown-menu)** — Open Review request and use arrows to reach a submenu. Escape should return to the parent.

<details>
<summary>Binding and Arabic check</summary>

`dga-select`, `dga-open-change`

افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب.

[المثال العربي](components.ar.md#dropdown-menu)

</details>

**[Empty state](components.md#empty-state)** — Read No requests and the next action in order. Keep the empty message visible.

<details>
<summary>Binding and Arabic check</summary>

Title and description

اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة.

[المثال العربي](components.ar.md#empty-state)

</details>

**[Field](components.md#field)** — Focus Applicant name. Check that its label, required state and ID guidance belong to the supplied control.

<details>
<summary>Binding and Arabic check</summary>

Bind the slotted control

ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل.

[المثال العربي](components.ar.md#field)

</details>

**[File upload](components.md#file-upload)** — Activate Browse files for Attachments. Check rejection and removal feedback and focus after the last removal.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-files-added`, `dga-files-rejected`, `dga-file-remove`

فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف.

[المثال العربي](components.ar.md#file-upload)

</details>

**[Filtration](components.md#filtration)** — Open Filter, select a status, apply it and verify focus returns. Test clearing separately.

<details>
<summary>Binding and Arabic check</summary>

`dga-apply`, `dga-clear`

افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح.

[المثال العربي](components.ar.md#filtration)

</details>

**[Floating button](components.md#floating-button)** — Reach New request by keyboard. Check that the floating control does not obscure focused content.

<details>
<summary>Binding and Arabic check</summary>

`wire:click`

انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز.

[المثال العربي](components.ar.md#floating-button)

</details>

**[Footer](components.md#footer)** — Navigate to Footer links and follow the links under License applications.

<details>
<summary>Binding and Arabic check</summary>

Grouped links

انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص.

[المثال العربي](components.ar.md#footer)

</details>

**[Header](components.md#header)** — Locate Main navigation and the current item. Repeat with the compact menu at narrow widths.

<details>
<summary>Binding and Arabic check</summary>

Links and mobile menu

حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق.

[المثال العربي](components.ar.md#header)

</details>

### Group 4

**[Inline alert](components.md#inline-alert)** — Read Application saved and its description. Choose live behavior for messages inserted after an action.

<details>
<summary>Binding and Arabic check</summary>

`live`, optional `dga-dismiss`

اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء.

[المثال العربي](components.ar.md#inline-alert)

</details>

**[One-time password (OTP)](components.md#input-otp)** — Paste a complete Verification code into the single field. Check the completion event once.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-complete`

الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة.

[المثال العربي](components.ar.md#input-otp)

</details>

**[Link](components.md#link)** — Follow License applications with Enter. Keep the destination clear in the link text.

<details>
<summary>Binding and Arabic check</summary>

`href`

افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة.

[المثال العربي](components.ar.md#link)

</details>

**[List](components.md#list)** — Navigate the list of three request states and verify item boundaries.

<details>
<summary>Binding and Arabic check</summary>

`items`

تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر.

[المثال العربي](components.ar.md#list)

</details>

**[Logo placeholder](components.md#logo-placeholder)** — Confirm the temporary brand label. Replace it with an authorized logo and suitable alternative.

<details>
<summary>Binding and Arabic check</summary>

`label`

تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب.

[المثال العربي](components.ar.md#logo-placeholder)

</details>

**[Menubar](components.md#menubar)** — Move between License applications and New request with arrows. Check submenu dismissal.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`, `dga-select`

انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية.

[المثال العربي](components.ar.md#menubar)

</details>

**[Metric](components.md#metric)** — Read 1,280 and Increase 12%. Direction must remain clear without the arrow.

<details>
<summary>Binding and Arabic check</summary>

`value`, `trend`, `data`

اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم.

[المثال العربي](components.ar.md#metric)

</details>

**[Modal](components.md#modal)** — Open Review request and confirm the dialog title. Escape should close it and return to the opener.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز.

[المثال العربي](components.ar.md#modal)

</details>

**[Notification](components.md#notification)** — Read Application saved with the message. Reserve interruptive announcements for urgent changes.

<details>
<summary>Binding and Arabic check</summary>

`live`, optional `dga-dismiss`

اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط.

[المثال العربي](components.ar.md#notification)

</details>

**[Notification toast](components.md#notification-toast)** — Find the saved message and Close button. Check timing with focus inside the toast.

<details>
<summary>Binding and Arabic check</summary>

`send()` or `dispatchTo()`

راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار.

[المثال العربي](components.ar.md#notification-toast)

</details>

### Group 5

**[Number input](components.md#number-input)** — Start at 3 branches, use arrows and both step buttons, then test the minimum.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى.

[المثال العربي](components.ar.md#number-input)

</details>

**[Pagination](components.md#pagination)** — Find page 3 and use Previous and Next. Confirm the new current page after navigation.

<details>
<summary>Binding and Arabic check</summary>

`page` and `href`

حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة.

[المثال العربي](components.ar.md#pagination)

</details>

**[Popover](components.md#popover)** — Open Review request. Check that Escape dismisses the panel and returns to the trigger.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر.

[المثال العربي](components.ar.md#popover)

</details>

**[Progress](components.md#progress)** — Check that License applications has a progress value of 65 out of 100. Omit the value for unknown progress.

<details>
<summary>Binding and Arabic check</summary>

`value`, `max`

راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة.

[المثال العربي](components.ar.md#progress)

</details>

**[Progress indicator](components.md#progress-indicator)** — Read all three steps. Distinguish completed, current and upcoming steps independently of color.

<details>
<summary>Binding and Arabic check</summary>

One-based `current`

راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون.

[المثال العربي](components.ar.md#progress-indicator)

</details>

**[Quote](components.md#quote)** — Read the quotation before the attribution. Include the source when available.

<details>
<summary>Binding and Arabic check</summary>

Slot and `author`

اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره.

[المثال العربي](components.ar.md#quote)

</details>

**[Radio](components.md#radio)** — Move from Riyadh to Jeddah in the City group using arrows. Only one choice can be checked.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`

انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد.

[المثال العربي](components.ar.md#radio)

</details>

**[Rating](components.md#rating)** — Check Rate the service at 3.5 of 5 stars. Use arrows to change by half a star.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم.

[المثال العربي](components.ar.md#rating)

</details>

**[Saudi riyal](components.md#saudi-riyal)** — Read 1,250.50 with the Saudi Riyal currency name, including decimals in both directions.

<details>
<summary>Binding and Arabic check</summary>

`value` and `decimals`

راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين.

[المثال العربي](components.ar.md#saudi-riyal)

</details>

**[Scroll area](components.md#scroll-area)** — Focus the License applications region and scroll it by keyboard. Tab must leave the region.

<details>
<summary>Binding and Arabic check</summary>

Viewport content

ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة.

[المثال العربي](components.ar.md#scroll-area)

</details>

### Group 6

**[Search box](components.md#search-box)** — Enter a query in License applications. Test search and clearing with the keyboard.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-search`, `dga-clear`

أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح.

[المثال العربي](components.ar.md#search-box)

</details>

**[Secondary navigation](components.md#second-nav-header)** — Find Secondary navigation separately from the main header and check its links.

<details>
<summary>Binding and Arabic check</summary>

`items`

ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط.

[المثال العربي](components.ar.md#second-nav-header)

</details>

**[Select](components.md#select)** — Expand City and confirm Choose an option gives way to the selected value.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة.

[المثال العربي](components.ar.md#select)

</details>

**[Sidebar](components.md#sidebar)** — Locate the License applications navigation and verify its selected destination in the compact view.

<details>
<summary>Binding and Arabic check</summary>

`items` and `open`

حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج.

[المثال العربي](components.ar.md#sidebar)

</details>

**[Skeleton](components.md#skeleton)** — The placeholder is hidden from assistive technology. Put a loading status in the surrounding region when needed.

<details>
<summary>Binding and Arabic check</summary>

Conditional rendering

يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة.

[المثال العربي](components.ar.md#skeleton)

</details>

**[Slideout menu](components.md#slideout-menu)** — Activate Menu and follow a link. Verify dismissal and focus return with Escape.

<details>
<summary>Binding and Arabic check</summary>

`dga-open-change`

افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز.

[المثال العربي](components.ar.md#slideout-menu)

</details>

**[Slider](components.md#slider)** — Adjust the value 40 with arrows. Check the minimum and maximum with Home and End.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`, `dga-commit`

عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية.

[المثال العربي](components.ar.md#slider)

</details>

**[Spinner](components.md#spinner)** — Confirm a single Under review status. Hide a redundant spinner inside an already labeled busy button.

<details>
<summary>Binding and Arabic check</summary>

`label`

تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى.

[المثال العربي](components.ar.md#spinner)

</details>

**[Status tag](components.md#status-tag)** — Read Approved without depending on the green background.

<details>
<summary>Binding and Arabic check</summary>

Tone and slot

تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر.

[المثال العربي](components.ar.md#status-tag)

</details>

**[Structured list](components.md#structured-list)** — Inspect the caption, row values and column associations for License applications.

<details>
<summary>Binding and Arabic check</summary>

`rows` and `columns`

راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة.

[المثال العربي](components.ar.md#structured-list)

</details>

### Group 7

**[Switch](components.md#switch)** — Toggle Receive notifications with Space and verify its on or off state.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف.

[المثال العربي](components.ar.md#switch)

</details>

**[Table](components.md#table)** — Navigate License applications by column. Test sort direction and selection using the keyboard.

<details>
<summary>Binding and Arabic check</summary>

`dga-sort`, `dga-select`

تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح.

[المثال العربي](components.ar.md#table)

</details>

**[Tabs](components.md#tabs)** — Start on New request. Switch to Review request with arrows and verify the associated panel.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`

ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة.

[المثال العربي](components.ar.md#tabs)

</details>

**[Tag](components.md#tag)** — Read Under review. For a dismissible tag, name the close button for the specific tag.

<details>
<summary>Binding and Arabic check</summary>

Optional `dga-dismiss`

اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف.

[المثال العربي](components.ar.md#tag)

</details>

**[Tag input](components.md#tag-input)** — Inspect Riyadh and Jeddah. Add and remove a city, then check feedback and focus.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`, `dga-change`

راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز.

[المثال العربي](components.ar.md#tag-input)

</details>

**[Text input](components.md#text-input)** — Confirm Applicant name, required state and national ID guidance. Check a server validation message.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`

تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم.

[المثال العربي](components.ar.md#text-input)

</details>

**[Text area](components.md#textarea)** — Verify Request details is a required multiline control and accepts line breaks.

<details>
<summary>Binding and Arabic check</summary>

`wire:model`

تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر.

[المثال العربي](components.ar.md#textarea)

</details>

**[Timeline](components.md#timeline)** — Read each time with its event and status, including success at 09:15.

<details>
<summary>Binding and Arabic check</summary>

`items`, optional `statusLabel`

اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15.

[المثال العربي](components.ar.md#timeline)

</details>

**[Toggle](components.md#toggle)** — Press Receive notifications and verify the new pressed state. Keep the label stable.

<details>
<summary>Binding and Arabic check</summary>

`dga-change`

اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم.

[المثال العربي](components.ar.md#toggle)

</details>

**[Tooltip](components.md#tooltip)** — Focus Review request, check the description and dismiss it with Escape. Keep essential information visible.

<details>
<summary>Binding and Arabic check</summary>

Trigger and slot

ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة.

[المثال العربي](components.ar.md#tooltip)

</details>

<!-- catalog:end -->

<details>
<summary>العربية</summary>

### نطاق الفحص

فُحصت شجرة الوصول الأصلية في Safari على macOS لجميع العينات السبعين باللغتين والوضعين. تعرض القائمة التفاعل المتوقع والحدث أو حالة المضيف لكل عينة. هذا دليل قابل لإعادة التنفيذ، ولا يثبت نجاح جميع التفاعلات في Safari.

### إعادة الفحص

شغّل [المعرض المحلي](../CONTRIBUTING.md)، وافتح صفحة الاختبار العربية في Safari، ثم فعّل VoiceOver باستخدام Command–F5. تنقّل بالعناوين وبالمفتاح VoiceOver، وقارن الاسم والدور والقيمة والوصف والحالة المعطلة. استخدم Option–Tab وShift–Option–Tab، وسجّل اللغة والمظهر والمكوّن والتفاعل والنتيجة المنطوقة. بقي التحقق من نطق VoiceOver غير مكتمل لأن جلسة الجهاز انقطعت.

لا تمثل هذه النتائج اعتمادًا من هيئة الحكومة الرقمية أو شهادة WCAG.

</details>
