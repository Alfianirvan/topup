<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Voucher extends Model {
    protected $fillable = ['code','discount','user_id','used','expires_at'];

    public static function generate($discount=10, $user=null, $days=7){
        return self::create([
            'code' => strtoupper(Str::random(8)),
            'discount' => $discount,
            'user_id' => $user ? $user->id : null,
            'expires_at' => now()->addDays($days)
        ]);
    }
}
