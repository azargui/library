<?php

namespace App\Http\Controllers;

use App\Mail\BookMail;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailBookController extends Controller
{
    public function __invoke(Request $request, Book $book)
    {
        /** @var User $user */
        $user = $request->user();

        Mail::to($user->email)->send(new BookMail($user->name, $book));

        return redirect()->back()->with('success', 'Book information sent to ' . $user->email . '.');
    }
}
