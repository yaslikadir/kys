<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SlideRequest;
use App\Http\Requests\SliderRequest;
use App\Models\Slider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index() { return view('admin.sliders.index', ['sliders' => Slider::withCount('slides')->latest()->paginate(20)]); }
    public function store(SliderRequest $request): RedirectResponse { $data = $request->validated(); $data['slug'] = $data['slug'] ?: Str::slug($data['name']); Slider::create($data); return back()->with('success', 'Slider oluşturuldu.'); }
    public function update(SliderRequest $request, Slider $slider): RedirectResponse { $data = $request->validated(); $data['settings'] = array_replace(Slider::defaultSettings(), $slider->settings ?? [], $data['settings'] ?? []); $slider->update($data); return back()->with('success', 'Slider güncellendi.'); }
    public function destroy(Slider $slider): RedirectResponse { $slider->delete(); return back()->with('success', 'Slider silindi.'); }
    public function addSlide(SlideRequest $request, Slider $slider): RedirectResponse { $data = $request->validated(); $data['image_path'] = $request->file('image')->store('sliders', 'public'); unset($data['image']); $data['sort_order'] = ((int) $slider->slides()->max('sort_order')) + 1; $slider->slides()->create($data); return back()->with('success', 'Slide eklendi.'); }
    public function deleteSlide(Slider $slider, int $slide): RedirectResponse { $slider->slides()->whereKey($slide)->firstOrFail()->delete(); return back()->with('success', 'Slide silindi.'); }
    public function reorder(Request $request, Slider $slider): JsonResponse { $data = $request->validate(['ids' => ['required','array'], 'ids.*' => ['integer']]); foreach ($data['ids'] as $order => $id) $slider->slides()->whereKey($id)->update(['sort_order' => $order]); return response()->json(['ok' => true]); }
}
