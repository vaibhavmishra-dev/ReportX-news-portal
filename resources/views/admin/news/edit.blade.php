
@extends('admin.layout')

@section('title', 'Edit News | ReportX')
@section('page-heading', 'Edit News')

@section('content')

<div style="max-width:800px; background:white; padding:30px; border-radius:10px;">

    <h2 style="margin-bottom:25px;">Update News Article</h2>

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.news.update', $news->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>News Title</label>
        <input type="text" name="title"
               value="{{ old('title', $news->title) }}" required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Select Category</label>
        <select name="category_id" required
                style="width:100%; padding:12px; margin:10px 0 20px;">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Short Description</label>
        <textarea name="description" rows="3"
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('description', $news->description) }}</textarea>

        <label>Full News Content</label>
        <textarea name="content" rows="8" required
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('content', $news->content) }}</textarea>
<label style="display:block; margin:10px 0;">
    <input type="checkbox" name="is_pinned" value="1"
        {{ old('is_pinned', $news->is_pinned) ? 'checked' : '' }}>
    Pin this News (Show as Important News)
</label>

<p style="color:#6b7280; font-size:13px; margin-bottom:20px;">
    Pinned news will appear before normal news on the homepage.
</p>
        <label>Current Image</label>

        @if($news->image)
            <div style="margin:10px 0 20px;">
                <img src="{{ asset('storage/' . $news->image) }}"
                     alt="Current News Image"
                     style="width:180px; height:110px; object-fit:cover;">
            </div>
        @else
            <p>No image uploaded.</p>
        @endif

        <label>Choose New Image (Optional)</label>
        <input type="file" name="image" accept="image/*"
               style="display:block; margin:12px 0 25px;">

        <button type="submit"
                style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:5px; cursor:pointer;">
            Update News
        </button>

        <a href="{{ route('admin.news.index') }}"
           style="margin-left:15px; text-decoration:none; color:#374151;">
            Cancel
        </a>

    </form>

</div>

@endsection
