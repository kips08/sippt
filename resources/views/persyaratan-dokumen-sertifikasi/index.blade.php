@extends('layouts.app')
@section('title', 'Persyaratan Dokumen Sertifikasi')
@section('judul_utama', 'Persyaratan Dokumen Sertifikasi')
@section('judul_sub', 'List')
@section('isi')
<style>
    .select2-container .select2-selection--single {
        height: 38px; /* sama dengan input Bootstrap */
        padding: 6px 12px;
    }

    .select2-selection__rendered {
        line-height: 24px;
    }

    .select2-selection__arrow {
        height: 38px;
    }
</style>
    <div class="card">
        <div class="card-body">
            @if (Session::has('success'))
                <div class='alert alert-info alert-dismissable alertt'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ Session::get('success') }}
                </div>
            @endif

            @if (Session::has('error'))
                <div class='alert alert-danger alert-dismissable alertt'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ Session::get('error') }}
                </div>
            @endif

            {{-- class alert-danger or alert-info --}}
            <div id="general-alert" class='' style="display: none;">
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <span id="message-reponse"></span>
            </div>


            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <button class="btn btn-success float-right" data-toggle="modal" data-target="#add-modal">
                        <span class="fa fa-plus"></span> Tambah Syarat Dokumen
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="add-modal" tabindex="-1" aria-labelledby="add-modal-label"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="add-modal-label">Tambah Syarat Dokumen</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="/persyaratan-dokumen-sertifikasi" method="POST" id="add-form">
                                        @csrf

                                        <input type="hidden" id="id_satuankerja" name="id_satuankerja" value='{{$idsatker}}'>

                                        <div class="form-group">
                                            <label for="id_sub_jns_sertifikasi">Jenis Sertifikasi</label>
                                            <div class="form-line" >
                                                <select type="text" class="form-control select2" id="id_sub_jns_sertifikasi" name="id_sub_jns_sertifikasi" style="width: 100%;">
                                                    <option value="" selected>Pilih Jenis Sertifikasi</option>
                                                    @foreach ($jenis_sertifikasi as $js)
                                                        <option value="{{$js->id}}">{{$js->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                             <span class="text-danger" id="id_sub_jns_sertifikasi_error"></span>
                                        </div>

                                        <div class="form-group">
                                            <label for="Dokumen">Dokumen</label>
                                            <input type="text" class="form-control" id="name" name="name">
                                            <span class="text-danger" id="name_error"></span>
                                        </div>

                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="btn-add">Tambah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="edit-modal-label" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Edit Syarat Dokumen</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="PUT" id="metode-edit-form">

                                <input type="hidden" id="edit_id" name="id">
                                {{-- <input type="hidden" id="edit_id_satuankerja" name="id_satuankerja" value='{{$idsatker}}'> --}}

                                <div class="form-group">
                                    <label for="edit_id_sub_jns_sertifikasi">Jenis Sertifikasi</label>
                                    <div class="form-line" >
                                        <select type="text" class="form-control select2" id="edit_id_sub_jns_sertifikasi" name="id_sub_jns_sertifikasi" style="width: 100%;">
                                            <option value="">Pilih Jenis Sertifikasi</option>
                                            @foreach ($jenis_sertifikasi as $js)
                                                <option value="{{$js->id}}">{{$js->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                        <span class="text-danger" id="edit_id_sub_jns_sertifikasi_error"></span>
                                </div>

                                <div class="form-group">
                                    <label for="Dokumen">Dokumen</label>
                                    <input type="text" class="form-control" id="edit_name" name="name">
                                    <span class="text-danger" id="edit_name_error"></span>
                                </div>

                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary btn-update">Update</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row pt-3">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="syarat-sertifikasi-table"
                            class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align:center; width:17%">No</th>
                                    {{-- <th style="text-align:center; width:17%">Satuan Kerja</th> --}}
                                    <th style="text-align:center; width:35%">Jenis Sertifikasi</th>
                                    <th style="text-align:center; width:35%">Dokumen</th>
                                    <th style="text-align:center; width:10%">Action</th>
                                </tr>
                            </thead>

                            <tbody class="pos-rel">
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script type="text/javascript">

        $(document).ready(function() {

            // agar alert berhasil dapat tertutup secara otomatis dalam 3 detik
            setTimeout(function() {
                $('.alertt').fadeTo(500, 0).slideUp(500, function(){
                    // $(this).remove();
                });
            }, 3000);

            // untuk tooltip
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (el) {
                return new bootstrap.Tooltip(el)
            })

            // agar selec2 berjalan di dalam modal
            $('#id_sub_jns_sertifikasi').select2({
                dropdownParent: $('#add-modal')
            });

            // agar selec2 berjalan di dalam modal
            $('#edit_id_sub_jns_sertifikasi').select2({
                dropdownParent: $('#edit-modal')
            });

            let dataTable;
            dataTable = $("#syarat-sertifikasi-table").dataTable({
                Response: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('persyaratan-dokumen-sertifikasi/data') }}",
                },
                columns: [{
                        data: null,
                        sortable: false,
                        width: '5%'
                    },
                    // {
                    //     data: 'satker_desc'
                    // },
                    {
                        data: 'jenis_sertifikasi'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'action',
                        render: function(data, type, row) {
                            return `
                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-success btn-edit mr-2 btn-sm" data-toggle="modal" data-target="#edit-modal" value="${row.id}" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                        <span class="fa fa-edit"></span>
                                    </button>
                                    <button class="btn btn-danger btn-delete btn-sm" value="${row.id}" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete">
                                        <span class="fa fa-trash">
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
                    $('td:eq(0)', nRow).css('text-align', 'center');
                }
            });

            $('#syarat-sertifikasi-table tbody').on('click', '.btn-delete', function() {
                let id = $(this).val();
                $.ajax({
                    url: `/persyaratan-dokumen-sertifikasi/${id}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        dataTable.api().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        alert('An error occurred while processing your request');
                    }
                });
            })

            $('#syarat-sertifikasi-table tbody').on('click', '.btn-edit', function() {

                $('#edit_name').val("");
                $("#edit_id_sub_jns_sertifikasi").val("").trigger("change");
                $('#edit_id').val("");

                let id = $(this).val();
                $.ajax({
                    url: `/persyaratan-dokumen-sertifikasi/${id}`,
                    type: 'GET',
                    success: function(data) {

                        setTimeout(() => {
                            $('#edit_name').val(data.name);
                            $("#edit_id_sub_jns_sertifikasi").val(data.id_sub_jns_sertifikasi).trigger("change");
                            $('#edit_id').val(data.id);
                        }, 1000);

                    },
                    error: function(xhr) {
                        alert('An error occurred while fetching the data');
                    }
                });
            })

            $('#btn-add').click(function() {
                let name = $('#name')
                let id_sub_jns_sertifikasi = $('#id_sub_jns_sertifikasi')

                let state = true;

                if (id_sub_jns_sertifikasi.val() == '') {
                    $('#id_sub_jns_sertifikasi_error').html('Jenis Sertifikasi harus dipilih')
                    state = false;
                } else{
                    $('#id_sub_jns_sertifikasi_error').html('')
                }

                if (name.val() == '') {
                    $('#name_error').html('Dokumen tidak boleh kosong')
                    state = false;
                }else{
                    $('#name_error').html('')
                }

                if( state == false){
                    return false;
                }

                $('#add-form').submit();
            });

            $('.btn-update').click(function() {
                let id = $('#edit_id').val()
                let name = $('#edit_name')
                let id_sub_jns_sertifikasi = $('#edit_id_sub_jns_sertifikasi')

                let state = true;

                if (id_sub_jns_sertifikasi.val() == '') {
                    $('#edit_id_sub_jns_sertifikasi_error').html('Jenis Sertifikasi harus dipilih')
                    state = false;
                } else{
                    $('#edit_id_sub_jns_sertifikasi_error').html('')
                }

                if (name.val() == '') {
                    $('#edit_name_error').html('Dokumen tidak boleh kosong')
                    state = false;
                }else{
                    $('#edit_name_error').html('')
                }

                if( state == false){
                    return false;
                }

                $.ajax({
                    url: `/persyaratan-dokumen-sertifikasi/${id}`,
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name: name.val(),
                        id_sub_jns_sertifikasi: id_sub_jns_sertifikasi.val()
                    },
                    success: function(data) {
                        dataTable.api().ajax.reload(null, false);

                        let componentGeneralAlert = document.getElementById("general-alert");
                        componentGeneralAlert.className = "alert alert-info alert-dismissable";
                        $('#message-reponse').html('Data behasil diupdate');
                        componentGeneralAlert.style.display = "block";
                        componentGeneralAlert.style.opacity = 1;
                        setTimeout(function() {
                            $('#general-alert').fadeTo(500, 0).slideUp(500, function(){
                            });
                        }, 3000);

                    },
                    error: function(xhr) {
                        // alert('An error occurred while fetching the data');
                        let componentGeneralAlert = document.getElementById("general-alert");
                        componentGeneralAlert.className = "alert alert-danger alert-dismissable";
                        $('#message-reponse').html('Data gagal diupdate');
                        componentGeneralAlert.style.display = "block";
                        componentGeneralAlert.style.opacity = 1;
                        setTimeout(function() {
                            $('#general-alert').fadeTo(500, 0).slideUp(500, function(){
                            });
                        }, 3000);

                    }
                });

                $('#edit-modal').modal('hide');
            });
        });
    </script>
@endsection
