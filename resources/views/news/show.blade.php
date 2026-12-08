
@extends('layouts.public')

@section('title', $news->title . ' | ReportX')

@section('content')

<div style="max-width:850px; margin:auto; background:white; padding:30px; border-radius:10px;">

    <a href="/" style="color:#dc2626; text-decoration:none;">
        &larr; Back to Home
    </a>

    <p style="color:#dc2626; font-weight:bold; margin-top:25px;">
        {{ $news->category->name ?? 'General' }}
    </p>

    <h1 style="font-size:32px; color:#111827; margin:12px 0;">
        {{ $news->title }}
    </h1>

    <p style="color:#9ca3af; margin-bottom:25px;">
        Published on {{ $news->created_at->format('d M Y') }}
    </p>

    @if($news->image)
        <img
            src="{{ asset('storage/' . $news->image) }}"
            alt="{{ $news->title }}"
            style="width:100%; max-height:450px; object-fit:cover; border-radius:8px; margin-bottom:25px;"
        >
    @endif

    @if($news->description)
        <h3 style="font-size:18px; margin-bottom:15px;">
            {{ $news->description }}
        </h3>
    @endif

    <div style="font-size:16px; line-height:1.9; color:#374151; white-space:pre-line;">
        {{ $news->content }}
    </div>

</div>

@endsection
