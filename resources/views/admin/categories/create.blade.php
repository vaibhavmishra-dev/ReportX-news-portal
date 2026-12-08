
@extends('admin.layout')

@section('title', 'Add Category | ReportX')

@section('page-heading', 'Add New Category')

@section('content')

    <div style="max-width:650px; background:white; padding:30px; border-radius:10px;">

        <h2 style="margin-bottom:25px;">Create Category</h2>

        @if($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:12px; margin-bottom:20px; border-radius:5px;">
                <ul style="padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.store') }}" method="POST">

            @csrf

            <label>Category Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Example: Technology"
                   required
                   style="width:100%; padding:12px; margin:10px 0 20px; border:1px solid #d1d5db; border-radius:5px;">

            <label>Description (Optional)</label>

            <textarea name="description"
                      rows="4"
                      placeholder="Write category description..."
                      style="width:100%; padding:12px; margin:10px 0 20px; border:1px solid #d1d5db; border-radius:5px;">{{ old('description') }}</textarea>

            <button type="submit"
                    style="background:#dc2626; color:white; border:none; padding:12px 20px; border-radius:5px; cursor:pointer;">
                Save Category
            </button>

            <a href="{{ route('admin.categories.index') }}"
               style="margin-left:15px; color:#374151; text-decoration:none;">
                Cancel
            </a>

        </form>

    </div>

@endsection
