# Safari and VoiceOver checks · فحص سفاري وقارئ الشاشة

**Unofficial community project. The Saudi Digital Government Authority (DGA) does not issue, maintain, endorse or certify this package.**

**مشروع مستقل غير رسمي، لا يتبع هيئة الحكومة الرقمية السعودية ولم تصدره الهيئة أو تعتمده.**

## What was verified

On 26 December 2026, the native Safari accessibility tree on macOS was inspected for all 70 Blade samples in Arabic and English, light and dark. The table records representative accessible content and the follow-up interaction for each sample. It describes what to check, without claiming every interaction passed in Safari. Skeleton deliberately has no accessible child. The file picker exposes one labeled action. The controls for Chip, ContentSwitcher and Toggle now include their initial pressed state in HTML. Safari can expose the Mac's date system even when a different calendar is displayed. Each input now references its selected calendar and full date.

**Speech remains unverified.** VoiceOver started, but the session disconnected before reliable component speech could be captured. The Mac's permissions were left unchanged. Native Safari tree inspection, simulated browser accessibility snapshots and automated focus checks cannot establish pronunciation, timing, rotor order or a complete VoiceOver pass. WebKit test results refer to Playwright's engine. This review does not confer WCAG or DGA certification.

شمل فحص شجرة الوصول في سفاري العينات السبعين باللغتين والوضعين. تعرض المصفوفة محتوى العينات وخطوات المراجعة. انقطع الاتصال قبل التحقق من النطق الفعلي في VoiceOver. بقيت أذونات الجهاز دون تغيير. لا تثبت نتائج الفحص الآلي صحة النطق أو ترتيب القراءة أو المطابقة الرسمية.

## Reproduce in the development workbench

1. Start the [local workbench](../CONTRIBUTING.md). Open the [Arabic](http://127.0.0.1:8731/screen-reader?lang=ar) or [English](http://127.0.0.1:8731/screen-reader?lang=en) page in Safari. Choose the theme and a group of ten.
2. Start VoiceOver with Command–F5. Navigate by heading and use the VoiceOver modifier with Right Arrow to read each example. Compare names, roles, values, descriptions and disabled states. Check both languages with the appropriate installed voices.
3. Use Option–Tab and Shift–Option–Tab to check native traversal when Safari's Tab setting skips links. For a timed pass, select a reading interval and start the focus walk. It focuses one real element in each nondecorative sample. Any key or pointer press stops it. It adds temporary negative tab indices to static content and removes them on blur. It never generates speech.
4. Repeat by hand with the individual controls. Check announcement order after validation, updates and dismissal, and recheck focus after each overlay. Record the language, appearance, component, action, spoken result and any difference. Restore VoiceOver to its starting state.

## Component checklist

| Sample | English content and interaction | المحتوى والتفاعل بالعربية | Blade event or host state |
|---|---|---|---|
| accordion | Expand New request with Space. Move between section headers with arrows and verify the open state. | افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع. | `dga-change` |
| aspect-ratio | Keep the license description in reading order when the container changes width. Supply alternatives for media. | تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط. | Slot |
| avatar | Read the initials SM and the Online image label. Supply alt text for a meaningful portrait. | تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى. | Image and fallback |
| breadcrumb | Follow License applications. New request identifies the current page. | اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد. | `href` |
| button | Activate Submit request once with Enter or Space. Loading must prevent a second submission. | فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل. | `wire:click` |
| card | Read the License applications heading before its body. Keep actions independently focusable. | اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز. | Heading and slot |
| carousel | Move from slide 1 of 3 to the next slide. Verify that hidden slides are skipped and autoplay can pause. | انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف. | `dga-index-change` |
| charts | Reach the License applications data table and compare 12, 8 and 18 with the plotted values. | راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم. | `data` or `series` |
| checkbox | Toggle Receive notifications with Space. Test checked and mixed states. | بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل. | `wire:model`, `dga-change` |
| chip | Press Under review and verify the pressed state changes without replacing its name. | اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم. | `dga-change` |
| code-snippet | Read code in its source order. Activate Copy code and verify feedback. | اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة. | `dga-copy` |
| collapsible | Expand Review request and collapse it again. Hidden content must leave the tab order. | افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي. | `dga-open-change` |
| command | Type in Search, move among results with arrows and commit with Enter. Check the active option. | اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال. | `dga-value-change`, `dga-select` |
| content-switcher | Change City from Riyadh to Jeddah with the directional arrow. Only the selected choice is pressed. | غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد. | `dga-change` |
| date-picker | Inspect Application date and the selected calendar. Open with Alt+Down, change the calendar, then Escape back to the trigger. | راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب. | `dga-change`, `dga-calendar-change` |
| date-range-picker | Distinguish Start date from End date for Application period. Verify each full date separately. | ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ. | `wire:model` with `from` and `to` |
| description-list | Read each term with its value, including City and Riyadh. | اقرأ كل مصطلح مع قيمته مثل المدينة والرياض. | `items` |
| dga-provider | Check that the license description inherits the chosen language, direction and theme. | تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد. | `locale`, `dir`, `mode` |
| digital-stamp | Expand the government website verification guidance. Replace demonstration content only with valid issuer details. | وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر. | `dga-open-change` |
| divider | Read License applications as the separator name. Omit names for decorative lines. | تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية. | Label or slot |
| drawer | Open Review request. Check the drawer title, focus containment in modal mode and return on Escape. | افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق. | `dga-open-change` |
| dropdown | Open the City combobox, select a city by keyboard and confirm its value. | افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة. | `wire:model`, `dga-change` |
| dropdown-menu | Open Review request and use arrows to reach a submenu. Escape should return to the parent. | افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب. | `dga-select`, `dga-open-change` |
| empty-state | Read No requests and the next action in order. Keep the empty message visible. | اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة. | Title and description |
| field | Focus Applicant name. Check that its label, required state and ID guidance belong to the supplied control. | ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل. | Bind the slotted control |
| file-upload | Activate Browse files for Attachments. Check rejection and removal feedback and focus after the last removal. | فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف. | `wire:model`, `dga-files-added`, `dga-files-rejected`, `dga-file-remove` |
| filtration | Open Filter, select a status, apply it and verify focus returns. Test clearing separately. | افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح. | `dga-apply`, `dga-clear` |
| floating-button | Reach New request by keyboard. Check that the floating control does not obscure focused content. | انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز. | `wire:click` |
| footer | Navigate to Footer links and follow the links under License applications. | انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص. | Grouped links |
| header | Locate Main navigation and the current item. Repeat with the compact menu at narrow widths. | حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق. | Links and mobile menu |
| inline-alert | Read Application saved and its description. Choose live behavior for messages inserted after an action. | اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء. | `live`, optional `dga-dismiss` |
| input-otp | Paste a complete Verification code into the single field. Check the completion event once. | الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة. | `wire:model`, `dga-complete` |
| link | Follow License applications with Enter. Keep the destination clear in the link text. | افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة. | `href` |
| list | Navigate the list of three request states and verify item boundaries. | تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر. | `items` |
| logo-placeholder | Confirm the temporary brand label. Replace it with an authorized logo and suitable alternative. | تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب. | `label` |
| menubar | Move between License applications and New request with arrows. Check submenu dismissal. | انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية. | `dga-change`, `dga-select` |
| metric | Read 1,280 and Increase 12%. Direction must remain clear without the arrow. | اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم. | `value`, `trend`, `data` |
| modal | Open Review request and confirm the dialog title. Escape should close it and return to the opener. | افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز. | `dga-open-change` |
| notification | Read Application saved with the message. Reserve interruptive announcements for urgent changes. | اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط. | `live`, optional `dga-dismiss` |
| notification-toast | Find the saved message and Close button. Check timing with focus inside the toast. | راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار. | `send()` or `dispatchTo()` |
| number-input | Start at 3 branches, use arrows and both step buttons, then test the minimum. | ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى. | `wire:model`, `dga-change` |
| pagination | Find page 3 and use Previous and Next. Confirm the new current page after navigation. | حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة. | `page` and `href` |
| popover | Open Review request. Check that Escape dismisses the panel and returns to the trigger. | افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر. | `dga-open-change` |
| progress | Check that License applications has a progress value of 65 out of 100. Omit the value for unknown progress. | راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة. | `value`, `max` |
| progress-indicator | Read all three steps. Distinguish completed, current and upcoming steps independently of color. | راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون. | One-based `current` |
| quote | Read the quotation before the attribution. Include the source when available. | اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره. | Slot and `author` |
| radio | Move from Riyadh to Jeddah in the City group using arrows. Only one choice can be checked. | انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد. | `wire:model` |
| rating | Check Rate the service at 3.5 of 5 stars. Use arrows to change by half a star. | راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم. | `wire:model`, `dga-change` |
| saudi-riyal | Read 1,250.50 with the Saudi Riyal currency name, including decimals in both directions. | راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين. | `value` and `decimals` |
| scroll-area | Focus the License applications region and scroll it by keyboard. Tab must leave the region. | ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة. | Viewport content |
| search-box | Enter a query in License applications. Test search and clearing with the keyboard. | أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح. | `wire:model`, `dga-search`, `dga-clear` |
| second-nav-header | Find Secondary navigation separately from the main header and check its links. | ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط. | `items` |
| select | Expand City and confirm Choose an option gives way to the selected value. | وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة. | `wire:model`, `dga-change` |
| sidebar | Locate the License applications navigation and verify its selected destination in the compact view. | حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج. | `items` and `open` |
| skeleton | The placeholder is hidden from assistive technology. Put a loading status in the surrounding region when needed. | يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة. | Conditional rendering |
| slideout-menu | Activate Menu and follow a link. Verify dismissal and focus return with Escape. | افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز. | `dga-open-change` |
| slider | Adjust the value 40 with arrows. Check the minimum and maximum with Home and End. | عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية. | `dga-change`, `dga-commit` |
| spinner | Confirm a single Under review status. Hide a redundant spinner inside an already labeled busy button. | تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى. | `label` |
| status-tag | Read Approved without depending on the green background. | تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر. | Tone and slot |
| structured-list | Inspect the caption, row values and column associations for License applications. | راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة. | `rows` and `columns` |
| switch | Toggle Receive notifications with Space and verify its on or off state. | بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف. | `wire:model`, `dga-change` |
| table | Navigate License applications by column. Test sort direction and selection using the keyboard. | تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح. | `dga-sort`, `dga-select` |
| tabs | Start on New request. Switch to Review request with arrows and verify the associated panel. | ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة. | `dga-change` |
| tag | Read Under review. For a dismissible tag, name the close button for the specific tag. | اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف. | Optional `dga-dismiss` |
| tag-input | Inspect Riyadh and Jeddah. Add and remove a city, then check feedback and focus. | راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز. | `wire:model`, `dga-change` |
| text-input | Confirm Applicant name, required state and national ID guidance. Check a server validation message. | تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم. | `wire:model` |
| textarea | Verify Request details is a required multiline control and accepts line breaks. | تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر. | `wire:model` |
| timeline | Read each time with its event and status, including success at 09:15. | اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15. | `items`, optional `statusLabel` |
| toggle | Press Receive notifications and verify the new pressed state. Keep the label stable. | اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم. | `dga-change` |
| tooltip | Focus Review request, check the description and dismiss it with Escape. Keep essential information visible. | ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة. | Trigger and slot |
