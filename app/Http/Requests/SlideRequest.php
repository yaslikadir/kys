<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class SlideRequest extends FormRequest {
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['image' => ['required','image','mimes:jpg,jpeg,png,webp,gif','max:10240'], 'title' => ['nullable','string','max:255'], 'caption' => ['nullable','string','max:2000'], 'alt_text' => ['nullable','string','max:255'], 'link_url' => ['nullable','url','max:2048'], 'is_active' => ['sometimes','boolean']]; }
}
