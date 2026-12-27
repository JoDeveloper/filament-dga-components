<section
    class="fi-section sample-section native-editors"
    aria-labelledby="native-editors-title"
    data-page="editors"
    data-native-family="editors"
>
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="native-editors-title">
            {{ $ar ? 'الملفات والمحررات' : 'Files and editors' }}
        </h2>
        <p class="fi-section-header-description">
            {{ $ar ? 'رفع الملفات ومحررات النصوص الأصلية في Filament.' : 'Native Filament uploads and text editors.' }}
        </p>
    </div>

    <div class="fi-section-content-ctn">
        <div class="fi-section-content sample-grid">
            <div class="sample-field sample-wide" data-native="FileUpload">
                <label class="fi-fo-field-label" for="native-file-upload">
                    {{ $ar ? 'المرفقات' : 'Attachments' }}
                </label>
                <div class="fi-fo-file-upload" data-upload-root>
                    <label class="fi-fo-file-upload-input-ctn" for="native-file-upload">
                        <span class="fi-fo-file-upload-icon"><x-filament::icon icon="heroicon-o-arrow-up-tray" /></span>
                        <span class="fi-fo-file-upload-label">
                            <strong>{{ $ar ? 'اختر ملفًا' : 'Choose a file' }}</strong>
                            <span>{{ $ar ? 'أو اسحب الملف إلى هنا' : 'or drag and drop it here' }}</span>
                        </span>
                        <input
                            id="native-file-upload"
                            class="fi-fo-file-upload-input"
                            type="file"
                            accept="image/png,image/jpeg,image/gif,image/webp,audio/mpeg,audio/ogg,audio/wav,video/mp4,video/webm,.pdf,.txt"
                            multiple
                        >
                    </label>
                    <div class="fi-fo-file-upload-previews" data-upload-previews aria-live="polite"></div>
                    <p class="fi-fo-field-wrp-helper-text">{{ $ar ? 'PDF أو صورة أو وسائط محلية، بحد أقصى 10 ميغابايت.' : 'PDF, image, or local media, up to 10 MB.' }}</p>
                </div>
            </div>

            <div class="sample-field" data-native="RichEditor">
                <label class="fi-fo-field-label" for="native-rich-editor">
                    {{ $ar ? 'المحرر المنسق' : 'Rich editor' }}
                </label>
                <div class="fi-fo-rich-editor fi-input-wrp">
                    <div class="fi-fo-rich-editor-toolbar" role="toolbar" aria-label="{{ $ar ? 'تنسيق النص' : 'Text formatting' }}">
                        <button class="fi-icon-btn" type="button" data-editor-action="bold" aria-label="{{ $ar ? 'عريض' : 'Bold' }}" aria-pressed="false">
                            <x-filament::icon icon="heroicon-o-bold" />
                        </button>
                        <button class="fi-icon-btn" type="button" data-editor-action="italic" aria-label="{{ $ar ? 'مائل' : 'Italic' }}" aria-pressed="false">
                            <x-filament::icon icon="heroicon-o-italic" />
                        </button>
                        <button class="fi-icon-btn" type="button" data-editor-action="bullet" aria-label="{{ $ar ? 'قائمة نقطية' : 'Bulleted list' }}" aria-pressed="false">
                            <x-filament::icon icon="heroicon-o-list-bullet" />
                        </button>
                    </div>
                    <div id="native-rich-editor" class="fi-fo-rich-editor-content" contenteditable="true" role="textbox" aria-multiline="true" aria-label="{{ $ar ? 'محتوى المحرر المنسق' : 'Rich editor content' }}">{{ $ar ? 'ملاحظات الطلب التجريبي.' : 'Notes for the sample request.' }}</div>
                </div>
            </div>

            <div class="sample-field" data-native="MarkdownEditor">
                <label class="fi-fo-field-label" for="native-markdown-editor">
                    {{ $ar ? 'محرر Markdown' : 'Markdown editor' }}
                </label>
                <div class="fi-fo-markdown-editor">
                    <textarea id="native-markdown-editor" class="fi-input" rows="7" aria-label="{{ $ar ? 'محتوى Markdown' : 'Markdown content' }}"># {{ $ar ? 'عنوان الطلب' : 'Request title' }}

{{ $ar ? 'أضف التفاصيل هنا.' : 'Add details here.' }}</textarea>
                    <div class="fi-fo-markdown-editor-preview" data-markdown-preview hidden aria-live="polite"></div>
                </div>
                <div class="sample-actions">
                    <button class="fi-btn fi-color-gray fi-outlined" type="button" data-markdown-toggle aria-pressed="false">{{ $ar ? 'معاينة' : 'Preview' }}</button>
                </div>
            </div>

            <div class="sample-field sample-wide" data-native="CodeEditor">
                <label class="fi-fo-field-label" for="native-code-editor">
                    {{ $ar ? 'محرر الكود' : 'Code editor' }}
                </label>
                <div class="fi-fo-code-editor fi-input-wrp">
                    <div class="cm-editor" data-code-editor>
                        <div class="cm-scroller">
                            <div
                                id="native-code-editor"
                                class="cm-content"
                                contenteditable="true"
                                role="textbox"
                                aria-multiline="true"
                                aria-label="{{ $ar ? 'كود PHP' : 'PHP code' }}"
                                spellcheck="false"
                                tabindex="0"
                            >$query = Service::query()
    -&gt;where('status', 'review')
    -&gt;latest()
    -&gt;get();</div>
                        </div>
                    </div>
                </div>
                <p class="fi-fo-field-wrp-helper-text">{{ $ar ? 'المحرر يحافظ على اتجاه الكود من اليسار إلى اليمين.' : 'Code stays left-to-right inside the bilingual panel.' }}</p>
            </div>

            <div class="sample-field sample-wide" data-native="EditorStatus">
                <div class="fi-fo-field-wrp-error-list" data-editor-status role="status" aria-live="polite"></div>
            </div>
        </div>
    </div>
</section>
