<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache as Store;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

auth()->user();
cache()->remember('key', 60, fn () => 1);
config()->get('app.name');
str()->lower('X');
array_map(str()->upper(...), $a);
str()->trim($a, '/');
str()->contains($a, 'b');

Auth::shouldReceive('user');
Event::fake();
Store::spy();
Cookie::get('consent');
cookie()->queue('consent', 'yes');
DB::table('users');
\Auth::user();
strlen($a);
