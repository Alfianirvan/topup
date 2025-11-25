<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TopUp;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller {
    public function index(){
        $txs = TopUp::where('user_id', Auth::id())->latest()->paginate(10);
        return view('transactions.index', compact('txs'));
    }

    public function show(TopUp $tx){
        $this->authorize('view', $tx); // optionally add policy
        return view('transactions.show', compact('tx'));
    }
}
