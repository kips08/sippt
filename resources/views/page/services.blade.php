@extends('layouts.public')
@section('title','Layanan')
@section('isi')
<div class="container-login100">
    <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
        <h3 style="color:#1a9ed6;">
            {{ $pages ? $pages->title : 'Layanan' }}
        </h3>
        {!! $pages ? $pages->content : '' !!}
    </div>
    <div class="login100-more">
        @include('page.img_right')
    </div>
</div>
@endsection