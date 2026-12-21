<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\MenuItem;

class MenuController extends Controller
{
    // Menü yönetim sayfasını açar
    public function index(Request $request)
    {
        $menus = Menu::all();
        $currentMenu = $request->id ? Menu::findOrFail($request->id) : $menus->first();
        
        return view('backend.menus.index', compact('menus', 'currentMenu'));
    }

    // Yeni menü grubu oluşturur (Örn: Header Menü)
    public function storeMenu(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Menu::create($request->only('name', 'location'));

       

        return back()->with('success', 'Menü başarıyla oluşturuldu.');
    }

    // Seçili menüye yeni link (item) ekler
    public function storeItem(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'url' => 'required|string',
        ]);
        
        MenuItem::create($request->all());

        

        return back()->with('success', 'Menü elemanı eklendi.');
    }

    // Menü elemanını siler
    public function destroyItem($id)
    {
        MenuItem::findOrFail($id)->delete();
        
        return back()->with('success', 'Eleman silindi.');
    }

    // Mevcut bir menü elemanını günceller
    public function updateItem(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);
        $item->update($request->all());
        return back()->with('success', 'Menü elemanı güncellendi.');
    }

    // Sürükle-bırak sıralamasını AJAX ile kaydeder
    public function updateOrder(Request $request)
    {
        $items = $request->items;
        foreach ($items as $item) {
            MenuItem::where('id', $item['id'])->update(['order' => $item['order'], 'parent_id' => $item['parent_id']]);
        }


        return response()->json(['success' => true]);
    }
}