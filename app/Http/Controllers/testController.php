<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class testController extends Controller
{
    public function index()
    {
        $Cute = [
    [
        'author' => 'Lionel Messi',
        'message' => 'The best decisions aren’t made with your mind, but with your instinct.',
        'time' => '5 minutes ago'
    ],
    [
        'author' => 'Cristiano Ronaldo',
        'message' => 'Your love makes me strong, your hate makes me unstoppable.',
        'time' => '1 hour ago'
    ],
    [
        'author' => 'Kylian Mbappé',
        'message' => 'You should always believe in yourself and never give up.',
        'time' => '3 hours ago'
    ],
    [
        'author' => 'Neymar Jr.',
        'message' => 'The secret is to always believe you can make it.',
        'time' => 'Yesterday'
    ],
    [
        'author' => 'Mohamed Salah',
        'message' => 'Always work hard, stay humble, and never stop learning.',
        'time' => '2 days ago'
    ],
];
        return view('Home');
    }
}
