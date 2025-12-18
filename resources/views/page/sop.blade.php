@extends('layouts.public')
@section('title','SOP')
@section('isi')
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
<div class="container-login100">
    <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
        <h3 style="color:#1a9ed6;">
            SOP
        </h3>
        @if($pages)
        <ul>
            @foreach($pages as $page)
            <li style="border-bottom: 1px dashed #bcbcbc; padding-bottom:10px; padding-top: 10px;">
                <img src="{{url('assets/theme_home/img/jpg.svg')}}" style="width: 10%;" alt="">
                <a href="#" class="kt-widget4__title" data-toggle="modal" role="button" data-target="#sop-{{ $page->id }}">
                    {{ $page->title }}
                </a>
            </li>
            <div class="modal fade" id="sop-{{ strtolower($page->id) }}" tabindex="-1" role="dialog" aria-labelledby="sopModalLabel1" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="sopModalLabel1">{{ $page->title }}</h5>
                        </div>
                        <div class="modal-body">
                            <a href="{{ asset($page->content) }}" target="_blank"><img src="{{ asset($page->content) }}" alt="" width="100%" /></a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </ul>
        @endif
    </div>
    <div class="login100-more">
        @include('page.img_right')
    </div>
</div>
<!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
@endsection