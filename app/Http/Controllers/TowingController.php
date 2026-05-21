<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Intervention;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\TowingProfile;
use App\Models\User;
use App\Models\Setting;          // ← Ajout indispensable
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TowingController extends Controller
{
    public function dashboard()
    {
        $profile = TowingProfile::where('user_id', Auth::id())->first();
        
        $pendingInterventions = Intervention::where('towing_id', Auth::id())
            ->where('status', 'pending')
            ->count();
        
        $activeIntervention = Intervention::where('towing_id', Auth::id())
            ->whereIn('status', ['accepted', 'en_route', 'arrived', 'in_progress'])
            ->first();
        
        $completedToday = Intervention::where('towing_id', Auth::id())
            ->whereDate('completed_at', today())
            ->count();
        
        $todayRevenue = Intervention::where('towing_id', Auth::id())
            ->whereDate('completed_at', today())
            ->where('status', 'completed')
            ->sum('final_price');

        return view('towing.dashboard', compact('profile', 'pendingInterventions', 
            'activeIntervention', 'completedToday', 'todayRevenue'));
    }

    public function interventions()
    {
        $interventions = Intervention::where('towing_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->with('client')
            ->paginate(20);
        
        return view('towing.interventions', compact('interventions'));
    }

    public function acceptIntervention($id)
    {
        DB::beginTransaction();
        try {
            $intervention = Intervention::where('towing_id', Auth::id())
                ->where('status', 'pending')
                ->findOrFail($id);
            
            $intervention->update([
                'status' => 'accepted',
                'accepted_at' => now()
            ]);

            Notification::create([
                'user_id' => $intervention->client_id,
                'title' => 'Intervention acceptée',
                'message' => 'Votre demande a été acceptée. Le remorqueur arrive.',
                'type' => 'intervention_accepted',
                'data' => ['intervention_id' => $intervention->id]
            ]);

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function rejectIntervention($id)
    {
        $intervention = Intervention::where('towing_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $intervention->update(['status' => 'cancelled']);

        Notification::create([
            'user_id' => $intervention->client_id,
            'title' => 'Intervention refusée',
            'message' => 'Votre demande a été refusée. Veuillez contacter un autre remorqueur.',
            'type' => 'intervention_rejected',
            'data' => ['intervention_id' => $intervention->id]
        ]);

        return response()->json(['success' => true]);
    }

    public function updateInterventionStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:en_route,arrived,in_progress,completed'
        ]);

        $intervention = Intervention::where('towing_id', Auth::id())->findOrFail($id);
        
        $statusUpdate = ['status' => $request->status];
        
        if ($request->status === 'en_route') {
            $statusUpdate['started_at'] = now();
        } elseif ($request->status === 'completed') {
            $statusUpdate['completed_at'] = now();
            
            // Sécurisation : si final_price est null, on prend estimated_price ou 0
            if (is_null($intervention->final_price)) {
                $intervention->final_price = $intervention->estimated_price ?? 0;
                $intervention->save();
            }
            
            // Récupérer le taux de commission depuis la table settings
            $commissionRate = Setting::where('key', 'commission_rate')->value('value') ?? 15;
            $commission = $intervention->final_price * ($commissionRate / 100);
            $statusUpdate['commission_amount'] = $commission;
        }
        
        $intervention->update($statusUpdate);

        if ($request->status === 'completed') {
            $payment = Payment::firstOrCreate(
                ['intervention_id' => $intervention->id],
                [
                    'client_id' => $intervention->client_id,
                    'towing_id' => $intervention->towing_id,
                    'amount' => $intervention->final_price,
                    'commission_amount' => $statusUpdate['commission_amount'],
                    'towing_amount' => $intervention->final_price - $statusUpdate['commission_amount'],
                    'status' => 'pending'
                ]
            );

            if ($payment->wasRecentlyCreated) {
                Notification::create([
                    'user_id' => $intervention->client_id,
                    'title' => 'Paiement à réaliser',
                    'message' => 'L\'intervention est terminée. Veuillez procéder au paiement.',
                    'type' => 'payment_due',
                    'data' => ['intervention_id' => $intervention->id, 'payment_id' => $payment->id]
                ]);
            }
        }

        $statusMessages = [
            'en_route' => 'Le remorqueur est en route vers vous',
            'arrived' => 'Le remorqueur est arrivé sur place',
            'in_progress' => 'L\'intervention est en cours',
            'completed' => 'L\'intervention est terminée'
        ];

        Notification::create([
            'user_id' => $intervention->client_id,
            'title' => 'Mise à jour de l\'intervention',
            'message' => $statusMessages[$request->status],
            'type' => 'status_update',
            'data' => ['intervention_id' => $intervention->id, 'status' => $request->status]
        ]);

        return response()->json(['success' => true, 'intervention' => $intervention]);
    }

    public function profile()
    {
        $user = Auth::user();
        $profile = TowingProfile::where('user_id', $user->id)->first();
        return view('towing.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'siret_number' => 'required|string|size:14',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'base_price' => 'required|numeric|min:0',
            'price_per_km' => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $user->update(['name' => $request->name]);

            TowingProfile::updateOrCreate(
                ['user_id' => $user->id],
                $request->only(['company_name', 'siret_number', 'address', 'latitude', 
                    'longitude', 'base_price', 'price_per_km'])
            );

            DB::commit();
            return back()->with('success', 'Profil mis à jour avec succès');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function toggleAvailability()
    {
        $profile = TowingProfile::where('user_id', Auth::id())->first();
        $profile->is_available = !$profile->is_available;
        $profile->save();

        $status = $profile->is_available ? 'disponible' : 'indisponible';
        return back()->with('success', "Vous êtes maintenant $status");
    }

    public function earnings()
    {
        $earnings = Intervention::where('towing_id', Auth::id())
            ->where('status', 'completed')
            ->selectRaw('DATE(completed_at) as date, SUM(final_price) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->paginate(30);
        
        $totalEarnings = Intervention::where('towing_id', Auth::id())
            ->where('status', 'completed')
            ->sum('final_price');
        
        $totalCommission = Intervention::where('towing_id', Auth::id())
            ->where('status', 'completed')
            ->sum('commission_amount');
        
        $netEarnings = $totalEarnings - $totalCommission;

        return view('towing.earnings', compact('earnings', 'totalEarnings', 'totalCommission', 'netEarnings'));
    }
}