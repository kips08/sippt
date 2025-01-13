@extends('layouts/app')
@section('title','Pages')
@section('judul_utama','Pages')
@section('judul_sub','List')
@section('isi')

<style type="text/css">
    .row * {
        box-sizing: border-box;
    }

    .kotak_judul {
        border-bottom: 1px solid #fff;
        padding-bottom: 2px;
        margin: 0;
    }

    .box-header {
        color: #444;
        display: block;
        padding: 10px;
        position: relative;
    }

    .breadcrumb {
        float: right;
        background: transparent;
    }
</style>

<div class="modal fade" role="dialog" id="confirm_del">
    <div class="modal-dialog" style="width:400px">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
            </div>
            <div class="modal-body">
                <h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>
                {{ csrf_field() }}
                <input type="hidden" id="del_id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_del">Delete</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" role="dialog" id="frm_pages">
    <div class="modal-dialog modal-lg" style="width:80%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>
                <h4 class="modal-title">Add Page</h4>
            </div>
            <div class="modal-body" style="padding-bottom:2px;">
                <form role="form" id="form_pages">
                    {{ csrf_field() }}
                    <input type="hidden" id="old_id" name="old_id">
                    <!-- text input -->
                    <div class="row">
                        <div class="form-group">
                            <label>Code</label><span class="label label-danger pull-right code_error"></span>
                            <input type="text" class="form-control" name="code" id="code" placeholder="Code">
                        </div>
                        <div class="form-group">
                            <label>Menu</label><span class="label label-danger pull-right menu_error"></span>
                            <input type="text" class="form-control" name="menu" id="menu" placeholder="menu">
                        </div>
                        <div class="form-group">
                            <label>Title</label><span class="label label-danger pull-right title_error"></span>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Title">
                        </div>
                        <div class="form-group">
                            <label>Content</label><span class="label label-danger pull-right content_error"></span>
                            <textarea id="content" class="form-control" name="content"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_save">Save</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="box box-success">
    <div class="box-header">
        <a href="#"><button class="btn btn-success add"><i class="fa fa-plus"></i> Add Page</button></a>
    </div>
    <div class="box-body">
        <div class='alert alert-info alert-dismissable' id="success-alert">

            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
            <div id="id_text"><b>Welcome</b></div>
        </div>
        <table id="data-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="text-align:center; width:4%">No.</th>
                    <th style="text-align:center; width:33%">Menu</th>
                    <th style="text-align:center; width:33%">Code</th>
                    <th style="text-align:center; width:33%">Title</th>
                    <th style="text-align:center; width:30%">Action</th>
                    <!-- <th style="text-align:center; width:30%">Action</th> -->
                </tr>
            </thead>
        </table>
    </div>
</div>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>
<script src="{{ asset('node_modules/tinymce/tinymce.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#success-alert").hide();
        tinymce.init({
            selector: '#content',
            menubar: "file insert edit view fornat",
            toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | outdent indent | image | code',
            plugins: "image code",
            images_upload_handler: function(blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', '/pages/upload');
                var token = '{{ csrf_token() }}';
                xhr.setRequestHeader("X-CSRF-Token", token);
                xhr.onload = function() {
                    var json;
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    json = JSON.parse(xhr.responseText);

                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                };
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            }
        });
        // DataTable
        var t = $("#data-table").DataTable({
            ajax: "{{ URL('pages/list') }}",
            columns: [{
                    data: "id",
                    name: "id"
                },
                {
                    data: "menu",
                    name: "menu"
                },
                {
                    data: "code",
                    name: "code"
                },
                {
                    data: "title",
                    name: "title"
                },
            ],
            columnDefs: [{
                targets: 4,
                data: null,
                defaultContent: '<button id="edit" class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button>&nbsp;<button id="delete" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button>'
            }],
            order: [
                [1, 'asc']
            ]
        });
        t.on('order.dt search.dt', function() {
            t.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        // Edit Form
        $('#data-table tbody').on('click', 'button#edit', function() {
            var row = t.row($(this).parents('tr')).data();
            var url = "{{ URL('pages/detail') }}";
            $('.title_error').text('');
            $('.content_error').text('');
            $.ajax({
                data: {
                    id: row.id
                },
                url: url,
                type: "GET",
                success: function(e) {
                    $('#code').val(e.code).prop('readonly', true);
                    $('#menu').val(e.menu).prop('readonly', true);
                    $('#title').val(e.title);
                    $('#old_id').val(e.id);
                    tinymce.get('content').setContent(e.content);
                    $('#frm_pages').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#frm_pages').modal('show');
                }
            });
        });
        // Delete Confirmation
        $('#data-table tbody').on('click', 'button#delete', function() {
            var data = t.row($(this).parents('tr')).data();
            $('#del_id').val(data.id);
            $('#confirm_del').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#confirm_del").modal('show');
        });
        // Delete Action
        $('.yes_del').click(function() {
            var id = $('#del_id').val();
            var url = "{{ URL('pages/destroy') }}";
            $.ajax({
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}",
                },
                url: url,
                type: "POST",
                success: function(response) {
                    t.ajax.reload();
                    $('#confirm_del').modal('hide');
                    $("#id_text").html('<b>Success,</b> Data telah dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        $("#success-alert").alert('close');
                    });
                }
            });
        });
        // Button Add
        $('.add').click(function() {
            $('#old_id').val('');
            $('#code').val('').prop('readonly', false);
            $('#menu').val('').prop('readonly', false);
            $('#title').val('');
            tinymce.get('content').setContent('');
            $('#content').html('');
            $('.code_error').text('');
            $('.menu_error').text('');
            $('.title_error').text('');
            $('.content_error').text('');
            $('#frm_pages').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#frm_pages').modal('show');
        });
        // Save Action
        $('.yes_save').click(function() {
            var menu = $('#menu').val();
            var kode = $('#code').val();
            var judul = $('#title').val();
            var isi = tinymce.get('content').getContent();
            $('.code_error').text('');
            $('.menu_error').text('');
            $('.title_error').text('');
            $('.content_error').text('');

            if (kode == '') {
                $('.code_error').text('Kode harus diisi');
                return false;
            }
            if (kode == '') {
                $('.menu_error').text('Menu harus diisi');
                return false;
            }
            if (judul == '') {
                $('.title_error').text('Title harus diisi');
                return false;
            }
            if (!isi.trim()) {
                $('.content_error').text('Content harus diisi');
                return false;
            } else {
                $('#content').html(isi);
            }
            var dt = $('#form_pages').serialize();
            var url = "{{ URL('pages/store') }}";

            $.ajax({
                data: dt,
                type: 'POST',
                url: url,
                success: function(response) {
                    if (response) {
                        t.ajax.reload();
                        $('#frm_pages').modal('hide');
                        $("#id_text").html('<b>Success,</b> Data telah disimpan');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                        });
                    }
                }
            });
        });
    });
</script>
@endsection