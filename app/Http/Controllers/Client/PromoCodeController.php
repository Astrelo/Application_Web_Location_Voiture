<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function validate(Request $request)
    {
        $request->validate([
            'code'   => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $promo = PromoCode::where('code', strtoupper($request->code))->first();

        if (!$promo || !$promo->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired promo code.']);
        }

        $discount = $promo->calculateDiscount($request->amount);

        return response()->json([
            'valid'    => true,
            'discount' => $discount,
            'type'     => $promo->type,
            'value'    => $promo->value,
            'message'  => "Code applied! You save $" . number_format($discount, 2),
        ]);
    }
}