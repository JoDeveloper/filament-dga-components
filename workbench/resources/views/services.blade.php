<x-filament-panels::page>
@include('styles')
@php
    $url=fn($key)=>url('/dga/services').'?screen='.$key;
    $service='تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة في نطاق الأمانة';
    $cities=['riyadh'=>'الرياض','jeddah'=>'جدة'];
    $departments=['أمانة منطقة الرياض','الأمانة العامة لمنطقة مكة المكرمة','مركز خدمات الأعمال'];
    $statuses=['قيد المراجعة','معتمد','بانتظار المرفقات'];
    $rows=collect(range(0,8))->map(fn($i)=>['id'=>2048-$i,'department'=>$departments[$i%3],'status'=>$statuses[$i%3],'href'=>$url('detail').'&id='.(2048-$i)]);
    $details=['رقم الطلب'=>$record,'الخدمة'=>$service,'الجهة'=>$departments[(2048-$record)%3],'المدينة'=>'الرياض'];
@endphp
<div class="library" lang="ar" dir="rtl">
    <header class="library-head">
        <div><p class="eyebrow">منصة تجريبية غير رسمية لا تتبع هيئة الحكومة الرقمية · بيانات افتراضية</p><h1>{{ $this->getTitle() }}</h1></div>
        <a href="{{ url('/dga/gallery') }}">مكتبة المكونات</a>
    </header>
    <div class="catalog">
        <aside><nav aria-label="صفحات الخدمات">
            @foreach(\Workbench\Services::PAGES as $key=>$title)
                <a wire:navigate href="{{ $url($key) }}" @if($screen===$key) aria-current="page" @endif>{{ $title }}</a>
            @endforeach
        </nav></aside>
        <article class="service-content">
            @if($message)<x-dga::inline-alert type="success" :title="$message" />@endif
            @if($screen==='dashboard')
                <div class="cards">
                    <x-dga::metric label="الطلبات الجديدة" value="١٢٨" trend="up" change="١٢٪" />
                    <x-dga::metric label="المعاملات المعتمدة" value="٩٦" />
                    <x-dga::metric label="متوسط أيام المعالجة" value="٣" />
                </div>
                <x-dga::card heading="حركة التراخيص خلال الأسبوع">
                    <x-dga::charts type="line" title="طلبات التراخيص" :categories="['الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس']"
                        :series="[['label'=>'طلبات جديدة','data'=>[8,20,19,34,47]],['label'=>'معتمدة','data'=>[6,14,18,29,31]]]"/>
                </x-dga::card>
                <x-dga::button :href="$url('create')">إنشاء طلب جديد</x-dga::button>
            @elseif($screen==='login')
                <p>أدخل أي ستة أرقام لتجربة واجهة الدخول. لا تستخدم رمز تحقق حقيقياً.</p>
                <x-dga::input-otp label="الرمز التجريبي" wire:model="reference" :length="6" required />
                <x-dga::button wire:click="submit">تسجيل الدخول</x-dga::button>
            @elseif(in_array($screen,['profile','create','wizard']))
                @if($screen==='wizard')
                    <x-dga::progress-indicator :current="$step" :items="['المستفيد','مراجعة الطلب','الإقرار']"/>
                @endif
                @if($step===1)
                    <x-dga::text-input label="اسم المستفيد" wire:model="applicant" required :error-message="$errors->first('applicant')" />
                    <x-dga::select label="مدينة المنشأة" wire:model="city" placeholder="اختر المدينة" :options="$cities" required :error-message="$errors->first('city')" />
                @elseif($step===2)
                    <x-dga::description-list :items="['المستفيد'=>$applicant,'المدينة'=>$cities[$city]??'','الخدمة'=>$service]" />
                @else
                    <x-dga::inline-alert title="إقرار بصحة البيانات">بإرسال الطلب تقر بصحة المعلومات المسجلة.</x-dga::inline-alert>
                @endif
                <div>
                    @if($step>1)<x-dga::button variant="outline" wire:click="back">السابق</x-dga::button>@endif
                    <x-dga::button wire:click="submit">{{ $screen==='profile'?'حفظ':($screen==='wizard' && $step<3?'التالي':'إرسال الطلب') }}</x-dga::button>
                </div>
            @elseif(in_array($screen,['applications','search']))
                @if($screen==='search')
                    <x-dga::search-box label="ابحث برقم الطلب أو اسم الجهة" wire:model.live.debounce.250ms="query" />
                    @php $rows=$rows->filter(fn($row)=>str_contains(implode(' ',array_slice($row,0,3)),$query)); @endphp
                @else
                    @php $rows=$rows->forPage($page,3); @endphp
                @endif
                <x-dga::table caption="طلبات التراخيص" :columns="['id'=>['label'=>'الطلب','sortable'=>true],'department'=>'الجهة','status'=>'الحالة']" :rows="$rows->values()->all()" striped contained />
                @if($screen==='applications')<x-dga::pagination :page="$page" :total-pages="3"/>@endif
            @elseif($screen==='detail')
                <x-dga::status-tag tone="info">{{ $statuses[(2048-$record)%3] }}</x-dga::status-tag>
                <x-dga::description-list :items="$details" divided />
                <p>رسوم الترخيص <x-dga::saudi-riyal :value="1250" /></p>
                <x-dga::link :href="$url('uploads')">استكمال المرفقات</x-dga::link>
            @elseif($screen==='approval')
                <x-dga::timeline :items="[['label'=>'تقديم الطلب','time'=>'09:15','status'=>'success'],['label'=>'المراجعة الفنية','time'=>'11:00','status'=>'success'],['label'=>$message?'تم الاعتماد':'بانتظار الاعتماد','status'=>$message?'success':'info']]"/>
                <x-dga::modal title="اعتماد الطلب" trigger="مراجعة القرار">
                    <p>{{ $service }}</p>
                    <x-slot:footer><x-dga::button wire:click="submit" x-on:click="$dispatch('dga-close')">تأكيد الاعتماد</x-dga::button></x-slot:footer>
                </x-dga::modal>
            @elseif($screen==='users')
                <x-dga::structured-list :columns="['name'=>'المستخدم','role'=>'الصلاحية']" :rows="[['name'=>\Workbench\ThemeSamples::accountName(true),'role'=>'مسؤول'],['name'=>'مستخدم تجريبي ٢','role'=>'مراجع']]" />
                <x-dga::switch wire:model="active" label="تفعيل حساب المراجع" />
                <x-dga::button wire:click="submit">حفظ الصلاحيات</x-dga::button>
            @elseif($screen==='settings')
                <x-dga::switch wire:model="notifications" label="إرسال إشعار عند تغير حالة الطلب" />
                <x-dga::button wire:click="submit">حفظ الإعدادات</x-dga::button>
            @elseif($screen==='notifications')
                <x-dga::notification type="success" title="تم استلام طلبك" dismissible>يمكنك متابعة الطلب رقم ٢٠٤٨ من قائمة الطلبات.</x-dga::notification>
                <x-dga::notification type="warning" title="مرفقات ناقصة">يرجى إرفاق صورة السجل التجاري خلال خمسة أيام.</x-dga::notification>
            @elseif($screen==='uploads')
                <x-dga::file-upload label="السجل التجاري" wire:model="files" multiple accept=".pdf,.png,.jpg" :error-message="$errors->first('files') ?: $errors->first('files.*')" />
                <x-dga::button wire:click="submit" wire:loading.attr="disabled">التحقق من المرفقات</x-dga::button>
            @elseif($screen==='empty')
                <x-dga::empty-state title="لا توجد طلبات حالياً" description="ابدأ بتقديم طلب الترخيص الأول لمنشأتك."/>
                <x-dga::button :href="$url('create')">إنشاء طلب</x-dga::button>
            @else
                <x-dga::inline-alert type="critical" title="٤٠٤ · الصفحة غير موجودة">تحقق من عنوان الصفحة أو ارجع إلى لوحة التحكم.</x-dga::inline-alert>
                <x-dga::link :href="$url('dashboard')">العودة إلى لوحة التحكم</x-dga::link>
            @endif
        </article>
    </div>
</div>
</x-filament-panels::page>
