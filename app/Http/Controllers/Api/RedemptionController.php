<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\Redemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RedemptionController extends Controller
{
    public function index()
    {
        $rewards = Reward::where('stock', '>', 0)->get();
        return response()->json($rewards);
    }

    public function myRedemptions()
    {
        $redemptions = Redemption::with('reward')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return response()->json($redemptions);
    }

    public function redeem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reward_id' => 'required|exists:rewards,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reward = Reward::findOrFail($request->reward_id);
        $user = auth()->user();

        if ($reward->stock <= 0) {
            return response()->json(['message' => 'Stok hadiah ini sudah habis.'], 400);
        }

        if ($user->eco_points < $reward->points_required) {
            return response()->json(['message' => 'Eco-Points Anda tidak cukup untuk menukarkan hadiah ini.'], 400);
        }

        // Deduct points
        $user->eco_points -= $reward->points_required;
        $user->save();

        // Reduce stock
        $reward->decrement('stock');

        // Generate a random voucher/redeem code
        $code = 'WW-' . strtoupper($reward->category) . '-' . Str::upper(Str::random(8));

        $redemption = Redemption::create([
            'user_id' => $user->id,
            'reward_id' => $reward->id,
            'points_spent' => $reward->points_required,
            'status' => 'completed',
            'code' => $code,
        ]);

        return response()->json([
            'message' => 'Hadiah berhasil ditukarkan!',
            'redemption' => $redemption->load('reward'),
            'eco_points' => $user->eco_points,
            'code' => $code,
        ]);
    }

    public function getStatistics()
    {
        $user = auth()->user();
        $redemptions = Redemption::where('user_id', $user->id)->get();
        $totalSpent = $redemptions->sum('points_spent');

        // Calculate points gained this month (can mock or derive from scans & completes)
        $scansCount = $user->scans()->whereMonth('created_at', now()->month)->count();
        $pointsThisMonth = ($scansCount * 10) + ($redemptions->count() * 5); // simple math

        // Reward progress target calculation for next badge/milestone
        $targetReward = Reward::where('points_required', '>', $user->eco_points)
            ->orderBy('points_required', 'asc')
            ->first();

        $nextReward = $targetReward ? [
            'title' => $targetReward->title,
            'points_required' => $targetReward->points_required,
            'progress' => round(($user->eco_points / $targetReward->points_required) * 100, 1),
        ] : null;

        return response()->json([
            'total_points' => $user->eco_points,
            'points_spent' => $totalSpent,
            'points_this_month' => $pointsThisMonth,
            'next_reward' => $nextReward,
        ]);
    }
}
