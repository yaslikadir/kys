<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class SliderRequest extends FormRequest {
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['name' => ['required','string','max:120'], 'slug' => ['nullable','string','max:140'], 'is_active' => ['sometimes','boolean'], 'settings' => ['nullable','array'], 'settings.delay' => ['nullable','integer','min:500'], 'settings.animationSpeed' => ['nullable','integer','min:0'], 'settings.width' => ['nullable','integer','min:0'], 'settings.height' => ['nullable','integer','min:0']]; }
}
