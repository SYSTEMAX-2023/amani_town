<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserLookupController extends Controller
{
    public function __invoke(Request $r)
    {
        $q = $r->get('q','');

        $users = User::query()
            ->where('user_type','customer')
            ->whereNotNull('email')
            ->where('email','<>','')
            ->when($q, fn($qq) => $qq->where(function($w) use ($q) {
                $w->where('fname','like',"%$q%")->orWhere('email','like',"%$q%")->orWhere('lname','like',"%$q%");
            }))
            ->limit(20)
            ->get(['id','fname','lname','email']);

        return $users->map(fn($u) => [
            'id' => $u->id,
            'text' => "{$u->fname} {$u->lname} <{$u->email}>",
        ]);
    }
}
