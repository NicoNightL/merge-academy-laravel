<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromoCodeRequest;
use App\Http\Requests\UpdatePromoCodeRequest;
use App\Http\Resources\PromoCodeResource;
use App\Models\Commerce\PromoCode;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = PromoCode::query();

        if ($request->boolean('active')) {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
                });
        }

        $promoCodes = $query->paginate($request->get('per_page', 15));

        return PromoCodeResource::collection($promoCodes);
    }

    public function store(StorePromoCodeRequest $request)
    {
        $promoCode = PromoCode::create($request->validated());

        return new PromoCodeResource($promoCode);
    }

    public function show(PromoCode $promoCode)
    {
        return new PromoCodeResource($promoCode);
    }

    public function update(UpdatePromoCodeRequest $request, PromoCode $promoCode)
    {
        $promoCode->update($request->validated());

        return new PromoCodeResource($promoCode);
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();

        return response()->noContent();
    }

    public function validate(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:32',
            'order_amount' => 'required|integer|min:0',
            'items' => 'required|array',
        ]);

        $promoCode = PromoCode::where('code', $validated['code'])->first();

        if (! $promoCode) {
            return response()->json(['valid' => false, 'message' => 'Promo code not found'], 404);
        }

        // Validation logic would go here
        $isValid = $promoCode->is_active &&
            (! $promoCode->starts_at || $promoCode->starts_at <= now()) &&
            (! $promoCode->ends_at || $promoCode->ends_at >= now()) &&
            ($promoCode->usage_limit === 0 || $promoCode->used_count < $promoCode->usage_limit);

        if (! $isValid) {
            return response()->json(['valid' => false, 'message' => 'Promo code is not valid'], 400);
        }

        return response()->json([
            'valid' => true,
            'promo_code' => new PromoCodeResource($promoCode),
        ]);
    }
}
