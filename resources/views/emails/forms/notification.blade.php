<h2>Yeni form yanıtı alındı</h2>
<p><strong>Form:</strong> {{ $form->name }}</p>
<p><strong>Kayıt No:</strong> #{{ $submission->id }}</p>
<p><strong>Alınma zamanı:</strong> {{ $submission->created_at?->format('d.m.Y H:i') }}</p>
<p><a href="{{ $submissionUrl }}">Yanıtı güvenli yönetim panelinde görüntüle</a></p>
@if($includeData)
    <hr>
    <h3>Yanıt ayrıntıları</h3>
    <table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;border-color:#ddd">
        @foreach(($form->fields ?? []) as $field)
            @php
                $value = data_get($submission->payload, $field['name'] ?? '', '');
                if (is_array($value)) $value = implode(', ', array_map('strval', $value));
            @endphp
            <tr><th align="left">{{ $field['label'] ?? ($field['name'] ?? '') }}</th><td>{{ $value }}</td></tr>
        @endforeach
    </table>
@endif
@if(!empty($submission->attachments))
    <p>Bu yanıtta ek dosya bulunuyor. Güvenlik için dosyaları yalnızca giriş yapmış yönetici panelinden indirin.</p>
@endif
<p style="color:#666;font-size:12px">Bu e-posta web sitesi form sistemi tarafından otomatik gönderilmiştir.</p>
