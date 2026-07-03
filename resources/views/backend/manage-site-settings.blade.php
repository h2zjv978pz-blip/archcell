@extends('components.backend.layout')

@section('page-title', 'Site Settings')

@section('main-content')
    <div class="card" id="branding">
        <div class="card-header">
            <div class="card-title">Branding & Footer</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="settings_section" value="branding">

                @php
                    $logo            = $data['siteSettings']?->prop('logo');
                    $isExternalLogo  = $logo && \Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']);
                    $logoUrl         = $data['siteSettings']?->getImageUrl('logo') ?: asset('_common/img/logo.png');
                    $logoSize        = $data['siteSettings']?->prop('logo_size', 96);
                    $logoSizeMobile  = $data['siteSettings']?->prop('logo_size_mobile', 56);
                    $showLogoMobile  = $data['siteSettings']?->prop('show_logo_mobile', true);
                @endphp

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-control-label">Logo Image</label>
                            <p class="text-muted small mb-2">Recommended: PNG with a transparent or white background. Leave empty to use the default logo.</p>

                            <label class="form-control-label small text-uppercase text-muted">Logo Display Size (px)</label>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <input type="range" name="logo_size" id="logo-size-range" class="form-range logo-size-range flex-grow-1" min="32" max="160" step="1" value="{{ $logoSize }}">
                                <span id="logo-size-value" class="badge bg-light text-dark" style="min-width:60px;">{{ $logoSize }}px</span>
                            </div>
                            <div class="btn-group mb-3 flex-wrap" role="group">
                                <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-range" data-value="32">S (32px)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-range" data-value="40">M (40px)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-range" data-value="48">L (48px)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-range" data-value="64">XL (64px)</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-range" data-value="80">2XL (80px)</button>
                            </div>

                            <label class="form-control-label small text-uppercase text-muted">Logo File</label>
                            <div class="logo-preview-card border rounded p-2 mb-2 position-relative {{ $logo ? '' : 'd-none' }}" id="logo-preview-card" style="background-color: #f9fbfd;">
                                @if($isExternalLogo)
                                    <span class="badge bg-secondary position-absolute" style="top:6px; left:6px; z-index: 2;"><i class="fa fa-link"></i> External URL</span>
                                @endif
                                <img src="{{ $logoUrl }}" alt="Current Logo" id="logo-preview-img" style="max-height: 80px; max-width: 100%;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute" style="top:6px; right:6px; border-radius:50%; width:28px; height:28px; padding:0;" id="logo-preview-remove" title="Remove logo">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>

                            <input type="hidden" name="remove_logo" id="remove-logo-flag" value="0">

                            <div class="btn-group w-100 mb-2">
                                <label for="logo-file-input" class="btn btn-outline-success mb-0">
                                    <i class="fa fa-upload"></i> Upload from Computer
                                </label>
                                <button type="button" class="btn btn-outline-secondary" id="toggle-logo-url-btn">
                                    <i class="fa fa-link"></i> Paste Image URL
                                </button>
                            </div>
                            <input type="file" name="logo" id="logo-file-input" class="d-none" accept="image/jpeg, image/png, image/svg+xml, image/webp">

                            <div id="logo-url-wrapper" class="{{ $isExternalLogo ? '' : 'd-none' }} mb-2">
                                <input type="text" name="logo_url" id="logo-url-input" class="form-control" placeholder="https://example.com/logo.png" value="{{ $isExternalLogo ? $logo : '' }}">
                            </div>

                            @if($errors->has('logo'))
                                <span class="help-block">{{ $errors->first('logo') }}</span>
                            @endif
                        </div>

                        <div class="mobile-logo-settings border rounded p-3 mt-3">
                            <h6 class="mb-1"><i class="fa fa-mobile-alt"></i> Mobile Logo Settings</h6>
                            <p class="text-muted small mb-3">Controls how the logo appears on phone screens (under 768px wide).</p>

                            <div class="row">
                                <div class="col-md-5 mb-3">
                                    <div class="mobile-preview-mock mx-auto" style="max-width: 200px; background: #12263f; border-radius: 12px; padding: 14px; box-shadow: 0 4px 12px rgba(0,0,0,.15);">
                                        <div class="d-flex align-items-center justify-content-center" style="background: #fff; border-radius: 8px; padding: 8px; min-height: 40px;">
                                            <img src="{{ $logoUrl }}" id="mobile-logo-preview-img" alt="Mobile Logo Preview" style="height: {{ $logoSizeMobile }}px; max-width: 100%; object-fit: contain;">
                                        </div>
                                    </div>
                                    <div class="text-center text-muted small mt-1">Mobile Preview</div>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-control-label small text-uppercase text-muted">Logo Size on Mobile</label>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <input type="range" name="logo_size_mobile" id="logo-size-mobile-range" class="form-range logo-size-range flex-grow-1" min="24" max="100" step="1" value="{{ $logoSizeMobile }}">
                                        <span id="logo-size-mobile-value" class="badge bg-light text-dark" style="min-width:60px;">{{ $logoSizeMobile }}px</span>
                                    </div>
                                    <div class="btn-group mb-3 flex-wrap" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-mobile-range" data-value="28">XS (28px)</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-mobile-range" data-value="36">S (36px)</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-mobile-range" data-value="44">M (44px)</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-mobile-range" data-value="52">L (52px)</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary logo-size-preset" data-target="logo-size-mobile-range" data-value="60">XL (60px)</button>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="show_logo_mobile" id="show-logo-mobile" value="1" {{ $showLogoMobile ? 'checked' : '' }}>
                                        <label class="form-check-label" for="show-logo-mobile">Show logo on mobile</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @include('backend.partials.form.image-file', ['name' => 'favicon', 'label' => 'Favicon'])
                        @if($data['siteSettings']?->prop('favicon'))
                            <img src="{{ $data['siteSettings']->getImageUrl('favicon') }}" alt="Current Favicon" style="max-height: 40px;" class="mb-3">
                        @endif
                    </div>
                </div>

                @include('backend.partials.form.textarea', ['name' => 'footer_description', 'label' => 'Footer Description', 'row' => 4, 'useOld' => $data['siteSettings']?->prop('footer_description')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'footer_description', 'target' => 'footer_description_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @include('backend.partials.form.textarea', ['name' => 'footer_description_bn', 'label' => 'Footer Description (বাংলা)', 'row' => 4, 'useOld' => $data['siteSettings']?->prop('footer_description_bn'), 'bnField' => true])

                @include('backend.partials.form.input', ['name' => 'copyright_name', 'label' => 'Copyright Text', 'useOld' => $data['siteSettings']?->prop('copyright_name')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'copyright_name', 'target' => 'copyright_name_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @include('backend.partials.form.input', ['name' => 'copyright_name_bn', 'label' => 'Copyright Text (বাংলা)', 'useOld' => $data['siteSettings']?->prop('copyright_name_bn'), 'bnField' => true])

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="splash-screen">
        <div class="card-header">
            <div class="card-title">Opening / Splash Screen Animation</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="settings_section" value="splash">

                @php
                    $splashEnabled  = $data['siteSettings']?->prop('splash_enabled', true);
                    $splashBg       = $data['siteSettings']?->prop('splash_bg_color', '#0d1f17');
                    $splashTitleClr = $data['siteSettings']?->prop('splash_title_color', '#ffffff');
                    $splashSubClr   = $data['siteSettings']?->prop('splash_subtitle_color', '#34d399');
                    $splashFadeIn   = $data['siteSettings']?->prop('splash_fade_in_ms', 700);
                    $splashHold     = $data['siteSettings']?->prop('splash_hold_ms', 1200);
                    $splashFadeOut  = $data['siteSettings']?->prop('splash_fade_out_ms', 600);
                    $splashLogo       = $data['siteSettings']?->prop('splash_logo');
                    $isExternalSplashLogo = $splashLogo && \Illuminate\Support\Str::startsWith($splashLogo, ['http://', 'https://']);
                    $splashLogoUrl  = $splashLogo ? $data['siteSettings']->getImageUrl('splash_logo') : ($data['siteSettings']?->prop('logo') ? $data['siteSettings']->getImageUrl('logo') : asset('_common/img/logo.png'));
                    $splashLogoSize = $data['siteSettings']?->prop('splash_logo_size', 100);
                    $splashTitleFontSize = $data['siteSettings']?->prop('splash_title_font_size', 32);
                    $splashSubFontSize   = $data['siteSettings']?->prop('splash_subtitle_font_size', 14);
                @endphp

                <p class="text-muted">Shows a full-screen branded splash (logo, title, tagline) that fades in and out when the site first loads — similar to a mobile app's opening screen.</p>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="splash_enabled" id="splash-enabled" value="1" {{ $splashEnabled ? 'checked' : '' }}>
                    <label class="form-check-label" for="splash-enabled">Show opening splash screen</label>
                </div>

                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label class="form-control-label">Splash Logo</label>
                            <p class="text-muted small mb-2">Optional — leave empty to use your main site logo.</p>

                            <div class="logo-preview-card border rounded p-2 mb-2 position-relative {{ $splashLogo ? '' : 'd-none' }}" id="splash-logo-preview-card" style="background-color: #f9fbfd;">
                                @if($isExternalSplashLogo)
                                    <span class="badge bg-secondary position-absolute" style="top:6px; left:6px; z-index: 2;"><i class="fa fa-link"></i> External URL</span>
                                @endif
                                <img src="{{ $splashLogoUrl }}" alt="Splash Logo" id="splash-logo-preview-img" style="max-height: 80px; max-width: 100%;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute" style="top:6px; right:6px; border-radius:50%; width:28px; height:28px; padding:0;" id="splash-logo-preview-remove" title="Remove splash logo">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>

                            <input type="hidden" name="remove_splash_logo" id="remove-splash-logo-flag" value="0">

                            <div class="btn-group w-100 mb-2">
                                <label for="splash-logo-file-input" class="btn btn-outline-success mb-0">
                                    <i class="fa fa-upload"></i> Upload from Computer
                                </label>
                                <button type="button" class="btn btn-outline-secondary" id="toggle-splash-logo-url-btn">
                                    <i class="fa fa-link"></i> Paste Image URL
                                </button>
                            </div>
                            <input type="file" name="splash_logo" id="splash-logo-file-input" class="d-none" accept="image/jpeg, image/png, image/svg+xml, image/webp">

                            <div id="splash-logo-url-wrapper" class="{{ $isExternalSplashLogo ? '' : 'd-none' }} mb-2">
                                <input type="text" name="splash_logo_url" id="splash-logo-url-input" class="form-control" placeholder="https://example.com/logo.png" value="{{ $isExternalSplashLogo ? $splashLogo : '' }}">
                            </div>
                        </div>

                        <label class="form-control-label small text-uppercase text-muted">Logo Size</label>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <input type="range" name="splash_logo_size" id="splash-logo-size-range" class="form-range flex-grow-1" min="40" max="400" step="2" value="{{ $splashLogoSize }}">
                            <span id="splash-logo-size-value" class="badge bg-light text-dark" style="min-width:60px;">{{ $splashLogoSize }}px</span>
                        </div>

                        @include('backend.partials.form.input', ['name' => 'splash_title', 'label' => 'Title', 'placeholder' => 'arch_CELL', 'useOld' => $data['siteSettings']?->prop('splash_title')])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'splash_title', 'target' => 'splash_title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'splash_subtitle', 'target' => 'splash_subtitle_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])

                        @include('backend.partials.form.input', ['name' => 'splash_title_bn', 'label' => 'Title (বাংলা)', 'placeholder' => 'arch_CELL', 'useOld' => $data['siteSettings']?->prop('splash_title_bn'), 'bnField' => true])

                        @include('backend.partials.form.input', ['name' => 'splash_subtitle', 'label' => 'Tagline / Subtitle', 'placeholder' => 'ARCHITECTURE & ENGINEERING', 'useOld' => $data['siteSettings']?->prop('splash_subtitle')])

                        @include('backend.partials.form.input', ['name' => 'splash_subtitle_bn', 'label' => 'Tagline / Subtitle (বাংলা)', 'placeholder' => '', 'useOld' => $data['siteSettings']?->prop('splash_subtitle_bn'), 'bnField' => true])

                        <div class="row">
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_bg_color', 'label' => 'Background Color', 'type' => 'color', 'useOld' => $splashBg, 'id' => 'splash-bg-color'])
                            </div>
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_title_color', 'label' => 'Title Color', 'type' => 'color', 'useOld' => $splashTitleClr, 'id' => 'splash-title-color'])
                            </div>
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_subtitle_color', 'label' => 'Tagline Color', 'type' => 'color', 'useOld' => $splashSubClr, 'id' => 'splash-subtitle-color'])
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                @include('backend.partials.form.input', ['name' => 'splash_title_font_size', 'label' => 'Title Font Size (px)', 'type' => 'number', 'useOld' => $splashTitleFontSize, 'id' => 'splash-title-font-size', 'attributes' => ['min' => 14, 'max' => 80, 'step' => 1]])
                            </div>
                            <div class="col-6">
                                @include('backend.partials.form.input', ['name' => 'splash_subtitle_font_size', 'label' => 'Tagline Font Size (px)', 'type' => 'number', 'useOld' => $splashSubFontSize, 'id' => 'splash-subtitle-font-size', 'attributes' => ['min' => 8, 'max' => 40, 'step' => 1]])
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_fade_in_ms', 'label' => 'Fade In (ms)', 'type' => 'number', 'useOld' => $splashFadeIn, 'id' => 'splash-fade-in', 'attributes' => ['min' => 100, 'max' => 3000, 'step' => 50]])
                            </div>
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_hold_ms', 'label' => 'Hold Duration (ms)', 'type' => 'number', 'useOld' => $splashHold, 'id' => 'splash-hold', 'attributes' => ['min' => 0, 'max' => 8000, 'step' => 100]])
                            </div>
                            <div class="col-4">
                                @include('backend.partials.form.input', ['name' => 'splash_fade_out_ms', 'label' => 'Fade Out (ms)', 'type' => 'number', 'useOld' => $splashFadeOut, 'id' => 'splash-fade-out', 'attributes' => ['min' => 100, 'max' => 3000, 'step' => 50]])
                            </div>
                        </div>
                        <p class="text-muted small">If no splash logo is uploaded, your main site logo from the Branding section above is used.</p>
                    </div>

                    <div class="col-md-5">
                        <label class="form-control-label small text-uppercase text-muted">Live Preview</label>
                        <div id="splash-preview" style="position: relative; min-height: 320px; border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 24px 12px; background-color: {{ $splashBg }};">
                            <img src="{{ $splashLogoUrl }}" id="splash-preview-logo" style="width: {{ (int) $splashLogoSize }}px; height: {{ (int) $splashLogoSize }}px; max-width: 80%; max-height: 200px; border-radius: 16px; object-fit: contain;" alt="logo">
                            <div id="splash-preview-title" style="margin-top: 16px; font-size: {{ $splashTitleFontSize }}px; font-weight: 800; color: {{ $splashTitleClr }};">{{ $data['siteSettings']?->prop('splash_title') ?: 'arch_CELL' }}</div>
                            <div id="splash-preview-subtitle" style="margin-top: 6px; font-size: {{ $splashSubFontSize }}px; font-weight: 600; letter-spacing: 4px; text-transform: uppercase; color: {{ $splashSubClr }};">{{ $data['siteSettings']?->prop('splash_subtitle') ?: '' }}</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="splash-replay-btn">
                            <i class="fa fa-play"></i> Replay Animation
                        </button>
                    </div>
                </div>

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="blog-bn-text">
        <div class="card-header">
            <div class="card-title">Bangla Article Text Size</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST">
                @csrf
                <input type="hidden" name="settings_section" value="blog_bn_text">

                @php
                    $blogBnFontSize = $data['siteSettings']?->prop('blog_bn_font_size', 16);
                @endphp

                <p class="text-muted">Controls the paragraph font size of Research & Publications articles when viewed in Bangla (বাংলা).</p>

                <label class="form-control-label small text-uppercase text-muted">Paragraph Font Size (px)</label>
                <div class="d-flex align-items-center gap-2 mb-3" style="max-width: 420px;">
                    <input type="range" name="blog_bn_font_size" id="blog-bn-font-size-range" class="form-range flex-grow-1" min="12" max="28" step="1" value="{{ $blogBnFontSize }}">
                    <span id="blog-bn-font-size-value" class="badge bg-light text-dark" style="min-width:60px;">{{ $blogBnFontSize }}px</span>
                </div>

                <div class="border rounded p-3 mb-3" style="background-color: #f9fbfd; max-width: 600px;">
                    <p id="blog-bn-font-size-preview" style="font-size: {{ $blogBnFontSize }}px; line-height: 1.9; margin: 0;">বান্দরবান বাংলাদেশের অন্যতম মনোরম ও বৈচিত্র্যময় পার্বত্য জেলা — এটি একটি প্রিভিউ লেখা।</p>
                </div>

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="seismic-dashboard">
        <div class="card-header">
            <div class="card-title">Seismic Intelligence Dashboard</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST">
                @csrf
                <input type="hidden" name="settings_section" value="seismic">

                @php
                    $seismicEnabled = $data['siteSettings']?->prop('seismic_enabled', true);
                    $seismicUrl = $data['siteSettings']?->prop('seismic_url') ?: 'https://earthquakebd23.netlify.app/';
                    $seismicHeight = $data['siteSettings']?->prop('seismic_iframe_height', 800);
                @endphp

                <p class="text-muted">
                    Adds a "Seismic Intelligence" item to the main navigation (beside Contact), linking to a page on this site
                    that embeds the live earthquake monitoring dashboard below.
                    <a href="{{ route('seismic-dashboard') }}" target="_blank">View live page <i class="fa fa-external-link-alt"></i></a>
                </p>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="seismic_enabled" id="seismic-enabled" value="1" {{ $seismicEnabled ? 'checked' : '' }}>
                    <label class="form-check-label" for="seismic-enabled">Show "Seismic Intelligence" in main navigation</label>
                </div>

                @include('backend.partials.form.input', ['name' => 'seismic_url', 'label' => 'Live Dashboard URL', 'useOld' => $seismicUrl, 'attributes' => ['placeholder' => 'https://earthquakebd23.netlify.app/']])

                @include('backend.partials.form.input', ['name' => 'seismic_label', 'label' => 'Nav Label', 'placeholder' => 'Seismic Intelligence', 'useOld' => $data['siteSettings']?->prop('seismic_label')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'seismic_label', 'target' => 'seismic_label_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @include('backend.partials.form.input', ['name' => 'seismic_label_bn', 'label' => 'Nav Label (বাংলা)', 'useOld' => $data['siteSettings']?->prop('seismic_label_bn'), 'bnField' => true])

                @include('backend.partials.form.input', ['name' => 'seismic_iframe_height', 'label' => 'Embedded Dashboard Height (px)', 'type' => 'number', 'useOld' => $seismicHeight, 'attributes' => ['min' => 400, 'max' => 2000, 'step' => 50]])

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="blog-grid-settings">
        <div class="card-header">
            <div class="card-title">Research & Publications Layout</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST">
                @csrf
                <input type="hidden" name="settings_section" value="blog_grid">

                @php
                    $blogDesktopCols = $data['siteSettings']?->prop('blog_grid_desktop_cols', 4);
                    $blogMobileCols = $data['siteSettings']?->prop('blog_grid_mobile_cols', 2);
                    $blogSearchEnabled = $data['siteSettings']?->prop('blog_search_enabled', true);
                @endphp

                <p class="text-muted">
                    Controls the column grid of the public
                    <a href="{{ route('blogs.index') }}" target="_blank">/research-and-publications</a> listing page,
                    and whether the on-page search box is shown. To reorder which articles appear first, go to
                    <a href="{{ route('backend.blogs.index') }}">Research & Publications</a> and drag rows, then press "Re-order".
                </p>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="blog_search_enabled" id="blog-search-enabled" value="1" {{ $blogSearchEnabled ? 'checked' : '' }}>
                    <label class="form-check-label" for="blog-search-enabled">Show search box on Research & Publications page</label>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        @include('backend.partials.form.select', [
                            'name' => 'blog_grid_desktop_cols',
                            'label' => 'Desktop / Tablet Columns',
                            'useKeys' => true,
                            'options' => [2 => '2 columns', 3 => '3 columns', 4 => '4 columns', 6 => '6 columns'],
                            'useOld' => $blogDesktopCols,
                        ])
                    </div>
                    <div class="col-md-6">
                        @include('backend.partials.form.select', [
                            'name' => 'blog_grid_mobile_cols',
                            'label' => 'Mobile Columns',
                            'useKeys' => true,
                            'options' => [1 => '1 column', 2 => '2 columns (gallery style)'],
                            'useOld' => $blogMobileCols,
                        ])
                    </div>
                </div>

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="projects-fab">
        <div class="card-header">
            <div class="card-title">Floating Projects Button (Mobile)</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-site-settings']) }}" method="POST">
                @csrf
                <input type="hidden" name="settings_section" value="projects_fab">

                @php
                    $fabEnabled  = $data['siteSettings']?->prop('projects_fab_enabled', true);
                    $fabIcon     = $data['siteSettings']?->prop('projects_fab_icon', 'fa-diagram-project');
                    $fabPosition = $data['siteSettings']?->prop('projects_fab_position', 'bottom-right');
                @endphp

                <p class="text-muted">Shows a floating action button (similar to the WhatsApp button) on mobile screens that links to the Projects page.</p>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="projects_fab_enabled" id="projects-fab-enabled" value="1" {{ $fabEnabled ? 'checked' : '' }}>
                    <label class="form-check-label" for="projects-fab-enabled">Show floating Projects button on mobile</label>
                </div>

                @include('backend.partials.form.input', ['name' => 'projects_fab_link', 'label' => 'Link URL', 'placeholder' => route('projects.index'), 'useOld' => $data['siteSettings']?->prop('projects_fab_link')])

                @include('backend.partials.form.select', [
                    'name' => 'projects_fab_icon',
                    'label' => 'Icon',
                    'useOld' => $fabIcon,
                    'useKeys' => true,
                    'options' => [
                        'fa-diagram-project' => 'Diagram / Projects',
                        'fa-building'        => 'Building',
                        'fa-briefcase'       => 'Briefcase',
                        'fa-folder-open'     => 'Folder',
                        'fa-layer-group'     => 'Layers',
                        'fa-drafting-compass'=> 'Drafting Compass',
                    ],
                ])

                @include('backend.partials.form.select', [
                    'name' => 'projects_fab_position',
                    'label' => 'Position on Screen',
                    'useOld' => $fabPosition,
                    'useKeys' => true,
                    'options' => [
                        'bottom-right' => 'Bottom Right',
                        'bottom-left'  => 'Bottom Left',
                        'top-right'    => 'Top Right',
                        'top-left'     => 'Top Left',
                    ],
                ])

                @include('backend.partials.form.input', ['name' => 'projects_fab_label', 'label' => 'Accessibility Label', 'placeholder' => 'View Projects', 'useOld' => $data['siteSettings']?->prop('projects_fab_label')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'projects_fab_label', 'target' => 'projects_fab_label_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @include('backend.partials.form.input', ['name' => 'projects_fab_label_bn', 'label' => 'Accessibility Label (বাংলা)', 'placeholder' => 'প্রজেক্টসমূহ দেখুন', 'useOld' => $data['siteSettings']?->prop('projects_fab_label_bn'), 'bnField' => true])

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="nav-order">
        <div class="card-header">
            <div class="card-title">Navigation Menu Order</div>
        </div>
        <div class="card-body">
            <p class="text-muted">Drag items to set the order they appear in the site's main navigation menu, then submit.</p>

            <form action="{{ route('backend.tasks', ['task' => 'save-nav-order']) }}" method="POST">
                @csrf

                <ul class="list-group draggable-container" id="nav-order-list">
                    @foreach($data['navItems'] as $key => $navItem)
                        <li class="list-group-item draggable d-flex align-items-center" draggable="true">
                            <i class="fa fa-bars text-muted mr-2" style="cursor: move;"></i>
                            {{ \App\Helpers\Utils::lingual($navItem['label']) }}
                            <input type="hidden" name="nav_order[]" value="{{ $key }}">
                        </li>
                    @endforeach
                </ul>

                @include('backend.partials.form.button', ['label' => 'Save Order'])
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    (function () {
        // Size sliders + presets
        document.querySelectorAll('input.logo-size-range').forEach(function (range) {
            const valueEl = document.getElementById(range.id === 'logo-size-range' ? 'logo-size-value' : 'logo-size-mobile-value');

            const update = function () {
                valueEl.textContent = range.value + 'px';

                if (range.id === 'logo-size-range') {
                    const img = document.getElementById('logo-preview-img');
                    if (img) img.style.height = range.value + 'px';
                } else {
                    const mImg = document.getElementById('mobile-logo-preview-img');
                    if (mImg) mImg.style.height = range.value + 'px';
                }
            };

            range.addEventListener('input', update);
        });

        document.querySelectorAll('.logo-size-preset').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = document.getElementById(btn.dataset.target);
                target.value = btn.dataset.value;
                target.dispatchEvent(new Event('input'));
            });
        });

        // Upload vs External URL toggle
        const logoFileInput = document.getElementById('logo-file-input');
        const logoUrlWrapper = document.getElementById('logo-url-wrapper');
        const logoUrlInput = document.getElementById('logo-url-input');
        const toggleUrlBtn = document.getElementById('toggle-logo-url-btn');
        const removeLogoFlag = document.getElementById('remove-logo-flag');
        const logoPreviewCard = document.getElementById('logo-preview-card');
        const logoPreviewImg = document.getElementById('logo-preview-img');
        const mobileLogoPreviewImg = document.getElementById('mobile-logo-preview-img');

        toggleUrlBtn.addEventListener('click', function () {
            logoUrlWrapper.classList.toggle('d-none');
        });

        logoFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            removeLogoFlag.value = '0';
            logoUrlInput.value = '';
            logoUrlWrapper.classList.add('d-none');

            const reader = new FileReader();
            reader.onload = function (e) {
                logoPreviewImg.src = e.target.result;
                mobileLogoPreviewImg.src = e.target.result;
                logoPreviewCard.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });

        logoUrlInput.addEventListener('input', function () {
            if (this.value) {
                removeLogoFlag.value = '0';
                logoFileInput.value = '';
                logoPreviewImg.src = this.value;
                mobileLogoPreviewImg.src = this.value;
                logoPreviewCard.classList.remove('d-none');
            }
        });

        // Remove logo
        document.getElementById('logo-preview-remove').addEventListener('click', function () {
            removeLogoFlag.value = '1';
            logoFileInput.value = '';
            logoUrlInput.value = '';
            logoPreviewCard.classList.add('d-none');
        });

        // Splash logo upload
        const splashLogoFileInput   = document.getElementById('splash-logo-file-input');
        const splashLogoUrlWrapper  = document.getElementById('splash-logo-url-wrapper');
        const splashLogoUrlInput    = document.getElementById('splash-logo-url-input');
        const toggleSplashLogoUrlBtn = document.getElementById('toggle-splash-logo-url-btn');
        const removeSplashLogoFlag  = document.getElementById('remove-splash-logo-flag');
        const splashLogoPreviewCard = document.getElementById('splash-logo-preview-card');
        const splashLogoPreviewImg  = document.getElementById('splash-logo-preview-img');

        toggleSplashLogoUrlBtn.addEventListener('click', function () {
            splashLogoUrlWrapper.classList.toggle('d-none');
        });

        splashLogoFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            removeSplashLogoFlag.value = '0';
            splashLogoUrlInput.value = '';
            splashLogoUrlWrapper.classList.add('d-none');

            const reader = new FileReader();
            reader.onload = function (e) {
                splashLogoPreviewImg.src = e.target.result;
                splashLogoPreviewCard.classList.remove('d-none');
                if (splashPreviewLogo) splashPreviewLogo.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        splashLogoUrlInput.addEventListener('input', function () {
            if (this.value) {
                removeSplashLogoFlag.value = '0';
                splashLogoFileInput.value = '';
                splashLogoPreviewImg.src = this.value;
                splashLogoPreviewCard.classList.remove('d-none');
                if (splashPreviewLogo) splashPreviewLogo.src = this.value;
            }
        });

        document.getElementById('splash-logo-preview-remove').addEventListener('click', function () {
            removeSplashLogoFlag.value = '1';
            splashLogoFileInput.value = '';
            splashLogoUrlInput.value = '';
            splashLogoPreviewCard.classList.add('d-none');
            if (splashPreviewLogo) splashPreviewLogo.src = logoPreviewImg.src;
        });

        // Splash screen live preview
        const splashPreview        = document.getElementById('splash-preview');
        const splashPreviewLogo    = document.getElementById('splash-preview-logo');
        const splashPreviewTitle   = document.getElementById('splash-preview-title');
        const splashPreviewSub     = document.getElementById('splash-preview-subtitle');
        const splashTitleInput     = document.querySelector('input[name="splash_title"]');
        const splashSubInput       = document.querySelector('input[name="splash_subtitle"]');
        const splashBgColor        = document.getElementById('splash-bg-color');
        const splashTitleColor     = document.getElementById('splash-title-color');
        const splashSubColor       = document.getElementById('splash-subtitle-color');
        const splashLogoSizeRange  = document.getElementById('splash-logo-size-range');
        const splashLogoSizeValue  = document.getElementById('splash-logo-size-value');
        const splashTitleFontSize  = document.getElementById('splash-title-font-size');
        const splashSubFontSize    = document.getElementById('splash-subtitle-font-size');

        if (splashPreview) {
            if (splashTitleInput) splashTitleInput.addEventListener('input', () => splashPreviewTitle.textContent = splashTitleInput.value || 'arch_CELL');
            if (splashSubInput) splashSubInput.addEventListener('input', () => splashPreviewSub.textContent = splashSubInput.value || '');
            if (splashBgColor) splashBgColor.addEventListener('input', () => splashPreview.style.backgroundColor = splashBgColor.value);
            if (splashTitleColor) splashTitleColor.addEventListener('input', () => splashPreviewTitle.style.color = splashTitleColor.value);
            if (splashSubColor) splashSubColor.addEventListener('input', () => splashPreviewSub.style.color = splashSubColor.value);

            if (splashLogoSizeRange) splashLogoSizeRange.addEventListener('input', function () {
                splashLogoSizeValue.textContent = this.value + 'px';
                splashPreviewLogo.style.width = this.value + 'px';
                splashPreviewLogo.style.height = this.value + 'px';
            });
            if (splashTitleFontSize) splashTitleFontSize.addEventListener('input', function () {
                splashPreviewTitle.style.fontSize = this.value + 'px';
            });
            if (splashSubFontSize) splashSubFontSize.addEventListener('input', function () {
                splashPreviewSub.style.fontSize = this.value + 'px';
            });

            document.getElementById('splash-replay-btn').addEventListener('click', function () {
                const fadeIn = document.getElementById('splash-fade-in').value || 700;
                [document.getElementById('splash-preview-logo'), splashPreviewTitle, splashPreviewSub].forEach((el, i) => {
                    el.style.animation = 'none';
                    el.style.opacity = '0';
                    void el.offsetWidth;
                    el.style.transition = `opacity ${fadeIn}ms ease, transform ${fadeIn}ms ease`;
                    el.style.transform = 'translateY(10px)';
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }, 100 + i * 150);
                });
            });
        }

        const blogBnFontSizeRange   = document.getElementById('blog-bn-font-size-range');
        const blogBnFontSizeValue   = document.getElementById('blog-bn-font-size-value');
        const blogBnFontSizePreview = document.getElementById('blog-bn-font-size-preview');
        if (blogBnFontSizeRange) blogBnFontSizeRange.addEventListener('input', function () {
            blogBnFontSizeValue.textContent = this.value + 'px';
            blogBnFontSizePreview.style.fontSize = this.value + 'px';
        });
    })();
</script>
@endsection
