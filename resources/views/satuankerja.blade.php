@extends('layouts/app')
@section('title', 'Satuan Kerja')
@section('judul_utama', 'Satuan Kerja')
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
                    {{-- <h4 class="modal-title">Add Satuan Kerja</h4> --}}
                    <h4 class="modal-title">
                        <p id="title_frm"></p>
                    </h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body" style="padding-bottom:2px;">

                    <form role="form" id="form_users" autocomplete="off">
                        {{ csrf_field() }}
                        <!-- text input -->

                        <div class="row">
                            <div class="form-group">
                                <label>Kode Satuan Kerja</label><span
                                    class="label label-danger pull-right kode_satker_error">
                                </span>
                                <input type="text" class="form-control" name="kode_satker" id="kode_satker"
                                    value="" placeholder="Kode Satuan Kerja" autocomplete="off" />
                                <input type="hidden" value="" name="id_satker" id="id_satker">
                            </div>

                            <div class="form-group">
                                <label>Nama Satuan Kerja</label><span
                                    class="label label-danger pull-right nama_satker_error">
                                </span>
                                <input type="text" class="form-control" name="nama_satker" id="nama_satker"
                                    value="" placeholder="Nama Satuan Kerja" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Alamat Satuan Kerja</label><span
                                    class="label label-danger pull-right nama_satker_error">
                                </span>
                                <input type="text" class="form-control" name="alamat" id="alamat" value=""
                                    placeholder="alamat" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Singkatan</label><span class="label label-danger pull-right nama_satker_error">
                                </span>
                                <input type="text" class="form-control" name="singkatan" id="singkatan" value=""
                                    placeholder="Singkatan" autocomplete="off" />
                            </div>

                            <div class="form-group" style="display:none;">
                                <label>Negara *</label><span class="label label-danger pull-right nama_satker_error">
                                </span>
                                <select name="negara" id="negara" class="form-control area " data-dependent="provinsi">
                                    <option value="" disabled>Pilih Negara</option>
                                    @if (!empty($negara))
                                        @foreach ($negara as $n)
                                            <option value="{{ $n->ID }}" @if($n->ID == 62) selected @endif>{{ $n->nama_negara }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div id="g_provinsi" class="form-group">
                                <label>Provinsi *</label><span class="label label-danger pull-right nama_satker_error">
                                </span>
                                <select name="provinsi" id="provinsi" class="form-control area "
                                    data-dependent="kabupaten">
                                    <option value="" disabled selected>Memuat Provinsi...</option>
                                </select>
                            </div>

                            <div id="g_kabupaten" class="form-group">
                                <label>Kabupaten/Kota *</label><span
                                    class="label label-danger pull-right nama_satker_error">
                                </span>
                                <select name="kabupaten" id="kabupaten" class="form-control area ">
                                    <option value="" disabled selected>Pilih Kabupaten/Kota</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>KAN</label><span class="label label-danger pull-right kan_error">
                                </span>
                                <input type="text" class="form-control" name="kan" id="kan" value=""
                                    placeholder="KAN" autocomplete="off" />
                                <span class="label label-danger pull-right">1 : Terdaftar 0 : Belum Terdaftar
                                </span>

                            </div>

                            <div id="g_kabupaten" class="form-group">
                                <label>Survey</label><span class="label label-danger pull-right nama_satker_error">
                                </span>
                                <input type="text" name="survey" id="survey" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Tipe Keuangan</label>
                                <span class="label label-danger pull-right keuangan-error">
                                </span>
                                <select name="keuangan" id="keuangan" class="form-control">
                                    <option value="" disabled selected>Pilih Type Keuangan</option>
                                    <option value="PNBP">PNBP</option>
                                    <option value="BLU">BLU</option>
                                </select>
                                </span>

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
            <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Satuan
                    Kerja</button></a>

        </div>
        <div class="card-body">
            <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>
            <div class="table-responsive">
                <table id="example88" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                            <th style="text-align:center; width:5%">No.</th>
                            <th style="text-align:center; width:15%">Kode Satuan Kerja</th>
                            <th style="text-align:center; width:35%">Nama Satuan Kerja</th>
                            <th style="text-align:center; width:35%">Singkatan</th>
                            <th style="text-align:center; width:35%">Alamat</th>
                            <th style="text-align:center; width:25%">KAN</th>
                            <th style="text-align:center; width:25%">Type</th>

                            <th style="text-align:center; width:25%">Action</th>
                        </tr>
                    </thead>
                    <tbody class="pos-rel">
                        <?php
                        $i = 1;
                        if (!empty($satker)) {
                            foreach ($satker as $n) {
                                $info = '';
                        
                                $info = $n->id_satker . 'Þ' . $n->kode_satker . 'Þ' . $n->nama_satker . 'Þ' . $n->kan . 'Þ' . $n->singkatan . 'Þ' . $n->alamat . 'Þ' . $n->id_negara . 'Þ' . $n->id_provinsi . 'Þ' . $n->id_kabupaten . 'Þ' . $n->survey . 'Þ' . $n->keuangan;
                        
                                // $kan =
                                $kan = '';
                                if ($n->kan == 1) {
                                    $kan = 'Terdaftar';
                                } else {
                                    $kan = 'Belum Terdaftar';
                                }
                                echo '<tr>';
                                echo '<td class="td-toggle-details pos-rel">
                                                                                                                                               			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                                                                                                                                              	</td>';
                                echo '<td align="center" style="vertical-align: middle; width: 5%;">' . $i++ . '.</td>';
                                echo '<td style="vertical-align: middle; width: 10%;">' . $n->kode_satker . '</td>';
                                echo '<td style="vertical-align: middle; width: 20%;">' . $n->nama_satker . '</td>';
                                echo '<td style="vertical-align: middle; width: 10%;">' . $n->singkatan . '</td>';
                                echo '<td style="vertical-align: middle; width: 20%;">' . $n->alamat . '</td>';
                        
                                echo '<td style="vertical-align: middle; width: 10%;">' . $kan . '</td>';
                                echo '<td style="vertical-align: middle; width: 10%;">' . $n->keuangan . '</td>';
                        
                                echo '<td align="center" style="vertical-align: middle; width: 10%;">
                                                                                                                        
                                                                                                                        			<a href="#" title="Edit" id="' .
                                    $info .
                                    '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
                                                                                                                        			<a href="#" title="Delete" id="' .
                                    $n->id_satker .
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


    <script src="{{ url('assets/js/jquery.mask.min.js') }}"></script>
    <script type="text/javascript">
        $("#success-alert").hide();
        $("input").attr("autocomplete", "off");

        function isJsonObject(strData) {
            try {
                JSON.parse(strData);
            } catch (e) {
                return false;
            }
            return true;
        }
        $(document).ready(function() {
            // Auto-select Indonesia and load provinces
            $('#negara').val(62);
            $("#g_provinsi").show();
            $("#g_kabupaten").show();
            
            // Load provinces automatically
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{ route('area') }}",
                method: "POST",
                data: {
                    select: 'negara',
                    value: 62,
                    dependent: 'provinsi',
                    _token: _token
                },
                success: function(result) {
                    if (!isJsonObject(result)) {
                        $('#provinsi').html(result);
                    }
                }
            });
            
            $('.area').change(function() {
                //alert('demo');
                if ($(this).val() != '') {
                    var select = $(this).attr('id');
                    //alert('demo');
                    var value = $(this).val();
                    var dependent = $(this).data('dependent');
                    var _token = $('input[name="_token"]').val();
                    $.ajax({
                        url: "{{ route('area') }}",
                        method: "POST",
                        data: {
                            select: select,
                            value: value,
                            dependent: dependent,
                            _token: _token
                        },
                        success: function(result) {
                            if (isJsonObject(result)) {
                                var koord = JSON.parse(result);
                                $('#lat').val(koord.lat);
                                $('#lot').val(koord.long);
                            } else {
                                $('#' + dependent).html(result);
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            console.log(XMLHttpRequest);
                        }
                    });
                }
            });
            $('#negara').change(function() {
                $('#provinsi').val(' ');
                $('#kota').val(' ');

                var id = $(this).val();
                //console.log(id);
                if (id == 62) {
                    $("#g_provinsi").show();
                    $("#g_kabupaten").show();
                } else {
                    $("#g_provinsi").hide();
                    $("#g_kabupaten").hide();
                }

            });
        });
        $('#provinsi').change(function() {
            $('#kota').val('');
        });
        $('.del_user').click(function() {
            var val = $(this).get(0).id;
            $('#del_id').val(val);
            $('#confirm_del').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#confirm_del").modal('show');
        });

        $('.yes_del').click(function() {
            var id = $('#del_id').val();
            var url = "{{ URL('satuankerja/hapus') }}";
            $.ajax({
                data: {
                    id_satker: id,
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
            var id_satker = $('#id_satker').val();
            var kode_satker = $('#kode_satker').val();
            var nama_satker = $('#nama_satker').val();
            var kan = $('#kan').val();
            var alamat = $('#alamat').val();
            $('.kode_satker_error').text('');
            $('.nama_satker_error').text('');

            if (kode_satker <= 0 || kode_satker == '') {
                $('.kode_satker_error').text('Kode Satuan Kerja harus diisi');
                return false;
            }
            if (nama_satker <= 0 || nama_satker == '') {
                $('.nama_satker_error').text('Nama Satuan Kerja harus diisi');
                return false;
            }

            if (nama_satker == '') {
                $('.kan_error').text('KAN harus diisi');
                return false;
            }

            var dt = $('#form_users').serialize();
            var url = "{{ URL('satuankerja/store') }}";

            $.ajax({
                data: dt,
                type: 'POST',
                url: url,
                success: function(response) {
                    if (response == 'taken') {
                        $('.kode_satker_error').text('Kode Satuan Kerja sudah digunakan');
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
            $('.kode_satker_error').text('');
            $('.nama_satker_error').text('');
            $('.kan_error').text('');
            $('#id_satker').val('');
            $('#form_users').find("input[type=text], select").val("");
            
            // Set Indonesia as default and load provinces
            $('#negara').val(62);
            $("#g_provinsi").show();
            $("#g_kabupaten").show();
            
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{ route('area') }}",
                method: "POST",
                data: {
                    select: 'negara',
                    value: 62,
                    dependent: 'provinsi',
                    _token: _token
                },
                success: function(result) {
                    if (!isJsonObject(result)) {
                        $('#provinsi').html(result);
                    }
                }
            });
            
            $('#frm_user').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#title_frm").text("Add Satuan Kerja");
            $('#frm_user').modal('show');
        });

        $(function() {
            $('#example88').dataTable({
                responsive: true
            });
        });

        $('.edit_user').click(function() {
            var _token = $('input[name="_token"]').val();
            $('.kode_satker_error').text('');
            $('.nama_satker_error').text('');
            $('#form_users').find("input[type=text], select").val("");
            var val = $(this).get(0).id;
            var dt = val.split('Þ');
            $('#id_satker').val(dt[0]);
            $('#kode_satker').val(dt[1]);
            $('#nama_satker').val(dt[2]);
            $('#kan').val(dt[3]);
            $('#singkatan').val(dt[4]);
            $('#alamat').val(dt[5]);
            $('#survey').val(dt[9]);
            $('#keuangan').val(dt[10]);

            // Always show province and city fields
            $("#g_provinsi").show();
            $("#g_kabupaten").show();
            
            $('#negara').val(dt[6]);
            
            // Always load provinces for Indonesia (62)
            $.ajax({
                url: "{{ route('area') }}",
                method: "POST",
                data: {
                    select: 'negara',
                    value: 62,
                    dependent: 'provinsi',
                    _token: _token
                },
                success: function(result) {
                    if (!isJsonObject(result)) {
                        $('#provinsi').html(result);
                        $('#provinsi').val(dt[7]);
                        
                        // Load kabupaten
                        $.ajax({
                            url: "{{ route('area') }}",
                            method: "POST",
                            data: {
                                select: 'provinsi',
                                value: dt[7],
                                dependent: 'kabupaten',
                                _token: _token
                            },
                            success: function(result2) {
                                if (!isJsonObject(result2)) {
                                    $('#kabupaten').html(result2);
                                    $('#kabupaten').val(dt[8]);
                                }
                            }
                        });
                    }
                }
            });

            $('#frm_user').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#title_frm").text("Edit Satuan Kerja");
            $('#frm_user').modal('show');
        });
    </script>
@endsection
