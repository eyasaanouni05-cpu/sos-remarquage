<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\TowingProfile;
use App\Models\User;
use App\Models\Setting;          // ← Ajoute cette ligne
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $commissionRate = Setting::where('key', 'commission_rate')->value('value') ?? 15;
        $totalClients = User::where('role', 'client')->count();
        $totalTowing = User::where('role', 'towing')->count();
        $totalInterventions = Intervention::count();

        return view('admin.dashboard', compact(
            'commissionRate',
            'totalClients',
            'totalTowing',
            'totalInterventions'
        ));
    }

    public function manageTowingProfiles()
    {
        $towingProfiles = TowingProfile::with('user')
            ->orderBy('is_verified')
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.towing-profiles', compact('towingProfiles'));
    }

    public function verifyTowingProfile(Request $request, $id)
    {
        $profile = TowingProfile::with('user')->findOrFail($id);
        $profile->update(['is_verified' => true]);

        return back()->with('success', 'Profil du remorqueur vérifié.');
    }

    public function rejectTowingProfile(Request $request, $id)
    {
        $profile = TowingProfile::with('user')->findOrFail($id);
        $profile->update(['is_verified' => false]);

        return back()->with('success', 'Vérification annulée pour ce profil.');
    }

    public function updateCommission(Request $request)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100'
        ]);

        Setting::updateOrCreate(
            ['key' => 'commission_rate'],
            ['value' => $request->commission_rate]
        );

        return back()->with('success', 'Taux de commission mis à jour');
    }
}