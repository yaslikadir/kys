<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use App\Models\ManagedForm;
use App\Services\FormNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FormSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = FormSubmission::with('form')->latest();
        if ($request->filled('form_id')) $query->where('managed_form_id', (int) $request->input('form_id'));
        if (in_array($request->input('status'), ['new', 'in_progress', 'closed'], true)) $query->where('status', $request->input('status'));
        if ($request->filled('q')) {
            $needle = trim((string) $request->input('q'));
            if (ctype_digit($needle)) $query->whereKey((int) $needle);
        }
        $submissions = $query->paginate(25)->withQueryString();
        $forms = ManagedForm::withCount('submissions')->orderBy('name')->get();
        return view('backend.form-submissions.index', compact('submissions', 'forms'));
    }

    public function indexForForm(Request $request, ManagedForm $form): View
    {
        $request->merge(['form_id' => $form->id]);
        return $this->index($request);
    }

    public function show(FormSubmission $submission): View
    {
        $submission->load('form');
        if ($submission->status === 'new') {
            $submission->update(['status' => 'in_progress']);
        }
        return view('backend.form-submissions.show', compact('submission'));
    }

    public function update(Request $request, FormSubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,closed'],
            'admin_notes' => ['nullable', 'string', 'max:20000'],
        ]);
        $submission->update($data);
        return redirect()->route('form-submissions.show', $submission)->with('success', 'Yanıt durumu ve notları kaydedildi.');
    }

    public function resend(FormSubmission $submission, FormNotificationService $notifications): RedirectResponse
    {
        $ok = $notifications->sendAdminNotification($submission);
        return redirect()->route('form-submissions.show', $submission)->with(
            $ok ? 'success' : 'error',
            $ok ? 'E-posta bildirimi yeniden gönderildi.' : 'E-posta gönderilemedi. SMTP/alıcı ayarlarını ve bildirim durumunu kontrol edin.'
        );
    }

    public function resendAutoresponder(FormSubmission $submission, FormNotificationService $notifications): RedirectResponse
    {
        $ok = $notifications->sendAutoresponder($submission);
        return redirect()->route('form-submissions.show', $submission)->with(
            $ok ? 'success' : 'error',
            $ok ? 'Formu doldurana alındı e-postası yeniden gönderildi.' : 'Alındı e-postası gönderilemedi. Formda otomatik yanıtın açık, e-posta alanının geçerli ve SMTP ayarlarının doğru olduğunu kontrol edin.'
        );
    }

    public function downloadAttachment(FormSubmission $submission, int $index): BinaryFileResponse|RedirectResponse
    {
        $attachment = ($submission->attachments ?? [])[$index] ?? null;
        $path = is_array($attachment) ? (string) ($attachment['path'] ?? '') : '';
        if ($path === '' || !str_starts_with($path, 'forms/') || !Storage::disk('local')->exists($path)) {
            abort(404);
        }
        $name = basename((string) ($attachment['name'] ?? 'ek-dosya'));
        return response()->download(Storage::disk('local')->path($path), $name);
    }

    public function destroy(FormSubmission $submission): RedirectResponse
    {
        foreach (($submission->attachments ?? []) as $attachment) {
            $path = is_array($attachment) ? (string) ($attachment['path'] ?? '') : '';
            if ($path !== '' && str_starts_with($path, 'forms/')) Storage::disk('local')->delete($path);
        }
        $submission->delete();
        return redirect()->route('form-submissions.index')->with('success', 'Form yanıtı silindi.');
    }
}
