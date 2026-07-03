<?php
use App\Models\User;

User::all(['id','username','name','email'])->each(function ($u) {
    echo $u->id . ' | ' . $u->username . ' | ' . $u->name . ' | ' . $u->email . PHP_EOL;
});
