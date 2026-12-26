<div dir="rtl" lang="ar">

<a id="security-policy"></a>

# السياسة الأمنية

[English](SECURITY.md) · [التوثيق](docs/README.ar.md) · [ملاحظات الإصدار](CHANGELOG.ar.md)

أبلغ عن الثغرات بسرية. يتولى مشرفو هذه الحزمة المجتمعية المستقلة معالجة البلاغات المتعلقة بـ PHP وBlade وCSS وJavaScript. لا تتبع الحزمة هيئة الحكومة الرقمية السعودية.

<a id="report-a-vulnerability"></a>

## الإبلاغ عن ثغرة

1. افتح [صفحة أمان المستودع](https://github.com/JoDeveloper/filament-dga-components/security).
2. إذا ظهر خيار **Report a vulnerability** فاستخدم [إجراء GitHub للإبلاغ الخاص](https://docs.github.com/en/code-security/how-tos/report-and-fix-vulnerabilities/report-privately).
3. إذا لم يتوفر الخيار، افتح [طلبًا](https://github.com/JoDeveloper/filament-dga-components/issues) واطلب وسيلة تواصل خاصة مع المشرف. لا تضع تفاصيل الثغرة في الطلب.

أدرج الإصدار المتأثر واسم المكوّن والبيئة والأثر وطريقة إعادة المشكلة بأقل قدر ممكن من البيانات الاصطناعية. احذف رموز الوصول والروابط الخاصة وسجلات العملاء والمعرّفات الحكومية.

<a id="supported-versions"></a>

## الإصدارات المدعومة

تستهدف الإصلاحات أحدث إصدار تصحيحي من سلسلة `0.1.x`. راجع [إصدارات الأطر المدعومة](README.ar.md#install-in-an-existing-filament-application) و[سجل التغييرات](CHANGELOG.ar.md) قبل الإبلاغ عن المشكلة.

<a id="secure-integration"></a>

## التكامل الآمن

- تحقّق من صلاحيات الإجراءات وتحقق من القيم على الخادم. تساعد فحوص العميل على تصحيح الأخطاء للمستخدم.
- اهرب مدخلات المستخدم. احصر HTML الخام وسمات القوالب واستدعاءات JavaScript في كود التطبيق الموثوق.
- أبقِ بيئة العمل التطويرية على loopback. خزّن بيانات Composer خارج المستودع.
- راجع [تدفق البيانات والتحقق](docs/architecture.ar.md#validation-trust-and-data-flow) للملفات والروابط وعناصر التحكم التفاعلية.

</div>
