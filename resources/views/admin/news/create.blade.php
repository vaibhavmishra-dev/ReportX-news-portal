
@extends('admin.layout')

@section('title', 'Add News | ReportX')

@section('page-heading', 'Add New News')

@section('content')

<div style="max-width:800px; background:white; padding:30px; border-radius:10px;">

    <h2 style="margin-bottom:25px;">Create News Article</h2>

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>News Title</label>
        <input type="text" name="title"
               value="{{ old('title') }}"
               placeholder="Enter news title" required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Select Category</label>
        <select name="category_id" required
                style="width:100%; padding:12px; margin:10px 0 20px;">
            <option value="">Choose Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Short Description</label>
        <textarea name="description" rows="3"
                  placeholder="Write a short summary..."
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('description') }}</textarea>
<label style="display:block; margin-bottom:10px;">
    <input type="checkbox" name="is_pinned" value="1"
        {{ old('is_pinned') ? 'checked' : '' }}>
    Pin this News (Show as Important News)
</label>

<p style="color:#6b7280; font-size:13px; margin-bottom:20px;">
    Pinned news will appear before normal news on the homepage.
</p>
        <label>Full News Content</label>
        <textarea name="content" rows="8" required
                  placeholder="Write complete news here..."
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('content') }}</textarea>

        <label>News Image (Maximum 2 MB)</label>
        <input type="file" name="image" accept="image/*"
               style="display:block; margin:12px 0 25px;">

        <button type="submit"
                style="background:#dc2626; color:white; border:none; padding:12px 22px; border-radius:5px; cursor:pointer;">
            Publish News
        </button>

        <a href="{{ route('admin.news.index') }}"
           style="margin-left:15px; text-decoration:none; color:#374151;">
            Cancel
        </a>

    </form>

</div>

@endsection
