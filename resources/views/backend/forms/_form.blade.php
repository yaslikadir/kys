@php
    $editing = $form->exists;
    $builderFields = old('fields');
    if ($builderFields === null) {
        $builderFields = collect($form->fields ?? [])->map(function ($field) {
            $field['options_text'] = implode("\n", $field['options'] ?? []);
            return $field;
        })->values()->all();
    }
    if (!$builderFields) $builderFields = [['name'=>'adiniz','label'=>'Adınız','type'=>'text','required'=>true,'placeholder'=>'','help_text'=>'','options_text'=>'','consent_url'=>'','multiple'=>false]];
    $emailFields = collect($builderFields)->filter(fn ($field) => ($field['type'] ?? '') === 'email');
    $recipientText = old('notification_emails_text', implode("\n", $form->notification_emails ?? config('forms.default_recipients', [])));
@endphp
<div class="d-flex align-items-center justify-content-between mb-4"><div><h1 class="h3 mb-1">{{ $editing ? 'Formu Düzenle' : 'Yeni Form Oluştur' }}</h1><div class="text-muted small">Alanları ekleyin, sıralayın ve e-posta bildirimlerini ayarlayın.</div></div><a href="{{ route('forms.index') }}" class="btn btn-light">Formlara dön</a></div>
@if($errors->any())<div class="alert alert-danger"><strong>Form kaydedilemedi.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ $editing ? route('forms.update', $form) : route('forms.store') }}">
@csrf @if($editing) @method('PUT') @endif
<div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-bold">Genel bilgiler</div><div class="card-body row g-3">
<div class="col-md-6"><label class="form-label">Form adı *</label><input name="name" class="form-control" required maxlength="160" value="{{ old('name', $form->name) }}" placeholder="Örn. İletişim"><div class="form-text">Yönetim panelinde görünen ad.</div></div>
<div class="col-md-6"><label class="form-label">URL kısa adı *</label><input name="slug" class="form-control" maxlength="180" value="{{ old('slug', $form->slug) }}" placeholder="iletisim"><div class="form-text">Mevcut sabit adresler için kısa adları değiştirmeyin: iletisim, musteri-sikayeti-bildirim-formu, anket.</div></div>
<div class="col-md-6"><label class="form-label">Sayfa başlığı</label><input name="page_title" class="form-control" maxlength="255" value="{{ old('page_title', $form->page_title) }}"></div>
<div class="col-md-6"><label class="form-label">Gönderim sonrası mesaj</label><input name="success_message" class="form-control" maxlength="2000" value="{{ old('success_message', $form->success_message) }}"></div>
<div class="col-12"><label class="form-label">Form üst açıklaması</label><textarea name="description" rows="3" class="form-control">{{ old('description', $form->description) }}</textarea></div>
<div class="col-12"><div class="form-check form-switch"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="form-active" @checked(old('is_active', $form->exists ? $form->is_active : true))><label class="form-check-label" for="form-active">Form yayında</label></div></div>
</div></div>
<div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Form alanları</strong><button type="button" class="btn btn-sm btn-outline-primary" id="add-form-field"><i class="fas fa-plus me-1"></i>Alan ekle</button></div><div class="card-body"><div class="small text-muted mb-3">Alanları yukarı/aşağı taşıyarak sıralayın. Teknik ad otomatik oluşturulur; başvuru kayıtları bu adla saklanır.</div><div id="form-field-list">
@foreach($builderFields as $i => $field)
    @include('backend.forms._field-row', ['i'=>$i, 'field'=>$field])
@endforeach
</div></div></div>
<div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-bold">E-posta bildirimleri</div><div class="card-body row g-3">
<div class="col-md-6"><label class="form-label">Bildirim alıcıları</label><textarea name="notification_emails_text" rows="3" class="form-control" placeholder="ornek@akademicevre.com">{{ $recipientText }}</textarea><div class="form-text">Birden fazla adresi virgül veya yeni satırla ayırın. Boş bırakılırsa FORMS_NOTIFICATION_EMAILS ayarı kullanılır.</div></div>
<div class="col-md-6"><label class="form-label">Bildirim e-posta konusu</label><input name="notification_email_subject" class="form-control" maxlength="255" value="{{ old('notification_email_subject', $form->notification_email_subject) }}"><div class="form-text">Boşsa form adıyla otomatik oluşturulur.</div></div>
<div class="col-12"><div class="form-check"><input type="checkbox" class="form-check-input" name="notification_include_data" value="1" id="include-data" @checked(old('notification_include_data', $form->notification_include_data))><label class="form-check-label" for="include-data">Yanıtın tüm alanlarını e-posta gövdesine ekle</label><div class="form-text text-warning">Kişisel veriler için kapalı bırakılması önerilir. Kapalıyken e-posta yalnızca yeni kayıt olduğunu ve yönetim bağlantısını bildirir.</div></div></div>
<div class="col-12"><hr><div class="form-check form-switch"><input type="checkbox" class="form-check-input" name="autoresponder_enabled" value="1" id="autoresponder-enabled" @checked(old('autoresponder_enabled', $form->autoresponder_enabled))><label class="form-check-label fw-semibold" for="autoresponder-enabled">Formu gönderene alındı e-postası gönder</label></div></div>
<div class="col-md-6"><label class="form-label">Yanıt e-posta alanı</label><select id="autoresponder-email-field" name="autoresponder_email_field" class="form-select"><option value="">E-posta alanını seçin</option>@foreach($emailFields as $field)<option value="{{ $field['name'] }}" @selected(old('autoresponder_email_field', $form->autoresponder_email_field) === $field['name'])>{{ $field['label'] }} ({{ $field['name'] }})</option>@endforeach</select><div class="form-text">Formda önce türü “E-posta” olan bir alan bulunmalıdır.</div></div>
<div class="col-md-6"><label class="form-label">Alındı e-postası konusu</label><input name="autoresponder_subject" class="form-control" maxlength="255" value="{{ old('autoresponder_subject', $form->autoresponder_subject) }}"></div>
<div class="col-12"><label class="form-label">Alındı e-postası metni</label><textarea name="autoresponder_message" rows="4" class="form-control" placeholder="&#123;&#123;name&#125;&#125; gibi alan yer tutucularını kullanabilirsiniz.">{{ old('autoresponder_message', $form->autoresponder_message) }}</textarea><div class="form-text">Alan yer tutucuları: &#123;&#123;alan_adi&#125;&#125;. Örnek: Merhaba &#123;&#123;adiniz&#125;&#125;, başvurunuz bize ulaştı.</div></div>
</div></div>
<div class="d-flex gap-2 mb-5"><button class="btn btn-primary"><i class="fas fa-save me-1"></i>{{ $editing ? 'Değişiklikleri kaydet' : 'Formu oluştur' }}</button><a href="{{ route('forms.index') }}" class="btn btn-light">İptal</a></div>
</form>
<template id="form-field-template">@include('backend.forms._field-row', ['i'=>'__INDEX__', 'field'=>['name'=>'','label'=>'','type'=>'text','required'=>false,'placeholder'=>'','help_text'=>'','options_text'=>'','consent_url'=>'','multiple'=>false]])</template>
<script>
(() => {
    const list = document.getElementById('form-field-list');
    const tpl = document.getElementById('form-field-template');
    const add = document.getElementById('add-form-field');
    const autoSelect = document.getElementById('autoresponder-email-field');
    let nextIndex = Math.max(-1, ...Array.from(list.querySelectorAll('[data-field-row]')).map(el => Number(el.dataset.index))) + 1;
    const sync = () => {
        Array.from(list.querySelectorAll('[data-field-row]')).forEach((row, index) => {
            row.querySelectorAll('[data-move]').forEach(btn => btn.disabled = (btn.dataset.move === 'up' && index === 0) || (btn.dataset.move === 'down' && index === list.children.length - 1));
            const type = row.querySelector('[data-field-type]').value;
            row.querySelector('[data-options-wrap]').hidden = !['select','radio','checkbox'].includes(type);
            row.querySelector('[data-consent-wrap]').hidden = type !== 'consent';
            row.querySelector('[data-multiple-wrap]').hidden = type !== 'file';
        });
        const selected = autoSelect.value;
        autoSelect.innerHTML = '<option value="">E-posta alanını seçin</option>';
        list.querySelectorAll('[data-field-row]').forEach(row => {
            if (row.querySelector('[data-field-type]').value !== 'email') return;
            const label = row.querySelector('[data-field-label]').value.trim() || 'E-posta';
            const entered = row.querySelector('[data-field-name]').value.trim();
            const generated = label.replace(/[ıİğĞüÜşŞöÖçÇ]/g, char => ({'ı':'i','İ':'i','ğ':'g','Ğ':'g','ü':'u','Ü':'u','ş':'s','Ş':'s','ö':'o','Ö':'o','ç':'c','Ç':'c'}[char])).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'_').replace(/^_|_$/g,'');
            const name = entered || generated || 'email';
            autoSelect.add(new Option(label + ' (' + name + ')', name));
        });
        if (Array.from(autoSelect.options).some(option => option.value === selected)) autoSelect.value = selected;
    };
    add.addEventListener('click', () => {
        const html = tpl.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const holder = document.createElement('div'); holder.innerHTML = html.trim();
        list.appendChild(holder.firstElementChild); sync();
    });
    list.addEventListener('click', event => {
        const btn = event.target.closest('[data-move], [data-remove]'); if (!btn) return;
        const row = btn.closest('[data-field-row]');
        if (btn.hasAttribute('data-remove')) { row.remove(); sync(); return; }
        const sibling = btn.dataset.move === 'up' ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) return;
        if (btn.dataset.move === 'up') list.insertBefore(row, sibling); else list.insertBefore(sibling, row);
        sync();
    });
    list.addEventListener('change', event => { if (event.target.matches('[data-field-type]')) sync(); });
    list.addEventListener('input', event => { if (event.target.matches('[data-field-label], [data-field-name]')) sync(); });
    sync();
})();
</script>
