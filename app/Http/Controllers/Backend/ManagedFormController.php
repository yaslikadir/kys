<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ManagedForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ManagedFormController extends Controller
{
    private const FIELD_TYPES = ['section', 'text', 'email', 'tel', 'textarea', 'select', 'radio', 'checkbox', 'date', 'number', 'file', 'consent'];

    public function index(): View
    {
        $forms = ManagedForm::withCount('submissions')->orderByDesc('created_at')->paginate(20);
        return view('backend.forms.index', compact('forms'));
    }

    public function create(): View
    {
        $form = new ManagedForm([
            'fields' => [],
            'notification_emails' => config('forms.default_recipients', []),
            'is_active' => true,
            'success_message' => 'Formunuz başarıyla gönderildi. Teşekkür ederiz.',
        ]);
        return view('backend.forms.create', compact('form'));
    }

    public function store(Request $request): RedirectResponse
    {
        $form = new ManagedForm();
        $data = $this->validatedForm($request, $form);
        $form->fill($data)->save();
        return redirect()->route('forms.edit', $form)->with('success', 'Form oluşturuldu.');
    }

    public function edit(ManagedForm $form): View
    {
        return view('backend.forms.edit', compact('form'));
    }

    public function update(Request $request, ManagedForm $form): RedirectResponse
    {
        $data = $this->validatedForm($request, $form);
        $form->fill($data)->save();
        return redirect()->route('forms.edit', $form)->with('success', 'Form ayarları güncellendi.');
    }

    public function destroy(ManagedForm $form): RedirectResponse
    {
        if ($form->submissions()->exists()) {
            return redirect()->route('forms.index')->with('error', 'Bu formda yanıtlar bulunduğu için silinemez. Yanıtları korumak için önce gelen kayıtları silmeniz gerekir.');
        }
        $form->delete();
        return redirect()->route('forms.index')->with('success', 'Form silindi.');
    }

    private function validatedForm(Request $request, ?ManagedForm $form = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180'],
            'page_title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'success_message' => ['nullable', 'string', 'max:2000'],
            'fields' => ['required', 'array', 'min:1', 'max:40'],
            'fields.*.name' => ['nullable', 'string', 'max:80'],
            'fields.*.label' => ['required', 'string', 'max:160'],
            'fields.*.type' => ['required', 'in:'.implode(',', self::FIELD_TYPES)],
            'fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'fields.*.help_text' => ['nullable', 'string', 'max:500'],
            'fields.*.options_text' => ['nullable', 'string', 'max:5000'],
            'fields.*.consent_url' => ['nullable', 'string', 'max:1000'],
            'fields.*.required' => ['nullable', 'boolean'],
            'fields.*.multiple' => ['nullable', 'boolean'],
            'notification_emails_text' => ['nullable', 'string', 'max:2000'],
            'notification_email_subject' => ['nullable', 'string', 'max:255'],
            'notification_include_data' => ['nullable', 'boolean'],
            'autoresponder_enabled' => ['nullable', 'boolean'],
            'autoresponder_email_field' => ['nullable', 'string', 'max:80'],
            'autoresponder_subject' => ['nullable', 'string', 'max:255'],
            'autoresponder_message' => ['nullable', 'string', 'max:4000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $fields = $this->normalizeFields($validated['fields']);
        $names = array_column($fields, 'name');
        if (count($names) !== count(array_unique($names))) {
            throw ValidationException::withMessages(['fields' => 'Form alanlarının teknik adları benzersiz olmalıdır.']);
        }

        $emails = preg_split('/[,;\r\n]+/', (string) ($validated['notification_emails_text'] ?? '')) ?: [];
        $emails = array_values(array_unique(array_filter(array_map('trim', $emails))));
        if (!$emails) $emails = config('forms.default_recipients', []);
        $emailValidation = Validator::make(['emails' => $emails], ['emails.*' => ['email', 'max:255']]);
        if ($emailValidation->fails()) {
            throw ValidationException::withMessages(['notification_emails_text' => 'Bildirim alıcılarının her biri geçerli bir e-posta adresi olmalıdır.']);
        }

        $autoReplyEnabled = $request->boolean('autoresponder_enabled');
        $autoReplyField = (string) ($validated['autoresponder_email_field'] ?? '');
        if ($autoReplyEnabled) {
            $emailFields = array_filter($fields, fn ($field) => $field['type'] === 'email');
            if (!in_array($autoReplyField, array_column($emailFields, 'name'), true)) {
                throw ValidationException::withMessages(['autoresponder_email_field' => 'Otomatik yanıt için formdaki bir e-posta alanını seçin.']);
            }
        }

        return [
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['slug'] ?? null, $validated['name'], $form),
            'page_title' => $validated['page_title'] ?? null,
            'description' => $validated['description'] ?? null,
            'success_message' => $validated['success_message'] ?? null,
            'fields' => $fields,
            'notification_emails' => $emails,
            'notification_email_subject' => $validated['notification_email_subject'] ?? null,
            'notification_include_data' => $request->boolean('notification_include_data'),
            'autoresponder_enabled' => $autoReplyEnabled,
            'autoresponder_email_field' => $autoReplyEnabled ? $autoReplyField : null,
            'autoresponder_subject' => $validated['autoresponder_subject'] ?? null,
            'autoresponder_message' => $validated['autoresponder_message'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function normalizeFields(array $rows): array
    {
        $fields = [];
        foreach ($rows as $index => $row) {
            $label = trim((string) ($row['label'] ?? ''));
            $name = strtolower(trim((string) ($row['name'] ?? '')));
            if ($name === '') $name = Str::snake(Str::ascii($label));
            $name = trim(preg_replace('/[^a-z0-9_]+/', '_', $name) ?? '', '_');
            if ($name === '' || !preg_match('/^[a-z][a-z0-9_]{0,49}$/', $name) || $name === '_website') {
                throw ValidationException::withMessages(["fields.$index.name" => 'Alan adı İngilizce harfle başlamalı, harf/rakam/alt çizgi içermeli ve `_website` olmamalıdır.']);
            }

            $type = (string) ($row['type'] ?? 'text');
            $consentUrl = trim((string) ($row['consent_url'] ?? ''));
            $isLocalPath = str_starts_with($consentUrl, '/') && !str_starts_with($consentUrl, '//') && !str_contains($consentUrl, '\\');
            if ($consentUrl !== '' && !$isLocalPath && (!filter_var($consentUrl, FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($consentUrl, PHP_URL_SCHEME)), ['http', 'https'], true))) {
                throw ValidationException::withMessages(["fields.$index.consent_url" => 'Bağlantı http/https adresi veya site içi /yol biçiminde olmalıdır.']);
            }
            $options = preg_split('/\R/u', trim((string) ($row['options_text'] ?? ''))) ?: [];
            $options = array_values(array_unique(array_filter(array_map('trim', $options), fn ($option) => $option !== '')));
            if (in_array($type, ['select', 'radio', 'checkbox'], true) && !$options) {
                throw ValidationException::withMessages(["fields.$index.options_text" => 'Seçim tipi alanlar için en az bir seçenek ekleyin.']);
            }

            $fields[] = [
                'name' => $name,
                'label' => $label,
                'type' => $type,
                'required' => filter_var($row['required'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'placeholder' => trim((string) ($row['placeholder'] ?? '')),
                'help_text' => trim((string) ($row['help_text'] ?? '')),
                'consent_url' => $consentUrl,
                'options' => $options,
                'multiple' => filter_var($row['multiple'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }
        return $fields;
    }

    private function uniqueSlug(?string $requested, string $name, ?ManagedForm $ignore = null): string
    {
        $base = Str::slug($requested ?: $name);
        if ($base === '') $base = 'form';
        $base = substr($base, 0, 155);
        $candidate = $base;
        $suffix = 2;
        while (ManagedForm::where('slug', $candidate)->when($ignore && $ignore->exists, fn ($query) => $query->where('id', '!=', $ignore->getKey()))->exists()) {
            $candidate = substr($base, 0, 150).'-'.$suffix++;
        }
        return $candidate;
    }
}
