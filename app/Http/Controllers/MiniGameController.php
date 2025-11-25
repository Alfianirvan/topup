<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;

class MiniGameController extends Controller {
    public function index(){
        return view('mini.index');
    }

    public function reward(Request $r){
        $r->validate(['score'=>'required|integer|min:0']);
        $score = intval($r->score);

        // contoh aturan pemberian voucher
        if($score < 10){
            return response()->json(['status'=>'ok','message'=>'Skor terlalu rendah. Coba lagi!']);
        }

        $discount = 10;
        if($score >= 50) $discount = 30;
        elseif($score >= 30) $discount = 20;
        elseif($score >= 15) $discount = 15;

        $voucher = Voucher::generate($discount, Auth::user() ?? null, 7);

        return response()->json([
            'status'=>'success',
            'message'=>"Selamat! Anda mendapat voucher {$discount}% kode: {$voucher->code}",
            'voucher'=> $voucher
        ]);
    }
}
