<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vision;
use App\Models\VisionMissionItem;
use Illuminate\Http\Request;

class VisionMissionController extends Controller
{
    // Menampilkan halaman dashboard manajemen Visi, Misi & Tujuan
    public function index()
    {
        $vision = Vision::first();
        $missions = VisionMissionItem::where('type', 'mission')->orderBy('order_position', 'asc')->get();
        $objectives = VisionMissionItem::where('type', 'objective')->orderBy('order_position', 'asc')->get();

        return view('admin.vision.index', compact('vision', 'missions', 'objectives'));
    }

    // Memperbarui teks Visi Utama (Single Row)
    public function updateVision(Request $request)
    {
        $request->validate([
            'vision_text' => 'required|string',
        ]);

        $vision = Vision::first();
        if ($vision) {
            $vision->update(['vision_text' => $request->vision_text]);
        } else {
            Vision::create(['vision_text' => $request->vision_text]);
        }

        return redirect()->back()->with('success_vision', 'Visi berhasil diperbarui!');
    }

    // Menambah Poin Misi atau Tujuan baru
    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'type'           => 'required|in:mission,objective',
            'content'        => 'required|string',
            'order_position' => 'required|integer|min:0',
        ]);

        VisionMissionItem::create($validated);

        return redirect()->back()->with('success_item', 'Poin berhasil ditambahkan ke daftar!');
    }

    // Memperbarui Poin Misi atau Tujuan
    public function updateItem(Request $request, VisionMissionItem $visionMissionItem)
    {
        $validated = $request->validate([
            'type'           => 'required|in:mission,objective',
            'content'        => 'required|string',
            'order_position' => 'required|integer|min:0',
        ]);

        $visionMissionItem->update($validated);

        return redirect()->back()->with('success_item', 'Poin berhasil diperbarui!');
    }

    // Menghapus Poin Misi atau Tujuan
    public function destroyItem(VisionMissionItem $visionMissionItem)
    {
        $visionMissionItem->delete();
        return redirect()->back()->with('success_item', 'Poin berhasil dihapus dari daftar!');
    }
}
