
@extends('layouts.public')

@section('title', 'ReportX - Latest News')

@section('content')
<div style="margin-bottom:30px;">
    <h2 style="font-size:22px; margin-bottom:15px;">Browse Categories</h2>

    <div style="display:flex; flex-wrap:wrap; gap:10px;">

        <a href="/"
           style="padding:9px 18px; background:#dc2626; color:white; border-radius:20px; text-decoration:none;">
            All News
        </a>

        @foreach($categories as $category)
            <a href="/?category={{ $category->slug }}"
               style="padding:9px 18px; background:#e5e7eb; color:#374151; border-radius:20px; text-decoration:none;">
                {{ $category->name }}
            </a>
        @endforeach

    </div>
</div>

    <div style="margin-bottom:30px;">
        <h1 style="font-size:32px; color:#111827;">
            Latest News
        </h1>

        <p style="color:#6b7280; margin-top:8px;">
            Stay informed with the latest updates from ReportX.
        </p>
    </div>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));
        gap:25px;
    ">

        @forelse($news as $item)

            <article style="
                background:white;
                border-radius:10px;
                overflow:hidden;
                box-shadow:0 2px 10px rgba(0,0,0,0.06);
            ">

                @if($item->image)
                   <img src="{{ asset('storage/' . $item->image) }}"
     alt="{{ $item->title }}"
     style="width:100%; height:190px; object-fit:contain;">
                @else
                    <div style="
                        height:190px;
                        background:#e5e7eb;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        color:#6b7280;
                    ">
                        No Image Available
                    </div>
                @endif

                <div style="padding:20px;">
                    @if($item->is_pinned)
    <span style="
        display:inline-block;
        background:#dc2626;
        color:white;
        padding:5px 12px;
        border-radius:4px;
        font-size:11px;
        font-weight:bold;
        margin-bottom:12px;
    ">
        PINNED
    </span>
@endif

                    <p style="
                        color:#dc2626;
                        font-size:13px;
                        font-weight:bold;
                        margin-bottom:10px;
                    ">
                        {{ $item->category->name ?? 'General' }}
                    </p>

                    <h2 style="font-size:20px; margin-bottom:10px;">
                        {{ $item->title }}
                    </h2>

                    <p style="color:#6b7280; line-height:1.6;">
                        {{ $item->description ?? Str::limit($item->content, 110) }}
                    </p>

                    <p style="color:#9ca3af; font-size:13px; margin-top:15px;">
                        {{ $item->created_at->format('d M Y') }}
                    </p>
                    <a href="{{ route('news.show', $item->slug) }}"
   style="display:inline-block; margin-top:15px; color:#dc2626; font-weight:bold; text-decoration:none;">
    Read More →
</a>

                </div>

            </article>

        @empty

            <p style="color:#6b7280;">
                No news articles available right now.
            </p>

        @endforelse

    </div>

    <div style="margin-top:30px;">
        {{ $news->links() }}
    </div>

@endsection
