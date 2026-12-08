
@extends('admin.layout')

@section('title', 'Dashboard | ReportX')

@section('page-heading', 'Dashboard Overview')

@section('content')

    <h1>Welcome to ReportX CMS</h1>

    <p style="color: #6b7280; margin-top: 8px;">
        Manage your news and website content from here.
    </p>

    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    ">

        <div style="background: white; padding: 25px; border-radius: 10px;">
            <h3>Total News</h3>
            <h1 style="margin-top: 15px; color: #dc2626;">
                {{ $totalNews }}
            </h1>
        </div>

        <div style="background: white; padding: 25px; border-radius: 10px;">
            <h3>Categories</h3>
            <h1 style="margin-top: 15px; color: #2563eb;">
                {{ $totalCategories }}
            </h1>
        </div>

        <div style="background: white; padding: 25px; border-radius: 10px;">
            <h3>Published News</h3>
            <h1 style="margin-top: 15px; color: #16a34a;">
                {{ $publishedNews }}
            </h1>
        </div>

    </div>

@endsection
