<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache as Store;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

Auth::user();
Store::remember('key', 60, fn () => 1);
\Illuminate\Support\Facades\Config::get('app.name');
Str::lower('X');
array_map(Str::upper(...), $a);
trim($a, '/');
str_contains($a, 'b');

Auth::shouldReceive('user');
Event::fake();
Store::spy();
Cookie::get('consent');
Cookie::queue('consent', 'yes');
DB::table('users');
\Auth::user();
strlen($a);
