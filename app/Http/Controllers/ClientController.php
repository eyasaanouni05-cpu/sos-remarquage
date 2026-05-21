<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Rating;
use App\Models\TowingProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    // Controller-based middleware removed for Laravel 11+ compatibility.
    // Apply `auth` and `role:client` middleware on the routes instead.

    public function dashboard()
    {
        $user = Auth::user();

        $interventions = Intervention::where('client_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $activeIntervention = Intervention::where('client_id', $user->id)
            ->whereIn('status', ['pending', 'accepted', 'en_route', 'arrived', 'in_progress'])
            ->first();

        $totalInterventions = Intervention::where('client_id', $user->id)->count();
        $activeCount = Intervention::where('client_id', $user->id)
            ->whereIn('status', ['pending', 'accepted', 'en_route', 'arrived', 'in_progress'])
            ->count();
        $completedCount = Intervention::where('client_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('client.dashboard', compact('user', 'interventions', 'activeIntervention', 'totalInterventions', 'activeCount', 'completedCount'));
    }

    public function map()
    {
        return view('client.map');
    }

    public function getNearbyTowing(Request $request)
    {
        $lat = $request->get('lat');
        $lng = $request->get('lng');
        $radius = $request->get('radius', 10);

        if (!$lat || !$lng) {
            return response()->json(['error' => 'Coordonnées manquantes'], 400);
        }

        $towingProfiles = TowingProfile::whereHas('user', function ($query) {
                $query->where('role', 'towing');
            })
            ->where('is_available', true)
            ->where('is_verified', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('towing_profiles.*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$lat, $lng, $lat]
            )
            ->having('distance', '<', $radius)
            ->with('user:id,name,phone')
            ->orderBy('distance')
            ->get();

        return response()->json($towingProfiles);
    }

    public function createIntervention(Request $request)
    {
        $request->validate([
            'towing_id'        => 'required|exists:users,id',
            'pickup_address'   => 'required|string',
            'pickup_latitude'  => 'required|numeric',
            'pickup_longitude' => 'required|numeric',
            'breakdown_type'   => 'required|in:engine,flat_tire,battery,accident,other',
            'description'      => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // ✅ FIX: Récupération du remorqueur et vérification de son statut
            $towingUser = User::find($request->towing_id);
            if (!$towingUser || $towingUser->role !== 'towing') {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Remorqueur invalide'
                ], 404);
            }

            $towingProfile = $towingUser->towingProfile;
            if (!$towingProfile || !$towingProfile->is_available || !$towingProfile->is_verified) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Ce remorqueur n\'est pas disponible ou n\'est pas vérifié'
                ], 400);
            }

            if (is_null($towingProfile->latitude) || is_null($towingProfile->longitude)) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Le remorqueur n\'a pas de localisation définie'
                ], 400);
            }

            $intervention = Intervention::create([
                'client_id'        => Auth::id(),
                'towing_id'        => $request->towing_id,
                'pickup_address'   => $request->pickup_address,
                'pickup_latitude'  => $request->pickup_latitude,
                'pickup_longitude' => $request->pickup_longitude,
                'breakdown_type'   => $request->breakdown_type,
                'description'      => $request->description,
                'status'           => 'pending'
            ]);

            // ✅ FIX: Calcul de la distance entre le client et le remorqueur
            $distance = $this->calculateDistance(
                $request->pickup_latitude,
                $request->pickup_longitude,
                $towingProfile->latitude,
                $towingProfile->longitude
            );

            $intervention->calculateEstimatedPrice($distance);

            Notification::create([
                'user_id' => $request->towing_id,
                'title'   => 'Nouvelle intervention',
                'message' => "Nouvelle demande d'intervention à " . $request->pickup_address,
                'type'    => 'new_intervention',
                'data'    => ['intervention_id' => $intervention->id]
            ]);

            DB::commit();
            return response()->json([
                'success' => true, 
                'intervention' => $intervention,
                'distance' => round($distance, 2) . ' km'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur création intervention : ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur interne'], 500);
        }
    }

    public function trackIntervention($id)
    {
        $intervention = Intervention::with('towing.towingProfile')
            ->where('client_id', Auth::id())
            ->findOrFail($id);
        return view('client.track', compact('intervention'));
    }

    public function getInterventionStatus($id)
    {
        $intervention = Intervention::with('towing.towingProfile')
            ->where('client_id', Auth::id())
            ->findOrFail($id);
        return response()->json($intervention);
    }

    public function rateIntervention(Request $request, $id)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $intervention = Intervention::where('client_id', Auth::id())
            ->where('status', 'completed')
            ->findOrFail($id);

        DB::beginTransaction();
        try {
            Rating::create([
                'intervention_id' => $intervention->id,
                'client_id'       => Auth::id(),
                'towing_id'       => $intervention->towing_id,
                'rating'          => $request->rating,
                'comment'         => $request->comment
            ]);

            $towingProfile = TowingProfile::where('user_id', $intervention->towing_id)->first();
            if ($towingProfile) {
                $towingProfile->updateRating($request->rating);
            }

            DB::commit();
            return redirect()->route('client.history')->with('success', 'Merci pour votre évaluation !');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur notation : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'évaluation');
        }
    }

    public function history()
    {
        $interventions = Intervention::where('client_id', Auth::id())
            ->latest()
            ->with(['towing.towingProfile', 'payment'])
            ->paginate(20);
        return view('client.history', compact('interventions'));
    }

    public function payIntervention($id)
    {
        $intervention = Intervention::where('client_id', Auth::id())
            ->where('status', 'completed')
            ->findOrFail($id);

        $payment = Payment::updateOrCreate(
            ['intervention_id' => $intervention->id],
            [
                'client_id' => $intervention->client_id,
                'towing_id' => $intervention->towing_id,
                'amount' => $intervention->final_price,
                'commission_amount' => $intervention->commission_amount,
                'towing_amount' => $intervention->final_price - $intervention->commission_amount,
                'status' => 'completed'
            ]
        );

        Notification::create([
            'user_id' => $intervention->towing_id,
            'title' => 'Paiement reçu',
            'message' => 'Le paiement de l\'intervention #' . $intervention->id . ' a été confirmé.',
            'type' => 'payment_completed',
            'data' => ['intervention_id' => $intervention->id, 'payment_id' => $payment->id]
        ]);

        Notification::create([
            'user_id' => $intervention->client_id,
            'title' => 'Paiement confirmé',
            'message' => 'Votre paiement a été enregistré avec succès.',
            'type' => 'payment_success',
            'data' => ['intervention_id' => $intervention->id, 'payment_id' => $payment->id]
        ]);

        return redirect()->route('client.history')->with('success', 'Paiement enregistré avec succès.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('client.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_plate' => 'nullable|string|max:20',
            'address'       => 'nullable|string'
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'vehicle_model', 'vehicle_plate', 'address']));

        return back()->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * ✅ Calcul de distance avec la formule de Haversine
     * @param float $lat1 Latitude du point 1
     * @param float $lon1 Longitude du point 1
     * @param float $lat2 Latitude du point 2
     * @param float $lon2 Longitude du point 2
     * @return float Distance en kilomètres
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Rayon de la Terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}