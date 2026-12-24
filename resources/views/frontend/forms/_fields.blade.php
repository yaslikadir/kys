@php
    $safePrivacyUrl = function ($value) {
        $value = trim((string) $value);
        if ($value === '') return null;
        if (str_starts_with($value, '/') && !str_starts_with($value, '//') && !str_contains($value, '\\')) return $value;
        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        return filter_var($value, FILTER_VALIDATE_URL) && in_array($scheme, ['http', 'https'], true) ? $value : null;
    };
@endphp
<div class="mf-form-scope">
    @if(session('form_success'))<div class="mf-alert mf-success" role="status">{{ session('form_success') }}</div>@endif
    @if($errors->any())<div class="mf-alert mf-errors" role="alert"><strong>Formdaki alanları kontrol edip tekrar gönderin.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('public.forms.submit', $form->slug) }}" enctype="multipart/form-data">
        @csrf
        <div aria-hidden="true" style="position:fixed;top:-10000px;left:-10000px;width:1px;height:1px;overflow:hidden"><label for="mf-website">Web sitesi</label><input id="mf-website" type="text" name="_website" tabindex="-1" autocomplete="off"></div>
        @foreach(($form->fields ?? []) as $index => $field)
            @php
                $name = $field['name'] ?? 'field_'.$index;
                $type = $field['type'] ?? 'text';
                $label = $field['label'] ?? $name;
                $required = (bool) ($field['required'] ?? false);
                $options = $field['options'] ?? [];
                $oldValue = old('fields.'.$name);
                $errorKey = 'fields.'.$name;
                $privacyUrl = $safePrivacyUrl($field['consent_url'] ?? '');
            @endphp
            @if($type === 'section')
                <div class="mf-section"><h3 class="mf-section-title">{{ $label }}</h3>@if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif</div>
            @elseif($type === 'consent')
                <div class="mf-field">
                    <label class="mf-choice" for="field-{{ $name }}"><input id="field-{{ $name }}" type="checkbox" name="fields[{{ $name }}]" value="1" @checked(old($errorKey)) @required($required)><span>{{ $label }}@if($required)<span class="mf-required">*</span>@endif</span></label>
                    @if($privacyUrl)<div class="mf-help"><a href="{{ $privacyUrl }}" target="_blank" rel="noopener noreferrer">{{ $field['help_text'] ?: 'KVKK - Aydınlatma Metni' }}</a></div>@elseif(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif
                    @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @elseif($type === 'checkbox' && !empty($options))
                <fieldset class="mf-field border-0 p-0"><legend class="form-label fw-semibold">{{ $label }}@if($required)<span class="mf-required">*</span>@endif</legend>
                    @foreach($options as $optionIndex => $option)<label class="mf-choice" for="field-{{ $name }}-{{ $optionIndex }}"><input id="field-{{ $name }}-{{ $optionIndex }}" type="checkbox" name="fields[{{ $name }}][]" value="{{ $option }}" @checked(is_array($oldValue) && in_array($option, $oldValue, true))><span>{{ $option }}</span></label>@endforeach
                    @if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </fieldset>
            @elseif($type === 'radio')
                <fieldset class="mf-field border-0 p-0"><legend class="form-label fw-semibold">{{ $label }}@if($required)<span class="mf-required">*</span>@endif</legend>
                    @foreach($options as $optionIndex => $option)<label class="mf-choice" for="field-{{ $name }}-{{ $optionIndex }}"><input id="field-{{ $name }}-{{ $optionIndex }}" type="radio" name="fields[{{ $name }}]" value="{{ $option }}" @checked($oldValue === $option) @required($required && $optionIndex === 0)><span>{{ $option }}</span></label>@endforeach
                    @if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </fieldset>
            @elseif($type === 'select')
                <div class="mf-field"><label for="field-{{ $name }}">{{ $label }}@if($required)<span class="mf-required">*</span>@endif</label><select id="field-{{ $name }}" name="fields[{{ $name }}]" class="mf-input @error($errorKey) mf-invalid @enderror" @required($required)><option value="">Seçiniz</option>@foreach($options as $option)<option value="{{ $option }}" @selected($oldValue === $option)>{{ $option }}</option>@endforeach</select>@if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
            @elseif($type === 'file')
                <div class="mf-field"><label for="field-{{ $name }}">{{ $label }}@if($required)<span class="mf-required">*</span>@endif</label><input id="field-{{ $name }}" type="file" name="fields[{{ $name }}]{{ !empty($field['multiple']) ? '[]' : '' }}" class="mf-input @error($errorKey) mf-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx" @if(!empty($field['multiple'])) multiple @endif @required($required)>@if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@else<div class="mf-help">PDF, JPG, PNG, DOC, DOCX, XLS veya XLSX; dosya başına en fazla {{ number_format(config('forms.max_upload_kb', 10240)/1024, 0) }} MB.</div>@endif @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
            @else
                @php $htmlType = in_array($type, ['email','tel','date','number'], true) ? $type : 'text'; @endphp
                <div class="mf-field"><label for="field-{{ $name }}">{{ $label }}@if($required)<span class="mf-required">*</span>@endif</label>
                    @if($type === 'textarea')<textarea id="field-{{ $name }}" name="fields[{{ $name }}]" class="mf-input @error($errorKey) mf-invalid @enderror" placeholder="{{ $field['placeholder'] ?? '' }}" @required($required)>{{ $oldValue }}</textarea>
                    @else<input id="field-{{ $name }}" type="{{ $htmlType }}" name="fields[{{ $name }}]" class="mf-input @error($errorKey) mf-invalid @enderror" value="{{ $oldValue }}" placeholder="{{ $field['placeholder'] ?? '' }}" @if($type === 'number') step="any" @endif @required($required)>
                    @endif
                    @if(!empty($field['help_text']))<div class="mf-help">{{ $field['help_text'] }}</div>@endif @error($errorKey)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @endif
        @endforeach
        @if(!empty($captcha['question']))
            <div class="mf-field mf-captcha-box"><label for="captcha-answer">Güvenlik sorusu: {{ $captcha['question'] }}<span class="mf-required">*</span></label><input id="captcha-answer" name="captcha_answer" type="number" inputmode="numeric" class="mf-input @error('captcha_answer') mf-invalid @enderror" required autocomplete="off" placeholder="Cevabınızı yazın"> <div class="mf-help">Spam gönderimlerini azaltmak için kısa işlemi cevaplayın.</div>@error('captcha_answer')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        @endif
        <button type="submit" class="mf-submit">Gönder</button>
    </form>
</div>
