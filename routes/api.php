<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WasteScanController;
use App\Http\Controllers\Api\PickupController;
use App\Http\Controllers\Api\WasteBankController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ApiKeyController;
use App\Http\Controllers\Api\MarketplaceController;
use App\Http\Controllers\Api\WasteExchangeController;
use App\Http\Controllers\Api\RedemptionController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:api'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
    
    // Profile
    Route::post('profile/update', [AuthController::class, 'updateProfile']);
    
    // API Keys
    Route::post('generate-key', [ApiKeyController::class, 'generate']);

    // Waste Scans
    Route::get('scans', [WasteScanController::class, 'index']);
    Route::post('scans', [WasteScanController::class, 'store']);
    Route::get('scans/{id}', [WasteScanController::class, 'show']);
    Route::post('classify', [WasteScanController::class, 'classify']);

    // Pickups
    Route::get('pickups', [PickupController::class, 'index']);
    Route::post('pickups', [PickupController::class, 'store']);
    Route::put('pickups/{id}', [PickupController::class, 'update']);

    // Dashboard Analytics
    Route::get('dashboard/statistics', [DashboardController::class, 'index']);

    // Eco Marketplace
    Route::get('marketplace/products', [MarketplaceController::class, 'index']);
    Route::post('marketplace/products', [MarketplaceController::class, 'store']);
    Route::get('marketplace/products/{id}', [MarketplaceController::class, 'show']);
    Route::post('marketplace/products/{id}/buy', [MarketplaceController::class, 'buy']);
    Route::post('marketplace/products/{id}/review', [MarketplaceController::class, 'review']);
    Route::post('marketplace/products/{id}/favorite', [MarketplaceController::class, 'toggleFavorite']);
    Route::get('marketplace/favorites', [MarketplaceController::class, 'favorites']);
    Route::get('marketplace/transactions', [MarketplaceController::class, 'transactions']);

    // Waste Exchange
    Route::get('exchange/listings', [WasteExchangeController::class, 'index']);
    Route::get('exchange/my-listings', [WasteExchangeController::class, 'myExchanges']);
    Route::post('exchange/listings', [WasteExchangeController::class, 'store']);
    Route::get('exchange/partner-demands', [WasteExchangeController::class, 'partnerDemands']);
    Route::get('exchange/matches', [WasteExchangeController::class, 'getMatches']);
    Route::post('exchange/listings/{id}/status', [WasteExchangeController::class, 'updateStatus']);
    Route::get('exchange/statistics', [WasteExchangeController::class, 'getStatistics']);

    // Eco Point Redemption
    Route::get('redeem/rewards', [RedemptionController::class, 'index']);
    Route::get('redeem/my-redemptions', [RedemptionController::class, 'myRedemptions']);
    Route::post('redeem/rewards', [RedemptionController::class, 'redeem']);
    Route::get('redeem/statistics', [RedemptionController::class, 'getStatistics']);
});

// Waste Banks
Route::get('waste-banks', [WasteBankController::class, 'index']);

// Articles
Route::get('articles', [ArticleController::class, 'index']);
Route::middleware(['auth:api'])->group(function () {
    Route::post('articles', [ArticleController::class, 'store']);
    Route::put('articles/{id}', [ArticleController::class, 'update']);
    Route::delete('articles/{id}', [ArticleController::class, 'destroy']);
});
