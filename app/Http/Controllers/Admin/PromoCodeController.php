<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index() {
        $codes = PromoCode::latest()->paginate(15);
        return view('admin.promo-codes.index', compact('codes'));
    }

    public function create() { return view('admin.promo-codes.create'); }

    public function store(Request $request) {
        $data = $request->validate([
            'code'       => 'required|string|unique:promo_codes|max:20',
            'type'       => 'required|in:percentage,fixed',
            'value'      => 'required|numeric|min:0',
            'max_uses'   => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
        ]);
        $data['code'] = strtoupper($data['code']);
        PromoCode::create($data);
        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code created!');
    }

    public function destroy(PromoCode $promoCode) {
        $promoCode->delete();
        return back()->with('success', 'Promo code deleted.');
    }
}