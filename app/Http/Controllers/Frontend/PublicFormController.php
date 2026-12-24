<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ManagedForm;
use App\Services\FormNotificationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicFormController extends Controller
{
    public function show(string $slug): View
    {
        $form = ManagedForm::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $captcha = $this->createMathCaptcha($form->slug);
        return view('frontend.forms.show', compact('form', 'captcha'));
    }

    public function submit(Request $request, string $slug, FormNotificationService $notifications): RedirectResponse
    {
        $form = ManagedForm::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Honeypot bot kontrolü: kullanıcıya aynı başarı mesajı gösterilir, kayıt oluşturulmaz.
        if (trim((string) $request->input('_website')) !== '') {
            return back()->with('form_success', $form->success_message ?: 'Formunuz alındı. Teşekkür ederiz.');
        }

        if ((string) setting('captcha_provider', 'math') === 'math') {
            $expected = session('form_captcha.'.$form->slug);
            $answer = trim((string) $request->input('captcha_answer'));
            if ($expected !== null && ($answer === '' || !hash_equals((string) $expected, $answer))) {
                return back()->withErrors(['captcha_answer' => 'Güvenlik sorusunun cevabı doğru değil. Lütfen tekrar deneyin.'])->withInput();
            }
            if ($expected !== null) session()->forget('form_captcha.'.$form->slug);
        }

        [$rules, $attributes] = $this->validationRules($form);
        $validated = $request->validate($rules, [], $attributes);
        $input = $validated['fields'] ?? [];
        $payload = [];
        $attachments = [];

        foreach (($form->fields ?? []) as $field) {
            $name = $field['name'] ?? '';
            $type = $field['type'] ?? 'text';
            if (!$name || $type === 'section') continue;

            if ($type === 'file') {
                $files = $request->file('fields.'.$name, []);
                if ($files instanceof \Illuminate\Http\UploadedFile) $files = [$files];
                if (!is_array($files)) $files = [];
                $savedNames = [];
                foreach ($files as $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile || !$file->isValid()) continue;
                    $extension = strtolower($file->extension() ?: 'bin');
                    $storedName = Str::uuid().'.'.$extension;
                    $directory = 'forms/'.$form->id;
                    $path = $file->storeAs($directory, $storedName, 'local');
                    $originalName = basename($file->getClientOriginalName());
                    $attachments[] = [
                        'field' => $name,
                        'label' => $field['label'] ?? $name,
                        'name' => $originalName,
                        'path' => $path,
                        'mime' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ];
                    $savedNames[] = $originalName;
                }
                $payload[$name] = $savedNames;
                continue;
            }

            $payload[$name] = $input[$name] ?? null;
        }

        $submission = $form->submissions()->create([
            'payload' => $payload,
            'attachments' => $attachments,
            'status' => 'new',
            'notification_status' => 'pending',
            'autoresponder_status' => $form->autoresponder_enabled ? 'pending' : 'skipped',
        ]);

        // Kayıt önce veritabanına yazılır. SMTP sorunu kaydı kaybettirmez; durum panelde görünür ve tekrar gönderilebilir.
        $notifications->sendAdminNotification($submission);
        $notifications->sendAutoresponder($submission);

        return back()->with('form_success', $form->success_message ?: 'Formunuz başarıyla gönderildi. Teşekkür ederiz.');
    }

    private function createMathCaptcha(string $slug): array
    {
        if ((string) setting('captcha_provider', 'math') !== 'math') {
            return ['question' => null];
        }

        $left = random_int(2, 18);
        $right = random_int(2, 12);
        $operator = random_int(0, 1) === 0 ? '+' : '-';
        if ($operator === '-' && $right > $left) [$left, $right] = [$right, $left];
        $answer = $operator === '+' ? $left + $right : $left - $right;
        session()->put('form_captcha.'.$slug, $answer);

        return ['question' => $left.' '.$operator.' '.$right.' = ?'];
    }

    private function validationRules(ManagedForm $form): array
    {
        $rules = [];
        $attributes = [];
        $maxUpload = (int) config('forms.max_upload_kb', 10240);
        $maxFiles = (int) config('forms.max_upload_count', 5);
        $safeMimes = 'pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx';

        foreach (($form->fields ?? []) as $field) {
            $name = $field['name'] ?? '';
            $type = $field['type'] ?? 'text';
            if (!$name || $type === 'section') continue;
            $key = 'fields.'.$name;
            $attributes[$key] = $field['label'] ?? $name;
            $required = (bool) ($field['required'] ?? false);
            $options = $field['options'] ?? [];

            switch ($type) {
                case 'email':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'email', 'max:255'];
                    break;
                case 'tel':
                case 'text':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'string', 'max:2000'];
                    break;
                case 'textarea':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'string', 'max:20000'];
                    break;
                case 'date':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'date'];
                    break;
                case 'number':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'numeric'];
                    break;
                case 'select':
                case 'radio':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'string', Rule::in($options)];
                    break;
                case 'checkbox':
                    $rules[$key] = [$required ? 'required' : 'nullable', 'array', $required ? 'min:1' : 'max:'.count($options)];
                    $rules[$key.'.*'] = [Rule::in($options)];
                    break;
                case 'consent':
                    $rules[$key] = $required ? ['accepted'] : ['nullable', 'boolean'];
                    break;
                case 'file':
                    if (!empty($field['multiple'])) {
                        $rules[$key] = [$required ? 'required' : 'nullable', 'array', 'max:'.$maxFiles];
                        $rules[$key.'.*'] = ['file', 'mimes:'.$safeMimes, 'max:'.$maxUpload];
                    } else {
                        $rules[$key] = [$required ? 'required' : 'nullable', 'file', 'mimes:'.$safeMimes, 'max:'.$maxUpload];
                    }
                    break;
            }
        }

        return [$rules, $attributes];
    }
}
