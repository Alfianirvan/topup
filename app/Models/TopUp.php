<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TopUp extends Model {
    protected $fillable = ['order_id','user_id','game_id','player_id','amount','currency','status','meta'];

    protected $casts = ['meta'=>'array'];

    public function user(){ return $this->belongsTo(\App\Models\User::class); }
    public function game(){ return $this->belongsTo(\App\Models\Game::class); }
}
