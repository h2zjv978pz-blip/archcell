<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$u = User::where('username', 'archcell')->first();
$u->password = Hash::make('axis2300');
$u->save();

echo 'Password updated for: ' . $u->username . PHP_EOL;
exit;
