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
@php $modalId = 'sop-'.$page->id; @endphp

<li style="border-bottom:1px dashed #bcbcbc;padding:10px 0">
    <img src="{{ url('assets/theme_home/img/jpg.svg') }}" style="width:10%">
    <button type="button"
            class="btn btn-link p-0 kt-widget4__title"
            data-toggle="modal"
            data-target="#{{ $modalId }}">
        {{ $page->title }}
    </button>
</li>

<div class="modal fade"
     id="{{ $modalId }}"
     tabindex="-1"
     role="dialog"
     aria-labelledby="label-{{ $modalId }}">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="label-{{ $modalId }}">
                    {{ $page->title }}
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <img src="{{ asset($page->content) }}" width="100%">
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

<!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('hide.bs.modal', '.modal', function () {
    $(this).find('.close').blur();
});

$(document).on('hidden.bs.modal', '.modal', function () {
    document.activeElement.blur();
});
</script>
@endsection