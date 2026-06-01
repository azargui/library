@extends('mails.layout')

@section('title', 'Book Details — BiblioLaravel')

@section('content')
    <div class="header">
        <h1 style="color:#4f46e5; margin:0;">📚 Book Details</h1>
    </div>

    <div class="content">
        <p>Hello <strong>{{ $name }}</strong>,</p>
        <p>Here is the information about the book you requested:</p>

        <table style="width:100%; border-collapse:collapse; margin:16px 0; font-size:14px;">
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; width:35%; background:#f9fafb; border:1px solid #e5e7eb;">Title</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->designation }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Author</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->auteur }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Publisher</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->editeur }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Category</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->categorie }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Type</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->type }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Language</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $book->langue }}</td>
            </tr>
            <tr>
                <td style="padding:10px 12px; font-weight:bold; color:#4b5563; background:#f9fafb; border:1px solid #e5e7eb;">Price</td>
                <td style="padding:10px 12px; border:1px solid #e5e7eb;"><strong>{{ number_format($book->prix, 2) }} €</strong></td>
            </tr>
        </table>

        @if ($book->description)
            <p><strong>Description:</strong><br>
            <span style="color:#374151;">{{ $book->description }}</span></p>
        @endif

        <div style="text-align:center; margin:24px 0;">
            <a href="{{ route('book.show', $book->id) }}" class="button">View Book Page</a>
        </div>

        <p style="color:#6b7280; font-size:13px;">
            This email was sent because you requested book details from BiblioLaravel.<br>
            Best regards, <strong>BiblioLaravel Team</strong>
        </p>
    </div>
@endsection
