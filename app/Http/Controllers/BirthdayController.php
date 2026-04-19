<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BirthdayPage;
use Illuminate\Support\Str;

class BirthdayController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email
        ]);

        $url_slug = Str::slug($user->name . '-' . uniqid());
        $page_content = "<h1>Happy Birthday, {$user->name}!</h1>";

        BirthdayPage::create([
            'user_id' => $user->id,
            'url_slug' => $url_slug,
            'page_content' => $page_content
        ]);

        return response()->json(['url' => url('/api/birthday/' . $url_slug)], 201);
    }

    public function show($slug)
    {
        $birthdayPage = BirthdayPage::where('url_slug', $slug)->firstOrFail();
        return view('birthday', ['content' => $birthdayPage->page_content]);
    }
}