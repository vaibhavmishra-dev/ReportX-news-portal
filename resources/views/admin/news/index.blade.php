
@extends('admin.layout')

@section('title', 'Manage News | ReportX')

@section('page-heading', 'Manage News')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h2>All News</h2>
            <p style="color:#6b7280; margin-top:5px;">Manage your news articles.</p>
        </div>

        <a href="{{ route('admin.news.create') }}"
           style="background:#dc2626; color:white; padding:12px 18px; text-decoration:none; border-radius:5px;">
            + Add News
        </a>

    </div>

    @if(session('success'))
        <p style="background:#dcfce7; color:#166534; padding:12px; margin-bottom:20px; border-radius:5px;">
            {{ session('success') }}
        </p>
    @endif

    <div style="background:white; padding:20px; border-radius:10px; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse; text-align:left;">

            <thead>
                <tr style="border-bottom:2px solid #e5e7eb;">
                    <th style="padding:12px;">ID</th>
                    <th style="padding:12px;">Title</th>
                    <th style="padding:12px;">Category</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($news as $item)

                    <tr style="border-bottom:1px solid #e5e7eb;">

                        <td style="padding:12px;">{{ $item->id }}</td>

                        <td style="padding:12px;">{{ $item->title }}</td>

                        <td style="padding:12px;">
                            {{ $item->category->name ?? 'No Category' }}
                        </td>

                        <td style="padding:12px;">
                            {{ $item->is_published ? 'Published' : 'Draft' }}
                        </td>

                        <td style="padding:12px; white-space:nowrap;">

                            <a href="{{ route('admin.news.edit', $item->id) }}"
                               style="color:#2563eb; text-decoration:none;">
                                Edit
                            </a>

                            <form action="{{ route('admin.news.destroy', $item->id) }}"
                                  method="POST" style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this news?')"
                                        style="background:#dc2626; color:white; border:none; padding:7px 10px; margin-left:8px; cursor:pointer;">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:#6b7280;">
                            No news found. Add your first news article.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection
