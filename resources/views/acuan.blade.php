@extends('layouts/app')
@section('title', 'acuan ')
@section('judul_utama', 'acuan ')
@section('judul_sub', 'List')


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
                    <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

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

    <div class="modal fade" role="dialog" id="frm_user">
        <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        <p id="title_frm"></p>
                    </h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body" style="padding-bottom:2px;">
                    <form role="form" id="form_users" autocomplete="off" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <!-- text input -->

                        <div class="row">

                            <div class="form-group" style="width: 100%;">
                                <label>Judul</label><span class="label label-danger pull-right nama_error"></span>
                                <input type="text" class="form-control" name="nama" id="nama" value=""
                                    placeholder="Judul" autocomplete="off" />
                            </div>

                            <div class="form-group">
                                <label>Satuan Kerja</label><span
                                    class="label label-danger pull-right nama_satker_error"></span>
                                <select class="form-control" name="id_satker" id="id_satker">
                                    <option value="" disabled selected>--Pilih Satuan Kerja--</option>
                                    @if (!empty($satker))
                                        @foreach ($satker as $s)
                                            <option value="{{ $s->id_satker }}">{{ $s->kode_satker }} -
                                                {{ $s->nama_satker }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>Isi Acuan</label><span class="label label-danger pull-right acuan_error"></span>
                                <input type="text" class="form-control" name="acuan" id="acuan" value=""
                                    placeholder="Isi Acuan" autocomplete="off" />
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>No Dokumen</label>
                                <span class="label label-danger pull-right no_dokumen_error"></span>
                                <input type="text" class="form-control" name="no_dokumen" id="no_dokumen"
                                    placeholder="No Dokumen" value="" autocomplete="off" />
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>Edisi</label>
                                <span class="label label-danger pull-right edisi_error"></span>
                                <input type="number" class="form-control" name="edisi" id="edisi" placeholder="Edisi"
                                    value="" autocomplete="off" />
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>Revisi</label>
                                <span class="label label-danger pull-right revisi_error"></span>
                                <input type="text" class="form-control" name="revisi" id="revisi"
                                    placeholder="Revisi" value="" autocomplete="off" />
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>Tanggal Efektif</label>
                                <span class="label label-danger pull-right tgl_efektif_error"></span>
                                <input type="text" class="form-control datepicker" name="tgl_efektif"
                                    id="tgl_efektif" placeholder="Tanggal Efektif" value=""
                                    autocomplete="off" />
                                <script>
                                    $(function() {
                                        $('.datepicker').datetimepicker({
                                            format: 'Y-m-d',
                                            mask: true,
                                            formatMask: 'd-m-Y',
                                            timepicker: false,
                                            autoclose: true,
                                            todayHighlight: true
                                        });
                                    });
                                </script>
                            </div>

                            <div class="form-group" style="width: 100%;">
                                <label>Type</label>
                                <span class="label label-danger pull-right revisi_error"></span>
                                <select class="form-control" name="type" id="type">
                                    <option value="" disabled selected>--Pilih Type--</option>
                                    <option value="pengujian">Pengujian</option>
                                    <option value="kalibrasi">Kalibrasi</option>
                                </select>
                            </div>

                        </div>


                </div>
                <div class="modal-footer" style="margin-top:1px;">
                    <input type="hidden" name="id" id="id">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_save">Save</button>
                </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class="box box-success">
        <div class="box-header">
            <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Acuan </button></a>

        </div>
        <div class="card-body">
            <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>
            <div class="table-responsive">
                <table id="example88" class="table table-bordered table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                            <th style="text-align:center; width:5%">No.</th>
                            <th style="text-align:center; width:20%">Judul</th>
                            <th style="text-align:center; width:15%">Satuan Kerja</th>
                            <th style="text-align:center; width:15%">Isi Acuan</th>
                            <th style="text-align:center; width:15%">Type</th>
                            <th style="text-align:center; width:15%">No Dokumen</th>
                            <th style="text-align:center; width:5%">Edisi</th>
                            <th style="text-align:center; width:5%">Revisi</th>
                            <th style="text-align:center; width:15%">Tanggal Efektif</th>
                            <th style="text-align:center; width:15%">Action</th>
                        </tr>
                    </thead>
                    <tbody class="pos-rel">
                        <?php
                        $i = 1;
                        
                        if (!empty($acuan)) {
                            foreach ($acuan as $n) {
                                $info = '';
                        
                                $info = $n->id . 'Þ' . $n->nama . 'Þ' . $n->id_satker . 'Þ' . $n->acuan . 'Þ' . $n->no_dokumen .'Þ' . $n->edisi .'Þ' . $n->revisi . 'Þ' . $n->tgl_efektif . 'Þ' . $n->type;
                        
                                echo '<tr>';
                                echo '<td class="td-toggle-details pos-rel">
                                                                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                                                                      		</td>';
                                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                echo '<td style="vertical-align: middle;">' . $n->nama . '</td>';
                                echo '<td style="vertical-align: middle;">' . $n->nama_satker . '</td>';
                                echo '<td style="vertical-align: middle;">' . $n->acuan . '</td>'; //<img src="'.$n->acuan.'" alt="">
                                echo '<td style="vertical-align: middle;">' . $n->type . '</td>'; 
                                echo '<td style="vertical-align: middle;">' . $n->no_dokumen . '</td>';
                                echo '<td style="vertical-align: middle; text-align:center;">' . $n->edisi . '</td>';
                                echo '<td style="vertical-align: middle; text-align:center;">' . $n->revisi . '</td>';
                                echo '<td style="vertical-align: middle; text-align:center;">' . (!empty($n->tgl_efektif) ? date('d-m-Y', strtotime($n->tgl_efektif)) : '-') . '</td>';
                                echo '<td align="center" style="vertical-align: middle;">
                                                							<a href="#" title="Edit" id="' .
                                    $info .
                                    '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
                                                							<a href="#" title="Delete" id="' .
                                    $n->id .
                                    '" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>

                </table>
            </div>

        </div>

    </div>


    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>

    <script type="text/javascript">
        $("#success-alert").hide();
        $("input").attr("autocomplete", "off");

        $('.yes_del').click(function() {
            var id = $('#del_id').val();
            var url = "{{ URL('acuan/hapus') }}";
            $.ajax({
                data: {
                    id_del: id,
                    _token: "{{ csrf_token() }}",
                },
                url: url,
                type: "POST",
                success: function(response) {
                    $('#confirm_del').modal('hide');
                    $("#id_text").html('<b>Success,</b> Data telah dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        $("#success-alert").alert('close');
                        location.reload();
                    });
                }
            });

        });



        $('.yes_save').click(function() {
            var id = $('#id').val();
            var nama = $('#nama').val();
            var acuan = $('#acuan').val();
            var id_satker = $('#id_satker').val();
            var no_dokumen = $('#no_dokumen').val();
            var edisi = $('#edisi').val();
            var revisi = $('#revisi').val();
            var tgl_efektif = $('#tgl_efektif').val();
            var type = $('#type').val();

            $('.nama_error').text('');
            $('.acuan_error').text('');

            if (nama <= 0 || nama == '') {
                $('.nama_error').text('Nama harus diisi');
                return false;
            }

            var dt = $('#form_users').serialize();
            var url = "{{ URL('acuan/store') }}";

            $.ajax({
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    nama: nama,
                    id_satker: id_satker,
                    acuan: acuan,
                    no_dokumen: no_dokumen,
                    edisi : edisi,
                    revisi: revisi,
                    tgl_efektif: tgl_efektif,
                    type: type
                },
                type: 'POST',
                url: url,
                success: function(response) {
                    if (response == 'taken') {
                        $('.kode_lab_error').text('acuan sudah digunakan');
                        return false;
                    }
                    if (response > 0) {

                        $('#frm_user').modal('hide');
                        $("#id_text").html('<b>Success,</b> Data telah disimpan');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                        });
                    }
                }
            })
        });

        $('.add_user').click(function() {
            $('.kode_lab_error').text('');
            $('.nama_error').text('');
            $('.ket_error').text('');
            $('#id').val('');
            $('#form_users').find("input[type=text], select").val("");
            $('#frm_user').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#title_frm").text("Add Acuan ");
            $('#frm_user').modal('show');
        });
        $(function() {
            $('#example88').dataTable({
                responsive: true
            });
        });
        $(document).on('click', '.edit_user', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('.kode_lab_error').text('');
            $('.nama_error').text('');
            $('#form_users').find("input[type=text], select").val("");
            var val = $(this).get(0).id;
            var dt = val.split('Þ');
            $('#id').val(dt[0]);
            $('#nama').val(dt[1]);
            $('#id_satker').val(dt[2]);
            $('#acuan').val(dt[3]);
            $('#no_dokumen').val(dt[4]);
            $('#edisi').val(dt[5]);
            $('#revisi').val(dt[6]);
            $('#tgl_efektif').val(dt[7]);
            $('#type').val(dt[8]);

            $('#frm_user').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#title_frm").text("Edit Acuan ");
            $('#frm_user').modal('show');
        });

        $(document).on('click', '.del_user', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var val = $(this).get(0).id;
            $('#del_id').val(val);
            $('#confirm_del').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#confirm_del").modal('show');
        });
    </script>
@endsection
