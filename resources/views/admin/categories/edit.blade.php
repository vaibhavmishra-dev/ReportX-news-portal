
@extends('admin.layout')

@section('title', 'Edit Category | ReportX')

@section('page-heading', 'Edit Category')

@section('content')

<div style="max-width:650px; background:white; padding:30px; border-radius:10px;">

    <h2 style="margin-bottom:25px;">Edit Category</h2>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Category Name</label>

        <input type="text"
               name="name"
               value="{{ old('name', $category->name) }}"
               required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Description</label>

        <textarea name="description"
                  rows="4"
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('description', $category->description) }}</textarea>

        <button type="submit"
                style="background:#dc2626; color:white; border:none; padding:12px 20px; cursor:pointer;">
            Update Category
        </button>

        <a href="{{ route('admin.categories.index') }}"
           style="margin-left:15px;">
            Cancel
        </a>

    </form>

</div>

@endsection
