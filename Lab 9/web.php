<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;

Route::get('/message-demo', function () {
    // 1. Message Bag (khud se banaya hua)
    $bag = new MessageBag();
    $bag->add('name', 'Name is required.');
    $bag->add('email', 'Email is invalid.');

    // 2. String helper functions
    $text = 'welcome to laravel framework';
    $strings = [
        'Str::upper'   => Str::upper($text),
        'Str::title'   => Str::title($text),
        'Str::length'  => Str::length($text),
        'Str::limit'   => Str::limit($text, 10),
        'Str::slug'    => Str::slug($text),
        'Str::camel'   => Str::camel($text),
        'Str::snake'   => Str::snake('WelcomeToLaravel'),
        'Str::replace' => Str::replace('laravel', 'PHP', $text),
        'Str::contains' => Str::contains($text, 'laravel') ? 'Yes' : 'No',
    ];

    return view('messagedemo', compact('bag', 'strings'));
});

// Message Bag validation ke saath ($errors)
Route::post('/message-demo', function (Request $request) {
    $request->validate([
        'name'  => 'required|min:3',
        'email' => 'required|email',
    ]);

    return redirect('/message-demo')->with('success', 'Form submitted successfully!');
});
