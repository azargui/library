<?php

namespace App\Http\Controllers;

use App\Mail\BookMail;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailBookController extends Controller
{
    public function __invoke(Book $book){
        $user = auth()->user();

        $email = $user->email;
        $name = $user->name;
        Mail::to($email)
        ->send(new BookMail($name, $book));
    }
}
