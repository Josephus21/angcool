@extends('layouts.blog')

@section('content')

<h2>About — Photo Gallery</h2>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:15px;">
    @for ($i = 1; $i <= 12; $i++)
        <div style="border-radius:12px; overflow:hidden;">
            <img src="/images/gallery/img{{ $i }}.jpg" style="width:100%; height:200px; object-fit:cover;">
        </div>
    @endfor
</div>

@endsection
