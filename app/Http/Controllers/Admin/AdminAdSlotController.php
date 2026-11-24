<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use Illuminate\Http\Request;

class AdminAdSlotController extends Controller
{
    public function index()
    {
        $adSlots = AdSlot::all();

        return view('admin.ad_slots.index', compact('adSlots'));
    }

    public function update(Request $request, $id)
    {
        $slot = AdSlot::findOrFail($id);

        $request->validate([
            'code' => 'nullable|string',
        ]);

        $slot->code = $request->input('code');
        $slot->is_active = $request->has('is_active');
        $slot->save();

        return redirect()->route('admin.ad-slots.index')
            ->with('success', "Slot iklan '{$slot->name}' berhasil diperbarui.");
    }
}
