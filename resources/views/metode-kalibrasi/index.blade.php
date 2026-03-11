@extends('layouts.app')
@section('title', 'Metode Kalibrasi')
@section('judul_utama', 'Metode')
@section('judul_sub', 'Kalibrasi')
@section('isi')
    <div class="card">
        <div class="card-body">
            @if (Session::has('success'))
                <div class='alert alert-info alert-dismissable'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ Session::get('success') }}
                </div>
            @endif

            @if (Session::has('error'))
                <div class='alert alert-danger alert-dismissable'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ Session::get('error') }}
                </div>
            @endif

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
                        Tambah Metode
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="add-modal" tabindex="-1" aria-labelledby="add-modal-label"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="add-modal-label">Tambah Metode Kalibrasi</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="/metode/kalibrasi" method="POST" id="metode-form">
                                        @csrf
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama">
                                            <span id="nama-error"></span>
                                        </div>

                                        <div class="form-group">
                                            <label for="metode">Metode</label>
                                            <input type="text" class="form-control" id="metode" name="metode">
                                            <span id="metode-error"></span>
                                        </div>

                                        <input type="hidden" name="type" value="kalibrasi">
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
                            <h5 class="modal-title" id="edit-modal-label">Edit Metode Kalibrasi</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="PUT" id="metode-edit-form">
                                <div class="form-group">
                                    <label for="nama">Judul</label>
                                    <input type="text" class="form-control" id="edit-nama" name="nama">
                                    <span id="edit-nama-error"></span>
                                </div>

                                <div class="form-group">
                                    <label for="metode">Isi Metode</label>
                                    <input type="text" class="form-control" id="edit-metode" name="metode">
                                    <span id="edit-metode-error"></span>
                                </div>

                                <input type="hidden" name="type" value="kalibrasi">
                                <input type="hidden" name="id" id="edit-id">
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
                        <table id="metode-table"
                            class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
                            <thead>
                                <tr>
                                    <th style="text-align:center; width:17%">No</th>
                                    <th style="text-align:center; width:17%">Judul</th>
                                    <th style="text-align:center; width:17%">Satuan Kerja</th>
                                    <th style="text-align:center; width:17%">Isi Metode</th>
                                    <th style="text-align:center; width:17%">Action</th>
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
            let dataTable;
            dataTable = $("#metode-table").dataTable({
                Response: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('metode/kalibrasi/data') }}",
                },
                columns: [{
                        data: null,
                        sortable: false,
                        width: '5%'
                    },
                    {
                        data: 'nama'
                    },
                    {
                        data: 'satker_desc'
                    },
                    {
                        data: 'metode'
                    },
                    {
                        data: 'action',
                        render: function(data, type, row) {
                            return `
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-success btn-edit mr-2" data-toggle="modal" data-target="#edit-modal" value="${row.id}">Edit</button>
                                    <button class="btn btn-danger btn-delete" value="${row.id}">Delete</button>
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

            $('#metode-table tbody').on('click', '.btn-delete', function() {
                let id = $(this).val();
                $.ajax({
                    url: `/metode/${id}/delete`,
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

            $('#metode-table tbody').on('click', '.btn-edit', function() {
                let id = $(this).val();
                $.ajax({
                    url: `/metode/${id}/show`,
                    type: 'GET',
                    success: function(data) {
                        $('#edit-nama').val(data.nama);
                        $('#edit-metode').val(data.metode);
                        $('#edit-id').val(data.id);
                    },
                    error: function(xhr) {
                        alert('An error occurred while fetching the data');
                    }
                });
            })

            $('#btn-add').click(function() {
                let nama = $('#nama')
                let metode = $('#metode')

                if (nama.val() == '') {
                    $('#nama-error').html('Nama tidak boleh kosong')
                    return false
                }

                if (metode.val() == '') {
                    $('#metode-error').html('Metode tidak boleh kosong')
                    return false
                }

                $('#metode-form').submit();
            });

            $('.btn-update').click(function() {
                let nama = $('#edit-nama')
                let metode = $('#edit-metode')
                let id = $('#edit-id').val()

                if (nama.val() == '') {
                    $('#edit-nama-error').html('Nama tidak boleh kosong')
                    return false
                }

                if (metode.val() == '') {
                    $('#edit-metode-error').html('Metode tidak boleh kosong')
                    return false
                }

                $.ajax({
                    url: `/metode/${id}`,
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        nama: nama.val(),
                        metode: metode.val()
                    },
                    success: function(data) {
                        dataTable.api().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        alert('An error occurred while fetching the data');
                    }
                });

                $('#edit-modal').modal('hide');
            });
        });
    </script>
@endsection
