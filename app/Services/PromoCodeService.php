<?php

namespace App\Services;

use App\Models\Coupen_Code;
use Illuminate\Http\Request;

class PromoCodeService
{
    public function apply_promo_code(Request $request)
    {
        $promo_code = $request->input('promo_code');

        if ($Coupen = Coupen_Code::where('code', $promo_code)->first()) {
            session([
                'promocode' => $Coupen->code,
                'discount' => $Coupen->discount,
                'message' => '% Promo Code Applied Succesfully',
            ]);
            session()->reflash();

            return true;
        }

        return false;
    }
}
