@extends('layouts/app2')
@section('title', 'Pengajuan')
@section('judul_utama', 'Pengajuan')
@section('isi')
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

    <div class="modal fade" role="dialog" id="confirm_edit">
        <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Data</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <form role="form" id="form_users2" autocomplete="off">
                        {{ csrf_field() }}
                        <!-- text input -->

                        <div class="row">
                            <div class="form-group">
                                <div class="row align-items-center">
                                    <div class="col-4">
                                        <label>Jenis Sample</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <select id="nama_bahan2" name="nama_bahan2" class="form-control">
                                            <option value="" disabled>Jenis Sample</option>
                                            <option value="cair">cair</option>
                                            <option value="padat">padat</option>
                                            <option value="gas">gas</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Detail Jenis Sample</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="detail_nama_bahan2" name="detail_nama_bahan2" class="form-control" pattern="[A-Za-z0-9\s]+" title="Hanya huruf dan angka">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Keterangan Sample</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="ket_sample2" name="ket_sample2" class="form-control" pattern="[A-Za-z0-9\s]+" title="Hanya huruf dan angka">
                                        <input type="hidden" id="id_sample2" name="id_sample2" class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Acuan</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="txtacuan2" name="txtacuan2" class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Metode Pengujian</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="kl_name_metode2" name="kl_name_metode2"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Baku Mutu</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="bakumutu2" name="bakumutu2" class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Keterangan Lainnya</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="keterangan2" name="keterangan2" class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Lokasi</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="lokasi2" name="lokasi2" class="form-control">
                                    </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Titik Koordinat</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="latlot" name="latlot" class="form-control">
                                    </div>
                                </div>
                                <!-- <div class="row align-items-center" style="margin-top: 20px;">
                                    <div class="col-4">
                                        <label>Lot</label><span
                                            class="label label-danger pull-right total_tarif_error"></span>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="latlot2" name="latlot2" class="form-control">
                                    </div>
                                </div> -->


                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_edit">Simpan</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <?php
    $ceksample = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->first();
    $jml_sample = $ceksample->count;
    ?>
    <div role="main" class="main-content">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card dcard">
                    <div class="card-body px-1 px-md-3">

                        <div class="card-body">
                            <div id="smartwizard-1" class="d-none mx-n3 mx-sm-auto">
                                <ul class="mx-auto">
                                    <li class="wizard-progressbar"></li><!-- the progress line connecting wizard steps -->

                                    <li>
                                        <a href="#step-1">
                                            <span class="step-title">
                                                1
                                            </span>

                                            <span class="step-title-done">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        </a>

                                        <span class="step-description">
                                            Deskripsi Pengujian
                                        </span>
                                    </li>


                                    <li>
                                        <a href="#step-2">
                                            <span class="step-title">
                                                2
                                            </span>
                                            <span class="step-title-done">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        </a>

                                        <span class="step-description">
                                            Pemilihan Sample
                                        </span>
                                    </li>


                                    <li>
                                        <a href="#step-3">
                                            <span class="step-title">
                                                3
                                            </span>

                                            <span class="step-title-done">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        </a>

                                        <span class="step-description">
                                            Pemilihan Parameter
                                        </span>
                                    </li>


                                    <li>
                                        <a href="#step-4">
                                            <span class="step-title">
                                                4
                                            </span>

                                            <span class="step-title-done">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        </a>

                                        <span class="step-description">
                                            Proses Order
                                        </span>
                                    </li>
                                </ul>


                                <div class="px-2 py-2 mb-12">
                                    <div id="step-1">
                                        <div class="row">
                                            <div class="col-12">
                                            </div>
                                        </div>

                                    </div>
                                    <div id="step-2">
                                        <div class="row">
                                            <div class="col-12">

                                                <div class="card" style="display:none;">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                            </div>
                                                        </div> <!-- wizard container -->
                                                    </div> <!-- wizard container -->
                                                </div>
                                                <div class="card" style="display:none;">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <label> Acuan Peraturan :</label>
                                                                <input type="text" class="form-control" name="acuan"
                                                                    id="acuan" value="{{ $pengajuan->acuan }}"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-lg-6">

                                                                <form role="form" id="form_users">
                                                                    {{ csrf_field() }}
                                                                    <!-- text input -->
                                                                    <input type="hidden" name="periode" id="periode"
                                                                        value="{{ $pengajuan->periode }}">
                                                                    <input type="hidden" name="titik" id="titik"
                                                                        value="{{ $pengajuan->qty_pengujian }}">
                                                                    <input type="hidden" name="acuan" id="acuan"
                                                                        value="{{ $pengajuan->acuan }}">
                                                                    <input type="hidden" name="id_jenis" id="id_jenis"
                                                                        value="{{ $pengajuan->kode_uji }}">

                                                                    <input type="hidden" name="id_pengajuan"
                                                                        id="id_pengajuan" value="{{ @$id_pengajuan }}">
                                                                    <span
                                                                        class="label label-danger pull-right al_prs_error"></span>

                                                                    <div class="row align-items-center">
                                                                        <div class="col-4">
                                                                            <label>Jenis Sample</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <select id="nama_bahan" name="nama_bahan"
                                                                                class="form-control">
                                                                                <option value="" disabled>Jenis
                                                                                    Sample</option>
                                                                                <option value="cair">cair</option>
                                                                                <option value="padat">padat</option>
                                                                                <option value="gas">gas</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Detail Jenis Sample</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <input type="text" id="detail_nama_bahan"
                                                                                name="detail_nama_bahan" class="form-control" pattern="[A-Za-z0-9\s]+" title="Hanya huruf dan angka">
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Keterangan Sample</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <input type="text" id="ket_sample"
                                                                                name="ket_sample" class="form-control" pattern="[A-Za-z0-9\s]+" title="Hanya huruf dan angka">
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Acuan</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <!-- <input type="text" id="txtacuan"
                                                                                name="txtacuan" class="form-control"> -->
                                                                            <select id="txtacuan"
                                                                                name="txtacuan"
                                                                                class="form-control select2" style="width: 100%">
                                                                                <option value="-"  selected>--
                                                                                    Pilih Acuan --</option>
                                                                            </select>

                                                                            <script>
                                                                                $(document).ready(function() {
                                                                                    $('#txtacuan').select2({
                                                                                        placeholder: "-- Pilih Acuan --",
                                                                                        allowClear: true,
                                                                                        ajax: {
                                                                                            url: '/acuan/list',
                                                                                            dataType: 'json',
                                                                                            delay: 250,
                                                                                            data: function(params) {
                                                                                                console.log(params)
                                                                                                var query = {
                                                                                                    search: params.term,
                                                                                                    satker_id: '{{ $satker }}',
                                                                                                    type: 'pengujian'
                                                                                                }
                                                                                                return query;
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                });
                                                                            </script>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Metode</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <select id="kl_name_metode"
                                                                                name="kl_name_metode"
                                                                                class="form-control select2"style="width: 100%">
                                                                                <option value="-"  selected>--
                                                                                    Pilih Metode Pengujian --</option>
                                                                            </select>

                                                                            <script>
                                                                                $(document).ready(function() {
                                                                                    $('#kl_name_metode').select2({
                                                                                        placeholder: "-- Pilih Metode Pengujian --",
                                                                                        allowClear: true,
                                                                                        ajax: {
                                                                                            url: '/metode/list',
                                                                                            dataType: 'json',
                                                                                            delay: 250,
                                                                                            data: function(params) {
                                                                                                var query = {
                                                                                                    search: params.term,
                                                                                                    satker_id: '{{ $satker }}',
                                                                                                    type: 'pengujian'
                                                                                                }
                                                                                                return query;
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                });
                                                                            </script>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Baku Mutu</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <input type="text" id="bakumutu"
                                                                                name="bakumutu" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <div class="row align-items-center"
                                                                        style="margin-top: 20px;">
                                                                        <div class="col-4">
                                                                            <label>Keterangan Lainnya</label><span
                                                                                class="label label-danger pull-right total_tarif_error"></span>
                                                                        </div>
                                                                        <div class="col-8">
                                                                            <input type="text" id="keterangan"
                                                                                name="keterangan" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="sample_satker"
                                                                        id="sample_satker" value="{{ $satker }}">
                                                                    <span
                                                                        class="label label-danger pull-right al_prs_error"></span>
                                                            </div>
                                                            <div class="col-lg-6">

                                                                <div class="row align-items-center"
                                                                    style="margin-top: 20px;">
                                                                    <div class="col-4">
                                                                        <label>Lokasi <span
                                                                                style="color:red;font-weight:none;font-size:11px">
                                                                                (* Khusus Modul Sampling)</span>
                                                                        </label><span
                                                                            class="label label-danger pull-right total_tarif_error"></span>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <input type="text" id="lokasi"
                                                                            name="lokasi" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="row align-items-center"
                                                                    style="margin-top: 20px;">
                                                                    <div class="col-4">
                                                                        <label>Titik Koordinat <span
                                                                                style="color:red;font-weight:none;font-size:11px">
                                                                                (* Khusus Modul
                                                                                Sampling)</span></label><span
                                                                            class="label label-danger pull-right total_tarif_error"></span>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <input type="text" id="latlot"
                                                                            name="latlot" class="form-control" placeholder="Lat : xxxx atau S : xxxxxx">
                                                                    </div>
                                                                </div>
                                                                <!-- <div class="row align-items-center"
                                                                    style="margin-top: 20px;">
                                                                    <div class="col-4">
                                                                        <label>Lat <span
                                                                                style="color:red;font-weight:none;font-size:11px">
                                                                                (* Khusus Modul
                                                                                Sampling)</span></label><span
                                                                            class="label label-danger pull-right total_tarif_error"></span>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <input type="text" id="latlot"
                                                                            name="latlot" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="row align-items-center"style="margin-top: 20px;">
                                                                    <div class="col-4">

                                                                        <label>Lot <span
                                                                                style="color:red;font-weight:none;font-size:11px">
                                                                                (* Khusus Modul
                                                                                Sampling)</span></label><span
                                                                            class="label label-danger pull-right total_tarif_error"></span>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <input type="text" id="latlot2"
                                                                            name="latlot2" class="form-control">
                                                                        <input type="hidden" id="qty"
                                                                            name="qty" class="form-control"
                                                                            value="1">
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                            <div class="mb-2 mb-sm-0">
                                                                <button type="button"
                                                                    class="btn btn-primary text-95 radius-round border-2 brc-black-tp10 yes_save"
                                                                    id="yes_save"><i class="fa fa-plus"></i>Tambah
                                                                    Sample</button>


                                                            </div>

                                                            </form>
                                                        </div>
                                                    </div>
                                                    <!-- /.col-md-6 -->
                                                </div>

                                                <div class="card-body">
                                                    <div class="row">
                                                        <!-- list parameter yang sudah dipilih -->
                                                        <div class="col-md-12">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:20%">Jenis
                                                                            Sample.</th>
                                                                        <th style="text-align:center; width:20%">Detail Jenis
                                                                            Sample.</th>
                                                                        <th style="text-align:center; width:20%">Keterangan
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:10%">Acuan</th>
                                                                        <th style="text-align:center; width:10%">Metode
                                                                            Pengujian</th>
                                                                        <th style="text-align:center; width:10%;">Baku
                                                                            Mutu</th>
                                                                        <th style="text-align:center; width:10%">Keterangan
                                                                            Lainnya</th>
                                                                        <th style="text-align:center; width:12%">Lokasi
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Titik Koordinat </th>
                                                                        <!-- <th style="text-align:center; width:10%">Lot </th> -->

                                                                        <th style="text-align:center; width:20%">Action
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    $total = 0;
                                                                    if (!empty($param)) {
                                                                        foreach ($param as $n) {
                                                                            $info = '';
                                                                            $info = $n->id_sample . 'Þ' . $n->id_pengajuan . 'Þ' . $n->acuan . 'Þ' . $n->ket_sample . 'Þ' . $n->keterangan . 'Þ' . $n->lokasi . 'Þ' . $n->latlot . 'Þ' . $n->latlot2 . 'Þ' . $n->kl_name_metode . 'Þ' . $n->bakumutu . 'Þ' . $n->nama_bahan . 'Þ' . $n->detail_nama_bahan;
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->nama_bahan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->detail_nama_bahan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->acuan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->kl_name_metode . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->bakumutu . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->keterangan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $n->lokasi . '</td>';
                                                                    
                                                                            echo '<td style="vertical-align: middle;">' . $n->latlot . '</td>';
                                                                            // echo '<td style="vertical-align: middle;">' . $n->latlot2 . '</td>';
                                                                    
                                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                                                                                        										<a href="#" title="Edit" id="' .
                                                                                $info .
                                                                                '" class="edit_user"><button class="btn btn-xs btn-info mb-1"><i class="fa fa-edit-o"></i> Edit</button></a>			
                                                                                                                                        										<a href="#" title="Delete" id="' .
                                                                                $n->id_sample .
                                                                                '" class="del_user"><button class="btn btn-xs btn-danger mb-1"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>


                                    <div id="step-3" class="text-center">
                                        <h3 class="font-light text-primary my-4">
                                            Select Payment Method
                                        </h3>

                                    </div>


                                    <div id="step-4" class="text-center">
                                        <h3 class="text-400 text-success mt-4"> Congrats! </h3>
                                        Your product is ready to ship! Click finish to continue!
                                    </div>
                                </div>
                            </div><!-- /#smartwizard-1 -->
                        </div><!-- /.card-body -->


                    </div><!-- /.card-body -->
                </div><!-- /.card -->
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.col -->
    </div><!-- /.row -->


    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <link href="{{ url('css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <script>
        document.getElementById("ket_sample").addEventListener("input", function(e) {
            this.value = this.value.replace(/[^a-zA-Z0-9 ]/g, '');
        });
        document.getElementById("ket_sample2").addEventListener("input", function(e) {
            this.value = this.value.replace(/[^a-zA-Z0-9 ]/g, '');
        });
        $(document).ready(function() {
            $(function() {
                form_prop = $("#new_prop").show();
                form_prop.steps({
                    headerTag: "h3",
                    bodyTag: "fieldset",
                    transitionEffect: "slideLeft",
                    onStepChanging: function(event, currentIndex, newIndex) {

                        if (currentIndex == 2) {
                            form_prop.on('keyDown', function(event) {
                                const key = event
                                    .key; // "ArrowRight", "ArrowLeft", "ArrowUp", or "ArrowDown"
                                if (key == "ArrowRight" || key == "ArrowLeft") {
                                    event.preventDefault(); // Disable Next and previous
                                }
                            });
                        }
                    }
                });
            });
            var stepCount = $('#smartwizard-1').find('li > a').length
            var left = (100 / (stepCount * 2))
            $('#smartwizard-1').find('.wizard-progressbar').css({
                left: left + '%',
                right: left + '%'
            })

            // enable wizard
            var selectedStep = 1
            $('#smartwizard-1').smartWizard({
                    theme: 'circles',
                    useURLhash: false,
                    showStepURLhash: false,
                    autoAdjustHeight: true,
                    transitionSpeed: 150,

                    //errorSteps: [0,1],
                    disabledSteps: [0, 2, 3],
                    selected: selectedStep,
                    toolbarSettings: {
                        toolbarPosition: 'bottom', // none, top, bottom, both
                        toolbarButtonPosition: 'right', // left, right
                        showNextButton: false, // show/hide a Next button
                        showPreviousButton: false, // show/hide a Previous button
                        toolbarExtraButtons: [
                            $(
                                '<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px" disabled><i class="fa fa-arrow-left mr-15" ></i> Sebelumnya </button>'
                                ),

                            $(
                                '<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>'
                                )
                            .on('click', function() {
                                var id_pengajuan = $('#id_pengajuan').val();
                                _token = "{{ csrf_token() }}";
                                //console.log(id_pengajuan);
                                var ceksample = <?php echo $jml_sample; ?>;
                                if (ceksample == 0 || ceksample == '') {
                                    alert('Sample tidak boleh kosong');
                                    return false
                                }
                                $("#submit").attr("disabled", true);
                                //alert(id_pengajuan);	
                                $.ajax({
                                    url: "{{ url('sample/submit') }}",
                                    method: "POST",
                                    data: {
                                        id_pengajuan: id_pengajuan,
                                        _token: _token
                                    },
                                    success: function(response) {
                                        var form = '';
                                        var url = "{{ URL('parameteruji') }}/" +
                                            id_pengajuan;
                                        //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                                        $("#submit").attr("disabled", false);
                                        window.open(url, '_self');


                                    },
                                });
                            }),

                            $(
                                '<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>'
                                )
                            .on('click', function() {
                                alert('Finish');
                            }),
                        ]
                    }
                })
                .removeClass('d-none') // initially it is hidden, and we show it after it is properly rendered
                .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
                    // move the progress bar by increasing its size (width)
                    var progress = parseInt((stepNumber + 1) * 100 / stepCount)
                    var halfStepWidth = parseInt(100 / stepCount) / 2
                    progress -=
                        halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

                    $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress + '%')

                    // hide/show card toolbar buttons
                    // if we are not in the first step, previous button should be enabled, otherwise disabled
                    if (stepNumber > 0) {
                        $('#wizard-1-prev').removeAttr('disabled')
                    } else {
                        $('#wizard-1-prev').attr('disabled', '')
                    }

                    // if we are in the last step, next button should be hidden, and finish button shown instead
                    if (stepNumber == stepCount - 1) {
                        $('#wizard-1-next').addClass('d-none')
                        $('#wizard-1-finish').removeClass('d-none')
                    } else {
                        $('#wizard-1-next').removeClass('d-none')
                        $('#wizard-1-finish').addClass('d-none')
                    }
                })

            $("#success-alert").hide();
            $('.del_user').click(function() {
                var val = $(this).get(0).id;
                $('#del_id').val(val);
                $('#confirm_del').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#confirm_del").modal('show');
            });
            $('.edit_user').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                $('#id_sample2').val(dt[0]);
                $('#ket_sample2').val(dt[3]);
                $('#txtacuan2').val(dt[2]);
                $('#keterangan2').val(dt[4]);
                $('#lokasi2').val(dt[5]);
                $('#latlot').val(dt[6]);
                // $('#latlot2').val(dt[7]);
                $('#kl_name_metode2').val(dt[8]);
                $('#bakumutu2').val(dt[9]);
                $('#nama_bahan2').val(dt[10]).trigger('change');
                $('#detail_nama_bahan2').val(dt[11]);
                $('#confirm_edit').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#confirm_edit").modal('show');
            });
            $('.yes_edit').click(function() {
                var url = "{{ URL('sample/edit') }}";
                var id_sample = $('#id_sample2').val();
                var ket_sample = $('#ket_sample2').val();
                var keterangan = $('#keterangan2').val();
                var acuan = $('#txtacuan2').val();
                var kl_name_metode = $('#kl_name_metode2').val();
                var bakumutu = $('#bakumutu2').val();
                var lokasi = $('#lokasi2').val();
                var latlot = $('#latlot').val();
                var latlot2 = $('#latlot2').val();
                var nama_bahan = $('#nama_bahan2').val();
                var detail_nama_bahan = $('#detail_nama_bahan2').val();

                $.ajax({
                    data: {
                        id_sample: id_sample,
                        acuan: acuan,
                        ket_sample: ket_sample,
                        keterangan: keterangan,
                        lokasi: lokasi,
                        latlot: latlot,
                        latlot2: latlot2,
                        kl_name_metode: kl_name_metode,
                        bakumutu: bakumutu,
                        nama_bahan: nama_bahan,
                        detail_nama_bahan: detail_nama_bahan,
                        _token: "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_del').modal('hide');
                        location.reload();

                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('.yes_del').click(function() {
                var id = $('#del_id').val();
                //alert(id);
                var url = "{{ URL('sample/del') }}";
                var id_pengajuan = $('#id_pengajuan').val();
                $.ajax({
                    data: {
                        id_pengajuan: id_pengajuan,
                        id_param: id,
                        _token: "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_del').modal('hide');
                        location.reload();

                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });
            $('.yes_save').click(function() {
                var dt = $('#form_users').serialize();
                var id_pengajuan = $('#id_pengajuan').val();
                var nama_bahan = $('#nama_bahan').val();
                var detail_nama_bahan = $('#detail_nama_bahan').val();
                var ket_sample = $('#ket_sample').val();

                var titik = $('#titik').val();
                var periode = $('#periode').val();
                var id_jenis = $('#id_jenis').val();
                var ceksample = <?php echo $jml_sample; ?>;
                var qty = $('#qty').val();
                var latlot = $('#latlot').val();
                var lokasi = $('#lokasi').val();
                var acuan = $('#txtacuan').val();
                var kl_name_metode = $('#kl_name_metode').val();
                var bakumutu = $('#bakumutu').val();
                ///alert(dt);
                if (nama_bahan == '') {
                    alert('Pilih Sample');
                    return false
                }

                if (id_jenis == 02 && qty == 0) {
                    alert('Isi Sample');
                    return false
                }
                if (id_jenis == 02 && lokasi == 0) {
                    alert('Isi Lokasi');
                    return false
                }
                if (ket_sample == '') {
                    alert('Isikan Keterangan Pengujian yang di inginkan');
                    return false
                }

                if (acuan == '') {
                    alert('Isi acuan peraturan');
                    return false
                }
                var url = "{{ URL('sample/store') }}";
                $("#yes_save").attr("disabled", true);
                $.ajax({
                    data: dt,
                    type: 'POST',
                    url: url,
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest)
                    },
                    success: function(response) {
                        if (response != 'taken') {
                            location.reload();
                            $("#yes_save").attr("disabled", false);

                        }
                    }
                })


            });
            $(function() {
                $('#example88').dataTable({
                    "scrollX": true
                });
            });

            $("#ket_sample2").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ url('autocomplete3') }}",
                        data: {
                            term: request.term
                        },
                        dataType: "json",
                        success: function(data) {
                            var resp = $.map(data, function(obj) {
                                $('#ket_sample').val(obj.kriteria_uji);
                                return obj.kriteria_uji;
                            });

                            response(resp);
                        }
                    });
                },
                minLength: 1
            });

            $('#draft').click(function() {
                url = "{{ url('depan') }}";
                window.location.replace(url);
            });
        });
    </script>


@endsection
