
@extends('admin.layout')

@section('title', 'Manage Categories | ReportX')

@section('page-heading', 'Manage Categories')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2>All Categories</h2>
            <p style="color:#6b7280; margin-top:5px;">Manage your news categories.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           style="background:#dc2626; color:white; padding:12px 18px; text-decoration:none; border-radius:5px;">
            + Add Category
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
                    <th style="padding:12px;">#</th>
                    <th style="padding:12px;">Category Name</th>
                    <th style="padding:12px;">Slug</th>
                    <th style="padding:12px;">Description</th>
                    <th style="padding:12px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr style="border-bottom:1px solid #e5e7eb;">

                        <td style="padding:12px;">{{ $category->id }}</td>

                        <td style="padding:12px;">{{ $category->name }}</td>

                        <td style="padding:12px;">{{ $category->slug }}</td>

                        <td style="padding:12px;">{{ $category->description ?? '—' }}</td>

                        <td style="padding:12px; white-space:nowrap;">

                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                               style="color:#2563eb; text-decoration:none;">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this category?')"
                                        style="background:#dc2626; color:white; border:none; padding:7px 10px; margin-left:8px; cursor:pointer;">
                                    Delete
                                </button>
                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:#6b7280;">
                            No categories found. Add your first category.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection
