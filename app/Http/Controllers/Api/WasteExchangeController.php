<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WasteExchange;
use App\Models\PartnerDemand;
use App\Models\WasteCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class WasteExchangeController extends Controller
{
    public function index()
    {
        $exchanges = WasteExchange::with(['user', 'category'])
            ->where('status', 'Available')
            ->where('user_id', '!=', auth()->id())
            ->latest()
            ->get();
        return response()->json($exchanges);
    }

    public function myExchanges()
    {
        $exchanges = WasteExchange::with('category')->where('user_id', auth()->id())->latest()->get();
        return response()->json($exchanges);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'waste_category_id' => 'required|exists:waste_categories,id',
            'weight' => 'required|numeric|min:0.1',
            'location' => 'required|string|max:255',
            'condition' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('exchanges', 'public');
        }

        $exchange = WasteExchange::create([
            'user_id' => auth()->id(),
            'waste_category_id' => $request->waste_category_id,
            'weight' => $request->weight,
            'location' => $request->location,
            'condition' => $request->condition,
            'photo' => $photoPath,
            'status' => 'Available',
        ]);

        // Reward eco points for uploading waste to Waste Exchange
        $user = auth()->user();
        $user->eco_points += 15; // 15 points for listing a material
        $user->save();

        return response()->json([
            'message' => 'Material berhasil diunggah ke Waste Exchange!',
            'exchange' => $exchange,
            'eco_points' => $user->eco_points
        ], 201);
    }

    public function partnerDemands()
    {
        $demands = PartnerDemand::with('category')->get();
        return response()->json($demands);
    }

    public function getMatches()
    {
        $myExchanges = WasteExchange::where('user_id', auth()->id())
            ->whereIn('status', ['Available', 'Requested', 'Negotiating'])
            ->get();

        $matches = [];

        foreach ($myExchanges as $exchange) {
            // Find demands with same category
            $demands = PartnerDemand::where('waste_category_id', $exchange->waste_category_id)->get();

            foreach ($demands as $demand) {
                // Smart Matching Score algorithm
                // Base match is 70% if category matches
                $score = 70;
                
                // Weight compatibility component (up to 20%)
                $weightRatio = $exchange->weight / $demand->required_weight;
                if ($weightRatio > 1) {
                    $weightRatio = 1 / $weightRatio; // invert if user offers more
                }
                $score += $weightRatio * 20;

                // Location compatibility component (up to 10%)
                if (strtolower(trim($exchange->location)) === strtolower(trim($demand->location))) {
                    $score += 10;
                } else {
                    $score += 5; // close enough
                }

                $compatibility = round($score);
                if ($compatibility > 99) $compatibility = 99;

                $matches[] = [
                    'exchange' => [
                        'id' => $exchange->id,
                        'weight' => $exchange->weight,
                        'condition' => $exchange->condition,
                        'photo' => $exchange->photo
                    ],
                    'demand' => $demand,
                    'compatibility' => $compatibility,
                ];
            }
        }

        // Sort matches by compatibility descending
        usort($matches, function ($a, $b) {
            return $b['compatibility'] <=> $a['compatibility'];
        });

        return response()->json($matches);
    }

    public function updateStatus(Request $request, $id)
    {
        $exchange = WasteExchange::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Available,Requested,Negotiating,Approved,Completed'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $oldStatus = $exchange->status;
        $exchange->status = $request->status;
        $exchange->save();

        $pointsEarned = 0;
        if ($request->status === 'Completed' && $oldStatus !== 'Completed') {
            // Reward 50 eco points for completing exchange!
            $user = auth()->user();
            $user->eco_points += 50;
            $user->save();
            $pointsEarned = 50;
        }

        return response()->json([
            'message' => 'Status exchange berhasil diperbarui!',
            'exchange' => $exchange,
            'points_earned' => $pointsEarned,
            'total_points' => auth()->user()->eco_points
        ]);
    }

    public function getStatistics()
    {
        $userId = auth()->id();
        $myExchanges = WasteExchange::where('user_id', $userId)->get();

        $totalAvailable = WasteExchange::where('status', 'Available')->sum('weight');
        $totalDemands = PartnerDemand::sum('required_weight');
        $completedExchanges = WasteExchange::where('status', 'Completed')->get();
        $successfulTransactions = $completedExchanges->count();
        $materialDistributed = $completedExchanges->sum('weight');
        
        // Environmental contribution: 1kg completed exchange = 3kg CO2 reduced
        $co2Contribution = $completedExchanges->sum('weight') * 3;

        return response()->json([
            'total_material_available' => round($totalAvailable, 1),
            'total_partner_demands' => round($totalDemands, 1),
            'successful_transactions' => $successfulTransactions,
            'material_distributed' => round($materialDistributed, 1),
            'environmental_contribution' => round($co2Contribution, 1),
        ]);
    }
}
