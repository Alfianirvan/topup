<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\TopUp;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class TopUpController extends Controller {
    public function show(Game $game){
        return view('topup.show', compact('game'));
    }

    public function process(Request $r, Game $game){
        $r->validate([
            'player_id'=>'required',
            'denomination'=>'required',
            'amount'=>'required|numeric|min:1',
            'voucher_code'=>'nullable|string'
        ]);

        $user = Auth::user();
        $orderId = 'TP'.time().Str::upper(Str::random(6));

        // create local topup record => pending
        $tx = TopUp::create([
            'order_id'=>$orderId,
            'user_id'=>$user->id,
            'game_id'=>$game->id,
            'player_id'=>$r->player_id,
            'amount'=>$r->amount,
            'currency'=>'IDR',
            'status'=>'pending'
        ]);

        // apply voucher? (simplified)
        $finalAmount = $r->amount;
        if($r->voucher_code){
            $v = \App\Models\Voucher::where('code',$r->voucher_code)->where('used',false)->first();
            if($v && $v->expires_at && $v->expires_at->isFuture()){
                $finalAmount = $finalAmount * (100 - $v->discount)/100;
                $v->used = true; $v->user_id = $user->id; $v->save();
            }
        }

        // STEP 1: call payment gateway / redirect (demo: we simulate immediate success by calling internal api route)
        // In real app: redirect to payment gateway, then payment webhook will call /api/payment/webhook
        $paymentResp = Http::post(route('api.payment.callback',''), [
            'order_id'=>$orderId,
            'amount'=>$finalAmount,
            'status'=>'success'
        ]);

        // For demo: directly try to credit the game server if payment success
        if($paymentResp->ok() || true){
            // call game server to credit (demo endpoint)
            $gameResp = Http::post(url('/api/gameserver/credit'), [
                'order_id'=>$orderId,
                'game_code'=>$game->code,
                'player_id'=>$r->player_id,
                'amount'=>$r->amount,
            ]);

            // update tx
            $tx->status = $gameResp->ok() ? 'success' : 'failed';
            $tx->meta = [
                'payment'=> $paymentResp->body(),
                'gameserver'=> $gameResp->body()
            ];
            $tx->save();

            if($tx->status == 'success'){
                return redirect()->route('transactions.show', $tx->id)->with('success','Topup berhasil!');
            }else{
                return redirect()->route('transactions.show', $tx->id)->with('error','Topup gagal pada server game');
            }
        }

        return redirect()->route('transactions.show', $tx->id)->with('error','Pembayaran gagal');
    }
}
