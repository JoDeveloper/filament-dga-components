<div class="fi-simple-main-ctn" data-native="Login" data-keywords="authentication sign in دخول">
    <section class="fi-simple-main fi-width-md sample-login" aria-labelledby="login-heading">
        <div class="fi-simple-header">
            <x-filament::icon icon="heroicon-o-lock-closed" />
            <h2 id="login-heading" class="fi-simple-header-heading">{{ $ar ? 'بوابة الخدمات' : 'Service portal' }}</h2>
            <p class="fi-simple-header-subheading">{{ $ar ? 'بيانات تجريبية للقراءة فقط' : 'Read-only sample account' }}</p>
        </div>
        <div class="sample-field">
            <label class="fi-fo-field-label" for="sample-email">{{ $ar ? 'البريد الإلكتروني' : 'Email address' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input id="sample-email" type="email" value="sara@example.test" readonly dir="ltr" autocomplete="off" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="Password" data-keywords="كلمة المرور">
            <label class="fi-fo-field-label" for="sample-password">{{ $ar ? 'كلمة المرور' : 'Password' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input type="password" value="sample-only" readonly id="sample-password" autocomplete="off" dir="ltr" />
                <x-slot name="suffix">
                    <button type="button" class="fi-icon-btn" id="reveal" aria-controls="sample-password"
                        aria-label="{{ $ar ? 'إظهار كلمة المرور التجريبية' : 'Show sample password' }}" aria-pressed="false">
                        <x-filament::icon icon="heroicon-m-eye" />
                        <x-filament::icon icon="heroicon-m-eye-slash" />
                    </button>
                </x-slot>
            </x-filament::input.wrapper>
        </div>
        <label class="remember"><x-filament::input.checkbox />{{ $ar ? 'تذكّرني' : 'Remember me' }}</label>
        <x-filament::button id="login-preview">{{ $ar ? 'معاينة تسجيل الدخول' : 'Preview sign-in' }}</x-filament::button>
        <p role="status" id="login-status">{{ $ar ? 'لا تُرسل هذه المعاينة أي بيانات.' : 'This preview sends no account details.' }}</p>
    </section>
</div>
