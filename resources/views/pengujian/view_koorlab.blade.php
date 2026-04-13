@extends('layouts/app')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('judul_sub',$pengajuan->ket_jns_pengujian)
@section('isi')
    <style>
        table.table-putih {
            border: 1px solid white;
        }

        table.table-putih>thead>tr>th {
            border: 1px solid white;
        }

        table.table-putih>tbody>tr>td {
            border: 1px solid white;
            padding: 8px;
        }

        table.table-putih-parent {
            border: 1px solid white;
        }

        table.table-putih-parent>thead>tr>th {
            border: 1px solid white;
            /* padding: 5px; */
        }

        table.table-putih-parent>tbody>tr>th {
            border: 1px solid white;
            /* padding: 5px; */
        }

        table.table-putih-parent>tbody>tr>td {
            border: 1px solid white;
            /* padding: 5px; */
        }
    </style>
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ url('lte/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <?php
    //echo $oto->huji;
    $jml_sample = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>
    <div class="modal fade" role="dialog" id="modalana" style="overflow: hidden;">
        <div class="modal-dialog" style="margin-right: 50%;">
            <div class="modal-content" style="width:1000px;">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Pilih Analis</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body" style="overflow-y: auto;max-height: 500px;">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <button class="btn btn-success" id="tbh_keterangan"><i class="fa fa-plus"></i></button>&nbsp;
                        </div>
                        <div class="form-group col-md-9">
                            @if (count($paket) > 0)
                                <select name="pil_paket" id="pil_paket" class="form-control"
                                    onChange="pilih_paket(this.value)">
                                    <option value="0">Pilih Paket</option>
                                    @foreach ($paket as $data)
                                        <option value="{{ $data->keterangan }}">{{ $data->nama }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="inc" id="inc" value="0">
                    <div id="div_keterangan">
                        <div id="div_tampung_paket"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <input type="hidden" name="id_prm" id="id_prm">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Pilih Analis</button>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" role="dialog" id="modallab">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Cek Ketersedian Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">

                    <table id="example88" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="text-align:center; width:4%">No.</th>
                                <th style="text-align:center; width:20%">Nama alat</th>
                                <th style="text-align:center; width:15%">Merk</th>
                                <th style="text-align:center; width:15%">Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($alat)) {
                                $i = 1;
                                foreach ($alat as $alat) {
                                    echo '<tr>';
                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '</td>';
                                    echo '<td style="vertical-align: middle;">' . $alat->merek . '</td>';
                                    echo '<td style="vertical-align: middle;">' . $alat->lokasi_mesin_atau_peralatan . '</td>';
                                    echo '<td style="vertical-align: middle;"> Tersedia</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>

                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <button class="btn btn-success" id="tbh_keterangan"><i class="fa fa-plus"></i></button>&nbsp;
                        </div>
                        <div class="form-group col-md-9">
                            @if (count($paket) > 0)
                                <select name="pil_paket" id="pil_paket" class="form-control"
                                    onChange="pilih_paket(this.value)">
                                    <option value="0">Pilih Paket</option>
                                    @foreach ($paket as $data)
                                        <option value="{{ $data->keterangan }}">{{ $data->nama }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="inc" id="inc" value="0">
                    <div id="div_keterangan">
                        <div id="div_tampung_paket"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <input type="hidden" name="id_prm" id="id_prm">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Pilih Analis</button>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" role="dialog" id="modallab">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Cek Ketersedian Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">

                    <table id="example88" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="text-align:center; width:4%">No.</th>
                                <th style="text-align:center; width:20%">Nama alat</th>
                                <th style="text-align:center; width:15%">Merk</th>
                                <th style="text-align:center; width:15%">Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($alat)) {
                                $i = 1;
                                foreach ($alat as $alat) {
                                    echo '<tr>';
                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '</td>';
                                    echo '<td style="vertical-align: middle;">' . $alat->merek . '</td>';
                                    echo '<td style="vertical-align: middle;">' . $alat->lokasi_mesin_atau_peralatan . '</td>';
                                    echo '<td style="vertical-align: middle;"> Tersedia</td>';
                                    echo '</tr>';
                                }
                            }
                            
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" role="dialog" id="modalppc">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Daftar PPC</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <table id="example88" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="text-align:center; width:4%">No.</th>
                                <th style="text-align:center; width:20%">Nama PPC</th>
                                <th style="text-align:center; width:15%">Keahlian</th>
                                <th style="text-align:center; width:15%">Status</th>


                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($jdwl)) {
                                $i = 1;
                                foreach ($jdwl as $jdw) {
                                    echo '<tr>';
                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                    echo '<td style="vertical-align: middle;">' . $jdw->name . '</td>';
                                    echo '<td style="vertical-align: middle;">Bidang cair</td>';
                                    echo '<td style="vertical-align: middle;"> Tersedia</td>';
                                    echo '</tr>';
                                }
                            }
                            
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <div class="modal fade" role="dialog" id="modaljdw">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tambah Jadwal Pengambilan Sample</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <div class='alert alert-danger alert-dismissable' id="danger-alert" style="display: none;">
                        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                        <div id="err_text"><b>Error</b></div>
                    </div>
                    <label>Pilih Petugas PPC</label>
                    <select name="id_ppc2" id="id_ppc2" class="form-control">
                        <option selected value="0">-- Pilih PPC --</option>
                        @if (!empty($jdwl))
                            @foreach ($jdwl as $ppc)
                                <option id="{{ $ppc->id_ppc }}" value="{{ $ppc->id_ppc }}">{{ $ppc->nama_bahan }} -
                                    {{ $ppc->name }}</option>
                            @endforeach
                        @endif
                    </select>

                    <label>Jadwal Berangkat</label>
                    <input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
                    <label>Jadwal Pulang</label>
                    <input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Tambah Jadwal</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" id="confirm_rej">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong>
                        pengajuan ini ?</h4>
                    <label>Note:</label>
                    <textarea name="notes" id="notes" class="form-control" style="width:94%;" rows="5"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning yes_rej" id="yes_rej">Reject</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="confirm_bayar">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Pembayaran</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <tr>
                                <td>

                                    <h4 class="text-center text_warning">Terima Sebesar <strong>{{ $rupiah }} untuk
                                            pembayaran</strong> pengajuan ini ?<br>Berikut daftar Sample yang diajukan :
                                    </h4>

                                </td>
                            </tr>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <tr>
                                <td>
                                    <table id="example88" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center; width:4%">No.</th>
                                                <th style="text-align:center; width:33%">Keterangan</th>
                                                <th style="text-align:center; width:37%">Jumlah</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            if (!empty($sample)) {
                                                foreach ($sample as $h) {
                                                    $tgl = date('d-M-y H:i', strtotime($h->created_at));
                                            
                                                    echo '<tr>';
                                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                    echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                    echo '<td style="vertical-align: middle;">' . $h->total_bayar . '</td>';
                                                    echo '</tr>';
                                                    //}
                                                }
                                            }
                                            
                                            ?>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </div>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning bayar">Yes</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="sample_lhu">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode LHU</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Generate Kode LHU dengan nomor di bawah?</h4>
                    <h3><label id="no_lhu">XXXXXX</label></h3>
                    <input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;" value="">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning update_lhu">Process</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="sample_kode">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Generate Kode dengan nomor di bawah? (Mohon Di cek Jumlah Fisik
                        Sample Yang di terima !</h4>
                    <h4><label id="no_sample">XXXXXX</label></h4>
                    <input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;" value="">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning update_sample" id="update_sample">Process</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class="modal fade" role="dialog" id="updateba">
        <div class="modal-dialog" style="width:450px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Nomor Order</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">X</span></button>
                </div>
                <div class="modal-body">
                    <h4 class="text-center text_warning"></h4>
                    <h4><label id="no_berita_acar">XXXXXX</label></h4>
                    <input type="hidden" name="no_berita_acara" id="no_berita_acara" style="width:84%;"
                        value="">
                </div>



                <div class="modal-footer">
                    <button type="button" class="btn btn-warning updateBA">Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>

    </div>

    <div class="modal fade" role="dialog" id="confirm_appr">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <h5 class="text-center text_warning">Apakah anda yakin untuk <br><strong> memproses</strong> pengajuan
                        ini ?</h5>
                    <!-- <form role="form" id="form_approve" autocomplete="off"> -->

                    <!-- text input -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Note:</label>
                                <textarea name="note" id="note" class="form-control" style="width:94%;" rows="3">Approve oleh {{ Auth::user()->name }}</textarea>
                            </div>
                        </div>
                    </div>
                    @if ($oto->lhusimpul == 1)
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Keterangan LHU:</label>
                                    <textarea name="lhunote" id="lhunote" class="form-control" style="width:94%;" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="display: none;">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kesimpulan LHU:</label>
                                    <textarea name="kesimpulan" id="kesimpulan" class="form-control" style="width:94%;" rows="3"> Kesimpulan LHU</textarea>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <label></label><span class="label label-danger pull-right next_approver_error"></span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" id="cheked"
                            onclick="chekedAllApprove()">Checked</button>
                    </div>
                    <div class="row">
                        <div class="form-control-label">
                            <?php
                            $hidden = '';
                            $checked = '';
                            if ($next_approver->count() > 1) {
                                foreach ($next_approver as $key => $n) {
                                    if (substr($n->nama_level, 0, 6) == 'Analis') {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" class="appr" checked disabled><label >' . $n->name . '</label><br>';
                                    } else {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" class="appr"><label >' . $n->name . '</label><br>';
                                    }
                                }
                            } elseif ($next_approver->count() == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="'. $val . '"' . 'id="appr'.$n->id_approval.'" class="appr" checked disabled><label >'. $n->name.'</label><br>';
                                    // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" class="appr"><label >' . $n->name . '</label><br>';
                                }
                            }
                            
                            ?>
                        </div>
                    </div>
                    <!-- </form>		 -->

                </div>
                <div id="output"></div>
                <div class="modal-footer">
                    @if ($oto->lhusimpul == 1)
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success yes_app2" id="yes_app2">Submit</button>
                    @else
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success yes_app" id="yes_app">Approve</button>
                    @endif
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <?php
    $id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
    $rekomend = !empty($pengajuan->rekomendasi) ? $pengajuan->rekomendasi : '';
    $qty_ppc = !empty($pengajuan->qty_ppc) ? (int) $pengajuan->qty_ppc : 0;
    $nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
    $alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
    $hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
    $email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
    $company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
    $alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
    $phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
    $tgl_pengujian = !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
    $no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
    
    $nomor = substr($pengajuan->no_berita_acara, 2, 18); // returns "cde"
    $digit = substr($pengajuan->no_berita_acara, 17, 3);
    $digit2 = date('d', strtotime($pengajuan->created_at));
    $nomor2 = 'IN' . $nomor . '' . $digit2;
    $digit3 = substr($nomor2, 20, 2);
    $nomor3 = substr($nomor2, 0, -5);
    $digit4 = (int) $digit3 + (int) $digit;
    
    $tgl_order = date('Y-m-d', strtotime($pengajuan->created_at));
    $bln = date('m', strtotime($pengajuan->created_at));
    $tgl = date('d', strtotime($pengajuan->created_at));
    $increment = substr($pengajuan->no_berita_acara, 14);
    $nomor_internal = 'IN' . $nomor . $tgl_order . $increment;
    $nomor4 = $nomor3 . '' . $digit4;
    
    $kode_ba = DB::table('tbl_uji_kalibrasi')
        ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")
        ->groupBy('id_pengajuan', DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
        ->orderBy('id_pengajuan', 'asc')
        ->get();
    
    $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
    $index = array_search($pengajuan->id_pengajuan, $ids);
    
    $kode_ba_parse = $index + 1;
    $pjg = strlen($kode_ba_parse);
    
    if ($pjg == 1) {
        $inc = '000' . $kode_ba_parse;
    } elseif ($pjg == 2) {
        $inc = '00' . $kode_ba_parse;
    } elseif ($pjg == 3) {
        $inc = '0' . $kode_ba_parse;
    } else {
        $inc = $kode_ba_parse;
    }
    
    $tanpa_increment_ba = substr($pengajuan->no_berita_acara, 0, 14);
    $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);
    
    if ($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != '') {
        $nomor_final_internal = 'IN' . $tanpa_huruf_depan . $bln . $tgl . $inc;
    } else {
        $nomor_final_internal = '';
    }
    
    $jns_pengujian = !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
    $sample_pengujian = !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '-';
    $qty_pengujian = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : '-';
    $ket_pengujian = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '-';
    $uraian_pengujian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '-';
    $company_biaya = !empty($pengajuan->company_biaya) ? $pengajuan->company_biaya : '-';
    $alamat_company_biaya = !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
    $company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
    $alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
    $pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) $pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
    
    $jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
    $bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
    
    $sisa_sample = !empty($pengajuan->sisa_sample) && (int) $pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
    $next_urutan = !empty($pengajuan->next_urutan) ? (int) $pengajuan->next_urutan : 0;
    $next_role = !empty($pengajuan->next_role) ? (int) $pengajuan->next_role : 0;
    $id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int) $pengajuan->id_jenis_pengujian : 0;
    $status = !empty($pengajuan->status) ? (int) $pengajuan->status : 0;
    $id_satker = !empty($pengajuan->id_satker) ? (int) $pengajuan->id_satker : 0;
    $jml_approver = !empty($pengajuan->jml_approver) ? (int) $pengajuan->jml_approver : 0;
    $akses = Session::get('_AKSES');
    $lunas = !empty($pengajuan->lunas) ? (int) $pengajuan->lunas : 0;
    $file_billing = !empty($pengajuan->file_billing) ? (int) $pengajuan->file_billing : 0;
    $file_lhu = !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
    $file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : '';
    $file_lhu_adendum = !empty($pengajuan->file_lhu_adendum) ? $pengajuan->file_lhu_adendum : '';
    $updated_at = date('d-M-y H:i', strtotime($pengajuan->updated_at));

    $role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
    $inbox = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
    
    $next = DB::table('tbl_approval')
        ->select(DB::raw('min(urutan) as urutan'))
        ->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])
        ->where('id_satker', $id_satker)
        ->orderBy('urutan', 'ASC')
        ->first();
    $jml_next = !empty($next->urutan) ? $next->urutan : 0;
    $type = !empty($pengajuan->type) ? $pengajuan->type : '';
    $type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';
    $spm = !empty($pengajuan->spm) ? $pengajuan->spm : '';
    $kode_satker = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->first();
    $kode_uji = DB::table('tbl_jns_uji')->where('id_pengujian', $id_jenis_pengujian)->first();
    $kode_type = DB::table('tbl_jenis_pelanggan')->where('id_jp', $type)->first();
    $kode_bayar = DB::table('tbl_type_bayar')->where('id_jp', $type_bayar)->first();
    $kode_ba = DB::table('tbl_uji_kalibrasi')->where('id_satker', $id_satker)->whereNotNull('no_berita_acara')->latest()->first();
    $kode_sample = DB::table('tbl_uji_sample')->where('sample_satker', $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
    $kode_lhu = DB::table('tbl_uji_sample')->where('sample_satker', $id_satker)->whereNotNull('kode_lhu')->latest()->first();
    $jml_st = DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))->where('id_pengajuan', $id_pengajuan)->Where('st', 1)->get();
    $jml_st = $jml_st[0]->count;
    $jml_rjt = DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))->where('id_pengajuan', $id_pengajuan)->where('st', 3)->get();
    $jml_rjt = $jml_rjt[0]->count;
    $kode_satker = $kode_satker->kode_satker;
    $kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;
    $kode_type = !empty($kode_type->kode_jp) ? $kode_type->kode_jp : 0;
    $kode_bayar = !empty($kode_bayar->kode_bayar) ? $kode_bayar->kode_bayar : 0;
    $kode_ba = !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;
    $kode_samp = !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
    $kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
    $isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
    
    $jmlkode_sample = DB::table('tbl_uji_sample')->select(DB::raw('count(tbl_uji_sample.id_sample) as count'))->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)->whereNull('tbl_uji_sample.kode_sample')->first();
    $jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();
    $lhuu = !empty($oto->lhu) ? $oto->lhu : 0;
    $samplee = !empty($oto->sample) ? $oto->sample : 0;
    
    // if ($status != 4) {
    //     $jmlinbox = DB::table('tbl_inbox')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)->where('status', 1)->get();
    //     $jmlcek = $jmlinbox[0]->count;
    //     if ($jmlcek == 0) {
    //         //$list->user_id
    //         $cek = DB::table('tbl_jadwalkomite')
    //             ->where('id_pengajuan', $id_pengajuan)
    //             ->whereIn('st', [1, 3])
    //             ->groupby('user_id')
    //             ->get();
    //         if ($cek) {
    //             foreach ($cek as $list) {
    //                 DB::table('tbl_inbox')
    //                     ->where('id_pengajuan', $id_pengajuan)
    //                     ->where('urutan', 10)
    //                     ->where('approval_by', $list->user_id)
    //                     ->update(['status' => 1]);
    //             }
    //         }
    //     }
    //     $cekurutan = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
    //     if ($cekurutan->urutan != $next_urutan) {
    //         DB::table('tbl_uji_kalibrasi')
    //             ->where('id_pengajuan', $id_pengajuan)
    //             ->update(['next_urutan' => $cekurutan->urutan]);
    //     }
    // }
    $jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
    ?>
    <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
        <div id="id_text"><b>Welcome</b></div>
    </div>

    <div class="row">
        <!-- <div class="col-lg-12"> -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <!-- <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
                        enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off"> -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-reponsive table-putih-parent">

                                <tr class="header_kolom">
                                    <th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER</th>
                                </tr>
                                <tr>
                                    <td>
                                        <table class="table table-responsive table-putih">
                                            <tr style="vertical-align:middle;">
                                                <td width="22%" align="right" class="form-control-label"><label>Nomor
                                                        Order</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $nomor_final_internal; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="22%" align="right" class="form-control-label"><label>Tipe
                                                        Order</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="22%" align="right" class="form-control-label"><label>Nama
                                                        Kontak (*)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="20%" align="right" class="form-control-label">
                                                    <label>Alamat Kontak (*)</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="15%" align="right" class="form-control-label"><label>No
                                                        Telepon / HP (*)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="15%" align="right" class="form-control-label"><label>Email
                                                        (*)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
                                                </td>
                                            </tr>



                                            <tr style="vertical-align:middle;">
                                                <td width="22%" align="right" class="form-control-label">
                                                    <label>Tanggal Order</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label"><label>Jenis
                                                        Pengajuan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label style="color:#3A3838; font-weight:500;">

                                                        <?php echo $jns_pengujian; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Berita Acara Pengambilan Contoh Uji</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    @if ($pengajuan->file_ba != null)
                                                        <a href="{{ asset('BA/' . $pengajuan->file_ba) }}"
                                                            target="_blank" rel="noopener noreferrer">File BA</a>
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label"><label>SPM</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label style="color:#3A3838; font-weight:500;">

                                                        <?php echo $spm; ?> Hari Kerja</label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" class="form-control-label">
                                                    @if ($oto->analis == 1)
                                                        <button type="button" class="btn btn-primary"
                                                            data-toggle="modal" data-target="#allParam"
                                                            id="btn_tambah_param_analis">
                                                            Pilih Analis
                                                        </button>
                                                        <p class="card-text">
                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">ID</th>
                                                                        <th style="text-align:center; width:20%">Kode
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:25%">Parameter
                                                                            Uji/<br>Akreditasi</th>
                                                                        <th style="text-align:center; width:20%">Catatan CS
                                                                        </th>
                                                                        <th style="text-align:center; width:8%">Nama
                                                                            Analis(Jml)</th>
                                                                        <th style="text-align:center; width:8%">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    if (!empty($parameter_uji)) {
                                                                        foreach ($parameter_uji as $h) {
                                                                            //$info2 = $h->id_param;
                                                                            $info1 = $h->id . 'Þ' . $h->id_pengajuan;
                                                                            if ($h->tipe == 1) {
                                                                                $st = 'Insitu';
                                                                            } else {
                                                                                $st = 'Laboratorium';
                                                                            }
                                                                    
                                                                            if ($h->akreditasi == 1) {
                                                                                $sts = 'akreditasi';
                                                                            } else {
                                                                                $sts = 'Tidak Terakreditasi';
                                                                            }
                                                                    
                                                                            if ($h->subkon == 1) {
                                                                                $sts2 = 'subkon';
                                                                            } else {
                                                                                $sts2 = 'Tidak Tersubkon';
                                                                            }
                                                                    
                                                                            $val_ana = DB::table('tbl_jadwalkomite')->select(DB::raw('count(user_id) as count'))->where('id_param', $h->id)->first();
                                                                            $name_ana = DB::table('tbl_jadwalkomite')->selectRaw('DISTINCT users.*')->join('users', 'users.id', '=', 'tbl_jadwalkomite.user_id')->where('id_param', $h->id)->get();
                                                                    
                                                                            // $param2 = explode('->', $h->kriteria_uji);
                                                                            if ($pengajuan->tarif_baru == 'tidak') {
                                                                                $param2 = explode('->', $h->kriteria_uji);
                                                                            } else {
                                                                                $param2 = explode('|', $h->kriteria_uji);
                                                                            }
                                                                            $jml = count($param2);
                                                                    
                                                                            if ($jml == 2) {
                                                                                $param = $param2[0] . '->' . $param2[1];
                                                                            } elseif ($jml == 3) {
                                                                                $param = $param2[1] . '->' . $param2[2];
                                                                            } elseif ($jml == 4) {
                                                                                $param = $param2[2] . '->' . $param2[3];
                                                                            } elseif ($jml == 5) {
                                                                                $param = $param2[3] . '->' . $param2[4];
                                                                            } elseif ($jml == 6) {
                                                                                $param = $param2[4] . '->' . $param2[5];
                                                                            } elseif ($jml == 7) {
                                                                                $param = $param2[5] . '->' . $param2[6];
                                                                            } elseif ($jml == 8) {
                                                                                $param = $param2[6] . '->' . $param2[7];
                                                                            } elseif ($jml == 9) {
                                                                                $param = $param2[7] . '->' . $param2[8];
                                                                            } else {
                                                                                $param = $param2[8] . '->' . $param2[9];
                                                                            }
                                                                    
                                                                            if ($h->jenis == 0 || $h->jenis == 3) {
                                                                                echo '<tr>';
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $h->id . '.</td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word;">' . $h->kode_sample . '<br>' . $h->ket_sample . '</div></td>';
                                                                    
                                                                                echo '<td style="vertical-align: middle;">';
                                                                                echo '' . $param . '';
                                                                                if ($h->akreditasi == 0) {
                                                                                    echo '<br><button type="button" id="' . $h->id . '" class="btn btn-danger btn_akreditasi">' . $sts . '</button>';
                                                                                } else {
                                                                                    echo '<br><button type="button" id="' . $h->id . '" class="btn btn-success btn_akreditasi2">' . $sts . '</button>';
                                                                                }
                                                                    
                                                                                if ($h->subkon == 0) {
                                                                                    echo '<br><button type="button" id="' . $h->id . '" class="btn btn-danger btn_subkon">' . $sts2 . '</button>';
                                                                                } else {
                                                                                    echo '<br><button type="button" id="' . $h->id . '" class="btn btn-success btn_subkon2">' . $sts2 . '</button>';
                                                                                }
                                                                                // echo '<button type="button" id="' . $info1 . '" class="btn btn-success btn_analis2"><i class="fa fa-check"></i> Pilih Analis</button>';
                                                                                echo '</td>';
                                                                    
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word;">' . $h->catatan_cs . '</div></td>';
                                                                    
                                                                                echo '<td style="vertical-align: middle;">';
                                                                                $info2 = '';
                                                                                foreach ($name_ana as $p2) {
                                                                                    $info2 = $info2 . ', ' . $p2->name;
                                                                                }
                                                                                echo substr($info2, 2);
                                                                                echo ' <b>(' . $val_ana->count . ')</b>';
                                                                                echo '</td>';
                                                                    
                                                                                echo '<td style="vertical-align: middle;">';
                                                                                echo '<input type="hidden" id="ya_id" value="">';
                                                                                if ($h->st == 0) {
                                                                                    if ($oto->analis_app == 1) {
                                                                                        if ($h->jenis == 0 || $h->jenis == 3) {
                                                                                            echo '<button type="button" id="' . $info1 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Analis</button>';
                                                                                        } else {
                                                                                            echo '<button type="button" id="' . $info1 . '" class="btn btn-success btn_analis disabled " style="display:none;"><i class="fa fa-check"></i> Pilih Analis</button>';
                                                                                        }
                                                                                    } else {
                                                                                        echo '<button type="button" id="' . $info1 . '" class="btn btn-success btn_analis disabled " style="display:none;"><i class="fa fa-check"></i> Pilih Analis</button>';
                                                                                    }
                                                                                    echo '</td>';
                                                                                } else {
                                                                                    if ($h->st == 2 || $h->st == 4) {
                                                                                        $stat = 'Approve';
                                                                                    } elseif ($h->st == 3 || $h->st == 5) {
                                                                                        $stat = 'Reject';
                                                                                    } else {
                                                                                        $stat = 'Menunggu Analis.' . $oto->analis;
                                                                                    }
                                                                                    echo $stat;
                                                                                }
                                                                                echo '</tr>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </p>

                                                        <!-- <form method="POST" id="form_save_param"> -->
                                                            <p class="card-text">
                                                                @if ($oto->analis_app == 1)
                                                                    <button type="button"
                                                                        class="btn btn-primary btn_reset_urutan"
                                                                        style="float: left;">Reset Urutan</button>
                                                                    <br><br>
                                                                @endif
                                                                <div class="table-responsive">
                                                                    <table id="example88"
                                                                        class="table table-bordered table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center; width:4%"></th>
                                                                                <th style="text-align:center; width:4%">No.
                                                                                </th>
                                                                                <th style="text-align:center; width:10%">
                                                                                    Parameter</th>
                                                                                <th style="text-align:center; width:15%">Nama
                                                                                    Team</th>
                                                                                <th style="text-align:center; width:15%">
                                                                                    Keterangan Tambahan</th>
                                                                                <th style="text-align:center; width:10%">Urutan
                                                                                </th>
                                                                                <th style="text-align:center; width:10%">Action
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            $i = 1;
                                                                            if (!empty($pic_ppc)) {
                                                                                foreach ($pic_ppc as $h) {
                                                                                    $info1 = $h->id_tr;
                                                                                    // $param2 = explode('->', $h->kriteria_uji);
                                                                                    if ($pengajuan->tarif_baru == 'tidak') {
                                                                                        $param2 = explode('->', $h->kriteria_uji);
                                                                                    } else {
                                                                                        $param2 = explode('|', $h->kriteria_uji);
                                                                                    }
                                                                                    $jml = count($param2);
                                                                                    if ($jml == 2) {
                                                                                        $param = $param2[0] . '->' . $param2[1];
                                                                                    } elseif ($jml == 3) {
                                                                                        $param = $param2[1] . '->' . $param2[2];
                                                                                    } elseif ($jml == 4) {
                                                                                        $param = $param2[2] . '->' . $param2[3];
                                                                                    } elseif ($jml == 5) {
                                                                                        $param = $param2[3] . '->' . $param2[4];
                                                                                    } elseif ($jml == 6) {
                                                                                        $param = $param2[4] . '->' . $param2[5];
                                                                                    } elseif ($jml == 7) {
                                                                                        $param = $param2[5] . '->' . $param2[6];
                                                                                    } elseif ($jml == 8) {
                                                                                        $param = $param2[6] . '->' . $param2[7];
                                                                                    } elseif ($jml == 9) {
                                                                                        $param = $param2[7] . '->' . $param2[8];
                                                                                    } else {
                                                                                        $param = $param2[8] . '->' . $param2[9];
                                                                                    }
                                                                            
                                                                                    if ($h->akreditasi == 1) {
                                                                                        $sts = 'akreditasi';
                                                                                    } else {
                                                                                        $sts = 'Tidak Terakreditasi';
                                                                                    }
                                                                            
                                                                                    if ($h->subkon == 1) {
                                                                                        $sts2 = 'subkon';
                                                                                    } else {
                                                                                        $sts2 = 'Tidak Tersubkon';
                                                                                    }
                                                                                    $search2 = ['<sub>', '</sub>', '<sup>', '</sup>'];
                                                                                    $replace2 = ['#;', '#;', '#;', '#;'];
                                                                                    $keterangan = str_replace($search2, $replace2, $h->catatan_analis);
                                                                                    $info2 = $h->id_tr . 'Þ' . $keterangan;
                                                                                    if ($h->jenis_param == 0) {
                                                                                        $jenis = '<button type="button" class="btn btn-primary pull-left">Parameter Uji </i></button>';
                                                                                    } elseif ($h->jenis_param == 1) {
                                                                                        $jenis = '<button type="button" class="btn btn-success pull-left">Alat </i></button>';
                                                                                    } elseif ($h->jenis_param == 2) {
                                                                                        $jenis = '<button type="button" class="btn btn-warning pull-left">Orang </i></button>';
                                                                                    } else {
                                                                                        $jenis = '<button type="button" class="btn btn-info pull-left">Parameter Pendukung</i></button>';
                                                                                    }
                                                                                    echo '<tr>';
                                                                                    echo '<td align="center" style="vertical-align: middle;"><input type="checkbox" name="idx[]" id="idx[]" value="' . $h->id_tr . '"></td>';
                                                                                    echo '<td align="center" style="vertical-align: middle;">' . $i . '.</td>';
                                                                                    echo '<td style="vertical-align: middle;">';
                                                                            
                                                                                    echo '' . $param . '<br>' . $h->kode_sample . '<br>' . $jenis . '';
                                                                                    if ($h->akreditasi == 0) {
                                                                                        echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_akreditasi_analis">' . $sts . '</button>';
                                                                                    } else {
                                                                                        echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_akreditasi2_analis">' . $sts . '</button>';
                                                                                    }
                                                                            
                                                                                    if ($h->subkon == 0) {
                                                                                        echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_subkon_analis">' . $sts2 . '</button>';
                                                                                    } else {
                                                                                        echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_subkon2_analis">' . $sts2 . '</button>';
                                                                                    }
                                                                                    echo '</td>';
                                                                                    echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
                                                                                    echo '<td style="vertical-align: middle;">' .
                                                                                        $h->catatan_analis .
                                                                                        '									
                                                                                                                                                                                                                                                                                                            <button type="button" id=' .
                                                                                        $h->id_tr .
                                                                                        ' class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button>
                                                                                                                                                                                                                                                                                                            
                                                                                                                                                                                                                                                                                                            </td>';
                                                                                    if ($oto->analis_app == 1) {
                                                                                        echo '<td>
                                                                                                    <form action="' . url('pengajuan/reorder') . '" method="POST">
                                                                                                        ' . csrf_field() . '
                                                                                                        <input type="hidden" name="id" value="' . $h->id_tr . '">
                                                                                                        <input type="hidden" name="id_pengajuan" value="' . $h->id_pengajuan . '">
                                                                                                        <input type="hidden" name="kode_sample" value="' . $h->kode_sample . '">
                                                                                                        <input type="number" class="form-control" name="new_order" min="1" oninput="if(this.value !== \'\' && this.value < 1) this.value = \'\';" onkeydown="if(event.key === \'-\' || event.key === \'e\') event.preventDefault();"   value="' . ($h->urutan ?? $i) . '" required>
                                                                                                        <button class="btn btn-sm btn-primary" type="submit">Ubah Urutan</button>
                                                                                                    </form>
                                                                                                </td>';

                                                                                        echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_delete_param"><i class="fa fa-trash"></i> Delete</button></td>';
                                                                                    } else {
                                                                                        echo '<td></td>';
                                                                                        echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_delete_param disabled" style="display:none;"><i class="fa fa-trash"></i> Delete</button></td>';
                                                                                    }
                                                                                    echo '</tr>';
                                                                                    $i++;
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </p>

                                                            @if ($oto->analis_app == 1)
                                                                <button type="button"
                                                                    class="btn btn-danger btn_delete_all_param_ceklis_all"
                                                                    style="float: left;">Ceklis All</button>
                                                                <button type="button"
                                                                    class="btn btn-danger btn_delete_all_param"
                                                                    style="float: right;">Hapus</button>
                                                            @endif
                                                        <!-- </form> -->
                                                    @elseif($oto->huji == 1)
                                                        <p class="card-text">
                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:20%">Kode
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:30%">Parameter
                                                                            Uji/<br>Akreditasi<br>Keterangan</th>
                                                                        <th style="text-align:center; width:10%">Analis
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Tipe Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Satuan<br>
                                                                        </th>
                                                                        <th style="text-align:center; width:10%;">Baku Mutu
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Metode Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Hasil Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Urutan
                                                                        </th>
                                                                        <th style="text-align:center; width:20%">Action
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    if (!empty($pic_ppc)) {
                                                                        foreach ($pic_ppc as $h) {
                                                                            //$info2 = $h->id_param;
                                                                            $info3 = $h->id_tr . 'Þ' . $h->user_id . 'Þ' . $h->id_pengajuan;
                                                                            if ($h->tipe == 1) {
                                                                                $st = 'Insitu';
                                                                            } else {
                                                                                $st = 'Laboratorium';
                                                                            }
                                                                            if ($h->akreditasi == 1) {
                                                                                $sts = 'akreditasi';
                                                                            } else {
                                                                                $sts = 'Tidak Terakreditasi';
                                                                            }
                                                                    
                                                                            if ($h->subkon == 1) {
                                                                                $sts2 = 'subkon';
                                                                            } else {
                                                                                $sts2 = 'Tidak Tersubkon';
                                                                            }
                                                                            //$param2 = explode('->', $h->kriteria_uji);
                                                                            // $param2 = explode('->', $h->kriteria_uji);
                                                                            if ($pengajuan->tarif_baru == 'tidak') {
                                                                                $param2 = explode('->', $h->kriteria_uji);
                                                                            } else {
                                                                                $param2 = explode('|', $h->kriteria_uji);
                                                                            }
                                                                            $jml = count($param2);
                                                                            if ($jml == 2) {
                                                                                $param = $param2[0] . '->' . $param2[1];
                                                                            } elseif ($jml == 3) {
                                                                                $param = $param2[1] . '->' . $param2[2];
                                                                            } elseif ($jml == 4) {
                                                                                $param = $param2[2] . '->' . $param2[3];
                                                                            } elseif ($jml == 5) {
                                                                                $param = $param2[3] . '->' . $param2[4];
                                                                            } elseif ($jml == 6) {
                                                                                $param = $param2[4] . '->' . $param2[5];
                                                                            } elseif ($jml == 7) {
                                                                                $param = $param2[5] . '->' . $param2[6];
                                                                            } elseif ($jml == 8) {
                                                                                $param = $param2[6] . '->' . $param2[7];
                                                                            } elseif ($jml == 9) {
                                                                                $param = $param2[7] . '->' . $param2[8];
                                                                            } else {
                                                                                $param = $param2[8] . '->' . $param2[9];
                                                                            }
                                                                            if ($h->jenis_param == 0) {
                                                                                $jenis = '<button type="button" class="btn btn-primary pull-left">Parameter Uji </i></button>';
                                                                            } elseif ($h->jenis_param == 1) {
                                                                                $jenis = '<button type="button" class="btn btn-success pull-left">Alat </i></button>';
                                                                            } elseif ($h->jenis_param == 2) {
                                                                                $jenis = '<button type="button" class="btn btn-warning pull-left">Orang </i></button>';
                                                                            } else {
                                                                                $jenis = '<button type="button" class="btn btn-info pull-left">Parameter Pendukung</i></button>';
                                                                            }
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $h->kode_sample . '<br>' . $jenis . '</div></td>';
                                                                            echo '<td style="vertical-align: middle;">';
                                                                    
                                                                            echo '' . $param . '';
                                                                            if ($h->akreditasi == 0) {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_akreditasi_analis">' . $sts . '</button>';
                                                                            } else {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_akreditasi2_analis">' . $sts . '</button>';
                                                                            }
                                                                    
                                                                            if ($h->subkon == 0) {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_subkon_analis">' . $sts2 . '</button>';
                                                                            } else {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_subkon2_analis">' . $sts2 . '</button>';
                                                                            }
                                                                    
                                                                            echo '<br>' . $h->catatan_analis . '<button type="button" id="' . $h->id_tr . '" class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button>';
                                                                            echo '</td>';
                                                                            echo '<td style="vertical-align: middle;">' .
                                                                                $h->name .
                                                                                '<br>
                                                                                                                                                                                                            																					</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $st . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->stn . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->standart . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->metode_uji . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->hasil_analisa . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->urutan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">';
                                                                            echo '<input type="hidden" id="ya_id" value="">';
                                                                    
                                                                            if ($h->st == 1) {
                                                                                echo '
                                                                                                                                                                                                            																					<button type="button" id="' .
                                                                                    $info3 .
                                                                                    '" class="btn btn-danger no_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-trash-o"></i> Tolak</button>
                                                                                                                                                                                                            																					<button type="button" id="' .
                                                                                    $info3 .
                                                                                    '" class="btn btn-success ya_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-check"></i> Terima</button>	</td>';
                                                                            } else {
                                                                                if ($h->st == 2 || $h->st == 4) {
                                                                                    $stat = 'Approve';
                                                                                    echo $stat;
                                                                                    if ($oto->hasiluji_app == 1) {
                                                                                        echo '
                                                                                                                                                                                                            																								<button type="button" id="' .
                                                                                            $info3 .
                                                                                            '" class="btn btn-danger no_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-trash-o"></i> Tolak</button>';
                                                                                    }
                                                                                } elseif ($h->st == 3 || $h->st == 5) {
                                                                                    $stat = 'Reject';
                                                                                    echo $stat;
                                                                                    if ($oto->hasiluji_app == 1) {
                                                                                        echo '<button type="button" id="' . $info3 . '" class="btn btn-success ya_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-check"></i> Terima</button>';
                                                                                    }
                                                                                } else {
                                                                                    $stat = 'Menunggu Analis';
                                                                                    echo $stat;
                                                                                }
                                                                            }
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </p>

                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No</th>
                                                                        <th style="text-align:center; width:20%">Kode LHU
                                                                        </th>
                                                                        <th style="text-align:center; width:27%">Jenis
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:27%">Detail Jenis
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:27%">Nama
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:35%">Acuan</th>
                                                                        <th style="text-align:center; width:35%">Metode
                                                                            Pengujian</th>
                                                                        <th style="text-align:center; width:20%">Keterangan
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:20%">Keterangan
                                                                            LHU</th>
                                                                        <th style="text-align:center; width:20%">Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    if (!empty($sample)) {
                                                                        foreach ($sample as $h) {
                                                                            $tgl = date('d-M-y H:i', strtotime($h->created_at));
                                                                            $info = '';
                                                                            $info = $h->id_sample . 'Þ' . $h->nama_bahan . 'Þ' . $h->ket_sample . 'Þ' . $h->lokasi . 'Þ' . $h->acuan . 'Þ' . $h->ket_standart . 'Þ' . $h->keterangan . 'Þ' . $h->kl_name_metode . 'Þ' . $h->bakumutu. 'Þ' . $h->detail_nama_bahan;
                                                                            $lat = '';
                                                                            $lot = '';
                                                                            if ($h->latlot != '-' && $h->latlot != null && $h->latlot != '') {
                                                                                $lat = '<p id="latlot-' . $h->id_sample . '">' . $h->latlot . '</p>';
                                                                            } else {
                                                                                $lat = '';
                                                                            }
                                                                            // if ($h->latlot2 != '-' && $h->latlot2 != null && $h->latlot2 != '') {
                                                                            //     $lot = 'LOT : <p id="latlot2-' . $h->id_sample . '">' . $h->latlot2 . '</p>';
                                                                            // } else {
                                                                            //     $lot = '';
                                                                            // }
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->detail_nama_bahan . '</td>';
                                                                            // echo '<td style="vertical-align: middle;">' . $h->ket_sample . '<br>' . $lat . $lot . ' </td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_sample . '<br>' . $lat . ' </td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->acuan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->kl_name_metode . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->keterangan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_standart . '</td>';
                                                                            if ($next_urutan < 14 && $next_urutan > 0) {
                                                                                echo '<td style="vertical-align: middle;">' . "<button type='button' id='" . $info . "' class='btn btn-success pull-left inputres2'> <i class='fa fa fa-edit'></i></button></td>";
                                                                            } else {
                                                                                echo '<td align="center" style="vertical-align: middle;">					
                                                                                                                                                                                                            																				</td>';
                                                                            }
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <p class="card-text">
                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:20%">Kode
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:30%">Parameter
                                                                            Uji/<br>Akreditasi<br>Keterangan</th>
                                                                        <th style="text-align:center; width:10%">Analis
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Tipe Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Satuan<br>
                                                                        </th>
                                                                        <th style="text-align:center; width:10%;">Baku Mutu
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Metode Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Hasil Uji
                                                                        </th>
                                                                        <th style="text-align:center; width:10%">Urutan
                                                                        </th>
                                                                        <th style="text-align:center; width:20%">Status
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    if (!empty($pic_ppc)) {
                                                                        foreach ($pic_ppc as $h) {
                                                                            //$info2 = $h->id_param;
                                                                            $info2 = $h->id_tr . 'Þ' . $h->user_id . 'Þ' . $h->id_pengajuan;   
                                                                            if ($h->st == 2 || $h->st == 4) {
                                                                                $stat = 'Approve';
                                                                            } elseif ($h->st == 3 || $h->st == 5) {
                                                                                $stat = 'Reject';
                                                                            } else {
                                                                                $stat = 'Sedang Proses';
                                                                            }
                                                                            if ($h->tipe == 1) {
                                                                                $st = 'Insitu';
                                                                            } else {
                                                                                $st = 'Laboratorium';
                                                                            }
                                                                            if ($h->akreditasi == 1) {
                                                                                $sts = 'akreditasi';
                                                                            } else {
                                                                                $sts = 'Tidak Terakreditasi';
                                                                            }
                                                                    
                                                                            if ($h->subkon == 1) {
                                                                                $sts2 = 'subkon';
                                                                            } else {
                                                                                $sts2 = 'Tidak Tersubkon';
                                                                            }
                                                                            //$param2 = explode('->', $h->kriteria_uji);
                                                                            // $param2 = explode('->', $h->kriteria_uji);
                                                                            if ($pengajuan->tarif_baru == 'tidak') {
                                                                                $param2 = explode('->', $h->kriteria_uji);
                                                                            } else {
                                                                                $param2 = explode('|', $h->kriteria_uji);
                                                                            }
                                                                            $jml = count($param2);
                                                                            if ($jml == 2) {
                                                                                $param = $param2[0] . '->' . $param2[1];
                                                                            } elseif ($jml == 3) {
                                                                                $param = $param2[1] . '->' . $param2[2];
                                                                            } elseif ($jml == 4) {
                                                                                $param = $param2[2] . '->' . $param2[3];
                                                                            } elseif ($jml == 5) {
                                                                                $param = $param2[3] . '->' . $param2[4];
                                                                            } elseif ($jml == 6) {
                                                                                $param = $param2[4] . '->' . $param2[5];
                                                                            } elseif ($jml == 7) {
                                                                                $param = $param2[5] . '->' . $param2[6];
                                                                            } elseif ($jml == 8) {
                                                                                $param = $param2[6] . '->' . $param2[7];
                                                                            } elseif ($jml == 9) {
                                                                                $param = $param2[7] . '->' . $param2[8];
                                                                            } else {
                                                                                $param = $param2[8] . '->' . $param2[9];
                                                                            }
                                                                            if ($h->jenis_param == 0) {
                                                                                $jenis = '<button type="button" class="btn btn-primary pull-left">Parameter Uji </i></button>';
                                                                            } elseif ($h->jenis_param == 1) {
                                                                                $jenis = '<button type="button" class="btn btn-success pull-left">Alat </i></button>';
                                                                            } elseif ($h->jenis_param == 2) {
                                                                                $jenis = '<button type="button" class="btn btn-warning pull-left">Orang </i></button>';
                                                                            } else {
                                                                                $jenis = '<button type="button" class="btn btn-info pull-left">Parameter Pendukung</i></button>';
                                                                            }
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $h->kode_sample . '<br>' . $jenis . '</div></td>';
                                                                            echo '<td style="vertical-align: middle;">';
                                                                    
                                                                            echo '' . $param . '';
                                                                            if ($h->akreditasi == 0) {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_akreditasi_analis">' . $sts . '</button>';
                                                                            } else {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_akreditasi2_analis">' . $sts . '</button>';
                                                                            }
                                                                    
                                                                            if ($h->subkon == 0) {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-danger btn_subkon_analis">' . $sts2 . '</button>';
                                                                            } else {
                                                                                echo '<br><button type="button" id="' . $h->id_tr . '" class="btn btn-success btn_subkon2_analis">' . $sts2 . '</button>';
                                                                            }
                                                                    
                                                                            echo '<br>' . $h->catatan_analis . '<button type="button" id="' . $h->id_tr . '" class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button>';
                                                                            echo '</td>';
                                                                            echo '<td style="vertical-align: middle;">' .
                                                                                $h->name .
                                                                                '<br>
                                                                                                                                                                                                            																					</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $st . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->stn . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->standart . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->metode_uji . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->hasil_analisa . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->urutan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $stat . '</td>';
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </p>

                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No</th>
                                                                        <th style="text-align:center; width:20%">Kode LHU
                                                                        </th>
                                                                        <th style="text-align:center; width:27%">Jenis
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:27%">Detail Jenis
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:27%">Nama
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:35%">Acuan</th>
                                                                        <th style="text-align:center; width:35%">Metode
                                                                            Pengujian</th>
                                                                        <th style="text-align:center; width:20%">Keterangan
                                                                            Sample</th>
                                                                        <th style="text-align:center; width:20%">Keterangan
                                                                            LHU</th>
                                                                        <th style="text-align:center; width:20%">Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    if (!empty($sample)) {
                                                                        foreach ($sample as $h) {
                                                                            $tgl = date('d-M-y H:i', strtotime($h->created_at));
                                                                            $info = '';
                                                                            $info = $h->id_sample . 'Þ' . $h->nama_bahan . 'Þ' . $h->ket_sample . 'Þ' . $h->lokasi . 'Þ' . $h->acuan . 'Þ' . $h->ket_standart . 'Þ' . $h->keterangan . 'Þ' . $h->kl_name_metode . 'Þ' . $h->bakumutu. 'Þ' . $h->detail_nama_bahan;
                                                                            $lat = '';
                                                                            $lot = '';
                                                                            if ($h->latlot != '-' && $h->latlot != null && $h->latlot != '') {
                                                                                $lat = '<p id="latlot-' . $h->id_sample . '">' . $h->latlot . '</p>';
                                                                            } else {
                                                                                $lat = '';
                                                                            }
                                                                            // if ($h->latlot2 != '-' && $h->latlot2 != null && $h->latlot2 != '') {
                                                                            //     $lot = 'LOT : <p id="latlot2-' . $h->id_sample . '">' . $h->latlot2 . '</p>';
                                                                            // } else {
                                                                            //     $lot = '';
                                                                            // }
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->detail_nama_bahan . '</td>';
                                                                            // echo '<td style="vertical-align: middle;">' . $h->ket_sample . '<br>' . $lat . $lot . ' </td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_sample . '<br>' . $lat . ' </td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->acuan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->kl_name_metode . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->keterangan . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_standart . '</td>';
                                                                            if ($next_urutan < 14 && $next_urutan > 0) {
                                                                                echo '<td style="vertical-align: middle;">' . "<button type='button' id='" . $info . "' class='btn btn-success pull-left inputres2'> <i class='fa fa fa-edit'></i></button></td>";
                                                                            } else {
                                                                                echo '<td align="center" style="vertical-align: middle;">					
                                                                                                                                                                                                            																				</td>';
                                                                            }
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                    
                                                 
                                                </td>
                                            </tr>                                            




                                        </table><!--table-->
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <?php //dd($next_urutan, $role_urutan->urutan, $inbox->status); ?>
                                        @if (!empty($role_urutan))
                                            @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                <?php
											
											$analis_cek = DB::table('tbl_jadwalkomite')->selectRaw('distinct id_param')
															->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param','=','tbl_uji_parameter.id')
															->where('tbl_jadwalkomite.id_pengajuan',$id_pengajuan)
															->whereIn('tbl_uji_parameter.jenis', ['0','3'])->get();
											$parameter_cek = DB::table('tbl_uji_parameter')->selectRaw('distinct tbl_uji_parameter.id')
																->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
																->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
																->whereNull('tbl_uji_parameter.deleted_at')
																->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
																->whereIn('tbl_uji_parameter.jenis', ['0','3'])
																->get();
                                            $jadwal_cek = DB::table('tbl_jadwalkomite')->selectRaw('distinct id_param')
                                                            ->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param','=','tbl_uji_parameter.id')
                                                            ->where('tbl_jadwalkomite.id_pengajuan',$id_pengajuan)
															->whereIn('tbl_uji_parameter.jenis', ['0','3'])
                                                            ->get();
											$terima_cek = DB::table('tbl_jadwalkomite')->selectRaw('distinct id_param')
															->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param','=','tbl_uji_parameter.id')
															->where('tbl_jadwalkomite.id_pengajuan',$id_pengajuan)
															->whereIn('tbl_uji_parameter.jenis', ['0','3'])
															->where('tbl_jadwalkomite.st','2')->get();
											if($oto->huji == 1 && $oto->hasiluji == 0){
												if(count($analis_cek) == count($jadwal_cek)){
										?>
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                                <?php	
												}else{
										?>
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <!-- <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button> -->
                                                </div>
                                                <?php
												}
											}elseif($oto->huji == 1 && $oto->hasiluji == 1){
												if(count($analis_cek) == count($terima_cek)){
										?>
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                        <?php 
                                                }else{
                                        ?>
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <!-- <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button> -->
                                                </div>
                                        <?php   
                                                }
                                            }else{
                                        ?>
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <?php if(count($parameter_cek) == count($analis_cek)){ ?>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                    <?php } ?>
                                                </div>
                                        <?php } ?>
                                            @else
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove"></i> Reject
                                                    </button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan= "3">
                                        <button type="button" class="btn btn-success" id="modal-lihat-spk"
                                            style="margin-left:10px; width: 200px;" data-toggle="modal"
                                            data-target="#unduh-spk-modal">
                                            <i class="fa fa-download"></i>
                                            Unduh SPK
                                        </button>

                                        {{-- modal spk --}}
                                        <div class="modal fade" id="unduh-spk-modal" data-backdrop="static"
                                            data-keyboard="false" tabindex="-1" aria-labelledby="unduh-spk-label"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Unduh SPK
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label><br>Pilih Footnote</label><span
                                                                class="label label-danger pull-right sample_uji_error"></span>
                                                            <select name="footnote_id"
                                                                class="form-control select2 footnote" id="footnote-spk">
                                                                <option value="0" selected>
                                                                    -Pilih Footnote-
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><br>Pilih TTD Kiri</label><span
                                                                class="label label-danger pull-right sample_uji_error"></span>
                                                            <select name="ttd_kiri" id="ttd_kiri-spk" class="form-control">
                                                                <option value="0" selected>Kosong</option>
                                                                <option value="-1">titik-titik</option>
                                                                @if (!empty($ttd))
                                                                    @foreach ($ttd as $data)
                                                                        <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><br>Pilih TTD Kanan</label><span
                                                                class="label label-danger pull-right sample_uji_error"></span>
                                                            <select name="ttd_kanan" id="ttd_kanan-spk" class="form-control">
                                                                <option value="-1">titik-titik</option>
                                                                @if (!empty($ttd))
                                                                    @foreach ($ttd as $data)
                                                                        <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Kembali</button>
                                                        <button type="button" class="btn btn-primary" id="printk">Unduh
                                                            SPK</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                            </table><!--table-->
                        </div>
                    <!-- </form> form -->
                </div>
            </div>
        </div> <!-- ./col-lg-9-->

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">HISTORY</h5>
                </div><!--./card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <form name="frm_cat2" id="frm_cat2" method="post" class="form-horizontal"
                            enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
                            <table class="table table-reponsive">
                                <tr>
                                    <td style="border:none;">
                                        <ul class="todo-list ui-sortable">
                                            <?php
                                            $status_name = '';
                                            $date_point = '';
                                            if ($status == 4) {
                                                echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
                                                                                                                                    																<span class="text">Completed<br/>' .
                                                    $updated_at .
                                                    '</span>
                                                                                                                                    															</li>';
                                            }
                                            if ($status == 2) {
                                                echo '<li style="background:#dd4b39 !important; font-size:12px; color:#fff;">
                                                                                                                                    																<span class="text">Rejected<br/>' .
                                                    $updated_at .
                                                    '</span>
                                                                                                                                    															</li>';
                                            }
                                            foreach ($history as $ph) {
                                                $date_point = '';
                                                $notes = '';
                                            
                                                $date_point = date('d-M-y H:i', strtotime($ph->created_at));
                                                if ($ph->status == 1) {
                                                    $status_name = 'Pengajuan';
                                                    echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
                                                }
                                                if ($ph->status == 2) {
                                                    echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
                                                    $status_name = 'Rejected by ' . $ph->name . " - $ph->nama_level";
                                                    $notes = !empty($ph->notes) ? $ph->notes : '-';
                                                    $notes = '<br/>Note : ' . $notes;
                                                }
                                                if ($ph->status == 3) {
                                                    echo '<li style="background:#d2d6de; font-size:12px;">';
                                                    $status_name = 'Approved by ' . $ph->name . " - $ph->nama_level";
                                                    $notes = !empty($ph->notes) ? $ph->notes : '-';
                                                    $notes = '<br/>Note : ' . $notes;
                                                }
                                            
                                                echo '<span class="text">' . $status_name . '' . $notes . '<br/>' . $date_point . '</span></li>';
                                                // echo '<span class="direct-chat-text"><b>'.ucwords($ph['nama_course']).'</b><br/>'.$date_point.'</span>';
                                                // echo '</div>';
                                            }
                                            ?>
                                        </ul>
                                    </td>
                                </tr>
                                <tr class="header_kolom">
                                    <th style="vertical-align: middle; text-align:left"> STATUS APPROVAL </th>
                                </tr>
                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>
                                        <ul class="todo-list ui-sortable">
                                            <?php
                                            if ($status == 4) {
                                                echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
                                                                                                                                    														<span class="text">Completed<br/>' .
                                                    $updated_at .
                                                    '</span>
                                                                                                                                    														</li>';
                                            } else {
                                                foreach ($statuse as $ph1) {
                                                    $status_name = 'Menunggu Dari';
                                                    if ($ph1->urutan == 1) {
                                                        $statuse = 'Customer Service ';
                                                    } else {
                                                        $statuse = $ph1->name . " - $ph1->nama_level";
                                                    }
                                                    echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
                                                    echo '<span class="text">' . $status_name . ' : ' . $statuse . '</span></li>';
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <td style='text-align:left;vertical-align:left'>

                                        @if (Session::get('_WFTERIMA') > 0 && $samplee == 1)
                                            <button type="button" class="btn btn-success" id="print"
                                                style="margin-left:10px;">Print Form</button>
                                        @endif
                                        @if (Session::get('_WBAYAR') > 0)
                                            @if ($lunas == 0)
                                                <button type="button" class="btn btn-success" id="bayar"
                                                    style="margin-left:10px;">Terima Bayar</button>
                                            @endif

                                        @endif
                                        @if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '')
                                            @if ($oto->ba == 1)
                                                <button type="button" class="btn btn-success" id="updateBA"
                                                    style="margin-left:10px;">Generate No. Order</button>
                                            @endif
                                        @endif


                                    </td>
                                </tr>
                                @if ($next_urutan > 9 or $status == 4)
                                    <tr class="header_kolom">
                                        <th style="vertical-align: middle; text-align:left">PREVIEW HASIL </th>
                                    </tr>
                                    <tr>
                                        <td style='text-align:left;vertical-align:middle'>
                                            @if ($status != 4 || $status != 2)
                                                <button type="button" class="btn btn-success" id="printlhu"
                                                    style="margin-left:10px;">PREVIEW HASIL</button>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                                <tr class="header_kolom">

                                    <th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
                                </tr>
                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>
                                        @if ($lunas == 0)
                                            <label>BELUM BAYAR</label>
                                        @endif

                                        @if ($lunas > 0)
                                            <label>PEMBAYARAN LUNAS</label>
                                        @endif
                                    </td>
                                </tr>

                                <tr class="header_kolom">
                                    <th style="vertical-align: middle; text-align:left"> LHU/TANDA TERIMA</th>
                                </tr>

                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>

                                        <?php
                                        //$no_billing
                                        if ($file_lhu2) {
                                            // if($file_lhu2 == 'TTE'){
                                            $data_sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $id_pengajuan)->get();
                                            if ($data_sample) {
                                                foreach ($data_sample as $rows) {
                                                    if ($rows->lhu_tte_user_kanan != null) {
                                                        if ($rows->status_tte_kanan == 0) {
                                                            // echo '<i>File LHU dengan nomer sample ' . $rows->kode_sample . ' sudah terkirim dan akan dilakukan TTE</i><br>';
                                                        } else {
                                                            $file = URL('/LHU/sign/' . $rows->lhu_tte);
                                                            $link = '<a href="' . $file . '" target="_blank" download><i class="icon-download-alt"> </i> ' . $rows->kode_sample . ' </a>';
                                                            //$no_billing
                                                            // echo 'File LHU TTE :' . $link . '<br>';
                                                        }
                                                    } else {
                                                    }
                                                }
                                            } else {
                                                // echo "File LHU : Belum Di Tanda Tangan";
                                            }
                                            // }else{
                                            $download = '';
                                            $download = URL('LHU/' . $file_lhu2 . '.pdf');
                                            $explode = explode('.pdf', $file_lhu2);
                                            if (file_exists('LHU/' . $explode[0] . '.pdf')) {
                                                $file_tampung = $explode[0] . '.pdf';
                                                $download = URL('LHU/' . $explode[0] . '.pdf');
                                            } elseif (file_exists('LHU/' . $explode[0] . '.pdf.pdf')) {
                                                $file_tampung = $explode[0] . '.pdf.pdf';
                                                $download = URL('LHU/' . $explode[0] . '.pdf.pdf');
                                            } else {
                                                $file_tampung = $file_lhu2;
                                                $download = URL('LHU/' . $file_lhu2);
                                            }
                                        
                                            $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_tampung . ' </a>';
                                            //$no_billing
                                            if ($file_lhu2 != 'TTE') {
                                                // echo '<p class="text-break">File LHU :' . $link . '</p></br>';
                                            }
                                            // }
                                        } else {
                                        }
                                        echo '<br>';
                                        if ($file_lhu_adendum) {
                                            $download_adendum = '';
                                            $download_adendum = URL('LHU/' . $file_lhu_adendum);
                                            $link_adendum = '<a href="' . $download_adendum . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_lhu_adendum . ' </a>';
                                            //$no_billing
                                            echo 'File Addendum LHu :' . $link_adendum;
                                        }
                                        echo '<br>';
                                        echo '<br>';
                                        if ($file_ttd) {
                                            $download2 = '';
                                            $download2 = URL('LHU/' . $file_ttd);
                                            $link = '<a href="' . $download2 . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_ttd . ' </a>';
                                            //$no_billing
                                            echo 'File TANDA TERIMA :' . $link;
                                        } else {
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div><!--./card-body-->
            </div><!--./card-->
        </div><!-- ./col-lg-3-->
        <!-- </div>  ./col-lg-12 -->
    </div><!-- ./row-->


    <div class="modal fade" role="dialog" id="modalres">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Satuan</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <input type="hidden" class="form-control" id="id_tr" name="id_tr" value="">
                    <div id="hs" name="hs">
                        <input type="text" class="form-control" id="satuan" name="satuan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_res" id="tbh_res">Update</button>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" role="dialog" id="modalres2">
        <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Acuan</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <form role="form" id="form_usere">
                        {{ csrf_field() }}
                        <!-- text input -->
                        <input type="hidden" class="form-control" id="id_sample2" name="id_sample2" value="">
                        <span class="label label-danger pull-right al_prs_error"></span>
                        <div class="row align-items-center">
                            <div class="col-4">
                                <label>Jenis Sample</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <!-- <input type="text" id="nama_bahan" name="nama_bahan" class="form-control"> -->
                                <select id="nama_bahan" name="nama_bahan" class="form-control">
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
                                <input type="text" id="detail_nama_bahan" name="detail_nama_bahan"
                                    class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Nama Sample</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Acuan</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="acuan" name="acuan" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Metode Pengujian</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_name_metode" name="kl_name_metode" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Baku Mutu</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="bakumutu" name="bakumutu" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lokasi</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="lokasi" name="lokasi" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Titik Koordinat</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="latlot" name="latlot" class="form-control">
                            </div>
                        </div>
                        <!-- <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lot</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="latlot2" name="latlot2" class="form-control">
                            </div>
                        </div> -->
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan LHU</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <textarea id="ket_standart" name="ket_standart" class="form-control"></textarea>
                                <!-- <input type="text" id="ket_standart" name="ket_standart" class="form-control"> -->
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan Contoh</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="keterangan" name="keterangan" class="form-control">
                            </div>
                        </div>
                        <span class="label label-danger pull-right al_prs_error"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_param">Simpan</button>
                </div>

                </form>

            </div>
        </div>

    </div>
    <div class="modal fade" role="dialog" id="modalres3">
        <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Keterangan</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">X</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group" id="showtableLayanan"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_param3">Simpan</button>
                </div>



            </div>
        </div>

    </div>
    <div class="modal fade" role="dialog" id="confirm_printlhu">
        <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Print LHU</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label>Jenis Tampilan :</label><span
                                class="label label-danger pull-right layanan_uji_error"></span><br>
                            <div class="radio-inline">
                                <label>
                                    <input type="radio" name="opsiLayanan" id="opsi2" value="2" selected>
                                    Preview<br>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{ @$id_pengajuan }}">
                            <div class="form-group">
                                <label><br>Pilih Kode Sample</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kodesample" id="kodesample" class="form-control">
                                    @if (!empty($sample))
                                        @foreach ($sample as $l2)
                                            <option id="{{ $l2->id_sample }}" value="{{ $l2->id_sample }}">
                                                {{ $l2->kode_sample }} | {{ $l2->ket_sample }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Template</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="template" id="template" class="form-control">
                                    <option id="t1" value="t1">Elektronik</option>
                                    <option id="t2" value="t2">Cap Basah</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Jumlah Param Per Halaman</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <input type="number" name="jml_param" id="jml_param" class="form-control"
                                    value="5" min="5" max="15" oninput="validity.valid || (value='5')">
                            </div>
                            <div class="form-group">
                                <label><br>Pilih KOP</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kop" id="kop" class="form-control">
                                    @if (!empty($kop))
                                        @foreach ($kop as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih KOP Lampiran</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kop_lampiran" id="kop_lampiran" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($kop))
                                        @foreach ($kop as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Judul</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="judul" id="judul" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($judul))
                                        @foreach ($judul as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Footer</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="footer" id="footer" class="form-control">
                                    @if (!empty($footer))
                                        @foreach ($footer as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Footnote</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="footnote" id="footnote" class="form-control">
                                    @if (!empty($footnote))
                                        @foreach ($footnote as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Tembusan</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="tembusan" id="tembusan" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($tembusan))
                                        @foreach ($tembusan as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih Watermark</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="watermark" id="watermark" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($watermark))
                                        @foreach ($watermark as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih TTD Kiri</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="ttd_kiri" id="ttd_kiri" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($ttd))
                                        @foreach ($ttd as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label><br>Pilih TTD Kanan</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="ttd_kanan" id="ttd_kanan" class="form-control">
                                    @if (!empty($ttd))
                                        @foreach ($ttd as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-warning printlhu3">Preview</button>
                            <button type="button" class="btn btn-primary simpanlhu">Simpan</button>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" role="dialog" id="confirm_del">
        <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Confirmation</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>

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


    <!-- Modal -->
    <div class="modal fade" id="allParam">
        <div class="modal-dialog" style="margin-right: 50%;">
            <div class="modal-content" style="width:1000px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="allParamLabel">Pilih Parameter</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_all_param" action="{{ url('pengajuan/add/analis_param') }}" method="post">
                    @csrf
                    <div class="modal-body" style="overflow-y: auto;max-height: 500px;">
                        <div class="col-md-12">
                            <div id="tampung_analis_analis"></div>
                            <div id="tampung_param_analis"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_pengajuan" value="{{ @$id_pengajuan }}">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="simbol" tabindex="-1" role="dialog" aria-labelledby="simbolLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document" style="top: 50%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="simbolLabel">Simbol</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="input-group">
                        <input type="hidden" id="id_simbol" name="id_simbol" value="">
                        @foreach ($simbol as $row)
                            <input type="button" onclick="simbol(this.value)" value="{{ $row->simbol }}">
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" role="dialog" id="modalreject">
        <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tolak Hasil Analis</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <form role="form" >
                        {{ csrf_field() }}
                        <!-- text input -->
                        <input type="hidden" class="form-control" id="id_prm_reject" name="id_prm_reject" value="">
                        <input type="hidden" class="form-control" id="id_analis_reject" name="id_analis_reject" value="">
                        <input type="hidden" class="form-control" id="id_pengajuan_reject" name="id_pengajuan_reject" value="">
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Catatan Tolak</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="catatan_reject_reject" name="catatan_reject_reject" class="form-control">
                            </div>
                        </div>
                        <span class="label label-danger pull-right al_prs_error"></span>
                </div>
                <div class="modal-footer">
                    <div id="output2_reject"></div>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success no_app_submit">Tolak</button>
                </div>

                </form>

            </div>
        </div>

    </div>


    <!-- Select2 -->
    <script src="{{ url('lte/plugins/select2/js/select2.full.min.js') }}"></script>
    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        function tbh_param_analis_klik(){
            const para = document.createElement("div");
                let nomerlur = $('#inc').val();
                var juml = parseInt(nomerlur) + parseInt(1);
                $('#inc').val(juml);

                var keterang = `
                    <div class="col-md-8" id="tambah_analis_${juml}">
                        <div class="form-group">
                            <select required name="id_param_analis[]" class="form-control select3" required>
                                <option selected value="0" disabled>-- Pilih Parameter --</option>
                                <?php foreach($parameter_uji as $row) { 
                                    if($pengajuan->tarif_baru == 'tidak'){
                                        $param2 = explode('->', $row->kriteria_uji);
                                    }else{
            
                                        $param2 = explode('|', $row->kriteria_uji);
                                    }
                                    $jml = count($param2);
                                        
                                    if($jml == 2){
                                        $param = $param2[0].'->'.$param2[1];	
                                    }elseif($jml == 3){
                                        $param = $param2[1].'->'.$param2[2];
                                    }elseif($jml == 4){
                                        $param = $param2[2].'->'.$param2[3];
                                    }elseif($jml == 5){
                                        $param = $param2[3].'->'.$param2[4];
                                    }elseif($jml == 6){
                                        $param = $param2[4].'->'.$param2[5];
                                    }elseif($jml == 7){
                                        $param = $param2[5].'->'.$param2[6];
                                    }elseif($jml == 8){
                                        $param = $param2[6].'->'.$param2[7];
                                    }elseif($jml == 9){
                                        $param = $param2[7].'->'.$param2[8];
                                    }else{
                                        $param = $param2[8].'->'.$param2[9];
                                    }
            
                                ?>
                                <option value="<?= $row->id ?>"><?= $param ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Keterangan Tambahan</label>
                            <input type="text" id="tambahan_analis-${juml}" name="tambahan_analis[]" class="form-control">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="tambahan_analis-${juml}">
                                    Simbol
                                </button>
                            </span>
                        </div>
                        <div class="col-md-4">
                            <div class="row" >
                                <button class="btn btn-danger" onclick="myFunction(${juml})">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <br>
                `;

                para.innerHTML = keterang.trim();
                document.getElementById("tampung_param_analis").appendChild(para);

                // Re-inisialisasi Select2 hanya untuk yang baru
                $(".select3").select2({
                    dropdownParent: $('#allParam'),
                    width: '100%' // Tambahan supaya select2 width rapi
                });
        }
        $(document).ready(function() {

            $(".select2").select2();
            $('#tbh_keterangan').click(function() {
                const para = document.createElement("div");
                let nomerlur = $('#inc').val();
                var juml = parseInt(nomerlur) + parseInt(1);
                $('#inc').val(juml);
                var keterang =
                    '<div class="col-md-8"> <div class="form-group"><select name="id_analis[]" id="id_analis" class="form-control select2" required><option selected value="0" disabled>-- Pilih Analis --</option>';

                <?php if(!empty($analis)){ ?>
                <?php foreach($analis as $analisas){ ?>
                keterang +=
                    '<option value="<?= $analisas->id ?>"><?= $analisas->id ?> - <?= $analisas->name ?> - <?= $analisas->total_kerja ?> Tugas</option>';
                <?php } ?>
                <?php } ?>

                keterang +=
                    '</select>	</div>  <div class="form-group"><label>Keterangan Tambahan</label>			<input type="text" id="tambahan-' +
                    juml +
                    '" name="tambahan[]" class="form-control"><span class="input-group-btn"> <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="tambahan-' +
                    juml + '">Simbol</button> </span>  </div> </div> <div class="col-md-4"> ';

                var incre = '<div class="row" id="tambah_analis_' + juml + '">';
                incre += keterang;
                incre += '<button class="btn btn-danger" onclick="myFunction(' + juml +
                    ')"><i class="fa fa-times" aria-hidden="true"></i></button> </div></div>';
                html = incre.trim(); // Never return a space text node as a result
                para.innerHTML = html;
                document.getElementById("div_keterangan").appendChild(para);
                $(".select2").select2({
                    dropdownParent: $('#modalana')
                });
            });

            $("#modalana").on('hidden.bs.modal', function() {
                $(this).removeData('bs.modal');
                document.getElementById("div_keterangan").innerHTML = "";
            });
            $("#allParam").on('hidden.bs.modal', function() {
                $(this).removeData('bs.modal');
                document.getElementById("tampung_param_analis").innerHTML = "";
                document.getElementById("tampung_analis_analis").innerHTML = "";
            });
            $('#btn_tambah_param_analis').click(function() {
                $('#allParam').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                const ana_div = document.createElement("div");
                var analis = `
                    <div class="form-group">
                        <label for="">Analis</label>
                        <select name="analis" id="analis" class="form-control search_analis" required>
                            <option value="0">Pilih Analis</option>
                            <?php foreach ($analis as $data_analis){ ?>
                                <option value="{{ $data_analis->id }}">{{ $data_analis->name }} -
                                    <?= $data_analis->total_kerja ?> Tugas</option>
                            <?php } ?>
                        </select>
                    </div>
                    <button type="button" class="btn btn-success" id="tbh_param_analis" onClick="tbh_param_analis_klik()"><i class="fa fa-plus"></i></button>
                `;

                ana_div.innerHTML = analis.trim();
                document.getElementById("tampung_analis_analis").appendChild(ana_div);
                $(".search_analis").select2({
                    dropdownParent: $('#allParam')
                });
                $('#allParam').modal('show');

            });


            var date_now = '<?php echo date('d/m/Y'); ?>';
            //$('#tgl_mulai').val(date_now);

            $('#tgl_mulai').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                //format:'y-m-d',
                lang: 'en',
                minDate: date_now
            });

            $('#tgl_berakhir').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                //format:'d-m-Y',
                lang: 'en',
                minDate: date_now
            });
            $('.tbh_res').click(function() {
                var id_tr = $('#id_tr').val();
                var satuan = $('#satuan').val();
                // alert(id_prm);

                if (satuan == '') {
                    alert('isian catatan harus lengkap ?');
                    return false;
                }
                var url = "{{ URL('pengajuan/HASIL32') }}";
                $("#tbh_uji").attr("disabled", true);
                $.ajax({
                    data: {
                        id_tr: id_tr,
                        satuan: satuan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: 'POST',
                    url: url,
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest)
                    },
                    success: function(response) {

                        if (response != 'taken') {
                            location.reload();

                        }
                    }
                })
            });
            $('.inputres').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                //alert(val);
                $('#id_tr').val(dt[0]);
                $('#satuan').val(dt[1]);
                $('#modalres').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#modalres").modal('show');
            });
            $('.inputres2').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                // console.log(dt)	
                //alert(dt[0]);
                var latlot = $('#latlot-' + dt[0]).text();
                var latlot2 = $('#latlot2-' + dt[0]).text();
                // console.log(latlot)
                $('#id_sample2').val(dt[0]);
                $('#nama_bahan').val(dt[1]).change();
                $('#ket_sample').val(dt[2]);
                $('#lokasi').val(dt[3]);
                $('#latlot').val(latlot);
                $('#latlot2').val(latlot2);
                $('#acuan').val(dt[4]);
                $('#kl_name_metode').val(dt[7]);
                $('#bakumutu').val(dt[8]);
                $('#detail_nama_bahan').val(dt[9]);
                $('#ket_standart').val(dt[5]);
                $('#keterangan').val(dt[6]);
                $('#modalres2').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#modalres2").modal('show');
            });

            $('.btn_analis').click(function() {
                var id_analis2 = 0;
                $('#modalana').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalana').modal('show');

                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                $('#id_prm').val(dt[0]);

            });

            $('.tbh_analis').click(function() {

                var url = "{{ URL('pengajuan4/updateanalis') }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var id_prm = $('#id_prm').val();
                var id_analis2 = document.getElementsByName('id_analis[]');
                var tambahan = document.getElementsByName('tambahan[]');
                var tampung = "";
                for (var i = 0; i < tambahan.length; i++) {
                    var a = tambahan[i];
                    tampung = tampung + ((i > 0) ? "Þ " : "") + a.value;
                }

                var tampungs = "";
                for (var i = 0; i < id_analis2.length; i++) {
                    var a = id_analis2[i];
                    if (a.value == 0) {
                        alert('Pilih Analis terlebih dahulu');
                        return false;
                    }
                    tampungs = tampungs + ((i > 0) ? "Þ " : "") + a.value;
                }

                $.ajax({
                    data: {
                        id: id_prm,
                        id_analis: tampungs,
                        tambahan: tampung,
                        id_pengajuan: id_pengajuan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#modalana').modal('hide');
                        var status = 'diterima';

                        $("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan +
                            ' telah ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        // 	$("#success-alert").alert('close');
                        // });
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('.ya_app').click(function() {

                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                var id_prm = dt[0];
                var id_analis = dt[1];
                var id_pengajuan = dt[2];
                $("#ya_app").attr("disabled", true);

                var url2 = "{{ URL('pengajuan/inputhasil/update2') }}";

                $.ajax({
                    data: {
                        id: id_prm,
                        st: 2,
                        id_analis: id_analis,
                        id_pengajuan: id_pengajuan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url2,
                    type: "POST",
                    success: function(response) {
                        var status = 'approved';
                        $("#id_text").html('<b>Success,</b> Hasil uji ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        // 	$("#success-alert").alert('close');
                        // 	location.reload();
                        // });
                        $("#ya_app").attr("disabled", false);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            
            $('.no_app').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                //alert(dt);

                $('#id_prm_reject').val(dt[0]);
                $('#id_analis_reject').val(dt[1]);
                $('#id_pengajuan_reject').val(dt[2]);

                $('#modalreject').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#modalreject").modal('show');
            });

            $('.no_app_submit').click(function() {
                //alert(dt);
                var id_prm = $('#id_prm_reject').val();
                var id_analis = $('#id_analis_reject').val();
                var id_pengajuan = $('#id_pengajuan_reject').val();
                var catatan_reject = $('#catatan_reject_reject').val();

                var url = "{{ URL('pengajuan/inputhasil/update2') }}";
                $(".no_app_submit").attr("disabled", true);
                $("#output2_reject").html(
                    '<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>'
                );
                $.ajax({
                    data: {
                        id: id_prm,
                        st: 3,
                        id_analis: id_analis,
                        id_pengajuan: id_pengajuan,
                        catatan_reject: catatan_reject,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_appr').modal('hide');
                        var status = 'Reject';
                        $("#id_text").html('<b>Success,</b> Hasil uji ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        // 	$("#success-alert").alert('close');
                        // 	location.reload();
                        // });
                        $("#no_app").attr("disabled", false);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('#upload').click(function() {
                var id_pengajuan = "{{ @$id_pengajuan }}";
                $('#no_berita_acara').val(id_pengajuan);
                $('#uploadfrm').modal('show');
            });

            $('.del_sample').click(function() {
                alert('Delete kode Sample');
                return false;
            });
            $(".btn_akreditasi2").click(function() {
                var id = $(this).attr('id');
                // alert(id);
                var url = "{{ url('analis/akreditasi') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 0,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Akreditasi diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });
            $(".btn_akreditasi").click(function() {
                var id = $(this).attr('id');
                //alert(id);
                var url = "{{ url('analis/akreditasi') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 1,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Akreditasi diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });

            $(".btn_subkon2").click(function() {
                var id = $(this).attr('id');
                // alert(id);
                var url = "{{ url('analis/subkon') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 0,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Subkon diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });
            $(".btn_subkon").click(function() {
                var id = $(this).attr('id');
                //alert(id);
                var url = "{{ url('analis/subkon') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 1,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Subkon diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });

            $(".btn_akreditasi2_analis").click(function() {
                var id = $(this).attr('id');
                // alert(id);
                var url = "{{ url('analis/akreditasi_analis') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 0,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Akreditasi diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });
            $(".btn_akreditasi_analis").click(function() {
                var id = $(this).attr('id');
                //alert(id);
                var url = "{{ url('analis/akreditasi_analis') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 1,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Akreditasi diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });

            $(".btn_subkon2_analis").click(function() {
                var id = $(this).attr('id');
                // alert(id);
                var url = "{{ url('analis/subkon_analis') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 0,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Subkon diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });
            $(".btn_subkon_analis").click(function() {
                var id = $(this).attr('id');
                //alert(id);
                var url = "{{ url('analis/subkon_analis') }}";
                $.ajax({
                    data: {
                        id: id,
                        st: 1,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Subkon diupdate');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            //    window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });

            $(".btn_delete_param").click(function() {
                if (!confirm('Yakin delete data ini?')) {
                    return false;
                }
                var id = $(this).attr('id');
                var id_pengajuan = <?php echo $id_pengajuan; ?>;
                // alert(id);
                var url = "{{ url('analis/deleteParamByIdParam') }}";
                $.ajax({
                    data: {
                        id: id,
                        id_pengajuan: id_pengajuan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Data telah dihapus');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });
            $('.btn_delete_all_param_ceklis_all').click(function() {
                if ($('input[name="idx[]"]').attr('checked')) {
                    $('input[name="idx[]"]').attr('checked', false);
                } else {
                    $('input[name="idx[]"]').attr('checked', true);
                }
            })
            $(".btn_delete_all_param").click(function() {
                var idx = $('input[name="idx[]"]:checked').map(function() {
                    return $(this).val();
                }).get();
                var id_pengajuan = <?php echo $id_pengajuan; ?>;

                if (!confirm('Yakin delete data ini?')) {
                    return false;
                }

                // Cek apakah ada yang dicentang
                if (idx.length === 0) {
                    alert('Pilih setidaknya satu item untuk dihapus.');
                    return;
                }

                var formData = new FormData();
                formData.append('id', JSON.stringify(idx)); // pastikan array dikirim dalam bentuk string
                formData.append('id_pengajuan', id_pengajuan); // pastikan array dikirim dalam bentuk string
                formData.append('_token', "{{ csrf_token() }}");


                var url = "{{ url('analis/deleteParamByIdParam') }}";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false, // hindari pemrosesan data menjadi string
                    contentType: false, // biarkan browser secara otomatis mengatur contentType
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Data telah dihapus');
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                            // 	$("#success-alert").alert('close');
                            // 	window.location.reload();
                            // });
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            });

            $(".btn_reset_urutan").click(function() {
                if (!confirm('Yakin Reset urutan LHU?')) {
                    return false;
                }
                var id = <?php echo $id_pengajuan; ?>;

                var formData = new FormData();
                formData.append('id', id); 
                formData.append('_token', "{{ csrf_token() }}");


                var url = "{{ url('pengajuan/resetreorder') }}";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false, // hindari pemrosesan data menjadi string
                    contentType: false, // biarkan browser secara otomatis mengatur contentType
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Data telah direset');
                            $("#success-alert").show();
                            location.reload();
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            $("#success-alert").show();
                            location.reload();
                        }
                    }
                });
            })

            $('.edit_param3').click(function() {
                var val = $(this).get(0).id;
                var id = <?php echo $id_pengajuan; ?>;
                $("#showtableLayanan").empty();
                var url = "{{ url('/getHasil') }}" + "/" + id + "/" + val;
                $.get(url, {}, function(data, status) {
                    $("#showtableLayanan").html(data);
                    //console.log(data);
                });
                $('#modalres3').modal('show');
                $('.yes_param3').click(function() {
                    var id_tr2 = $('#id_tr2').val();
                    var catatan_analis3 = $("#catatan_analis3").val();
                    var satuan3 = $("#satuan3").val();
                    var standart = $('#standart').val();
                    var metode_uji = $('#metode_uji').val();
                    var url = "{{ URL('pengajuan/HASIL33') }}";
                    $.ajax({
                        data: {
                            id_prm: id_tr2,
                            standart: standart,
                            metode_uji: metode_uji,
                            satuan: satuan3,
                            catatan_analis: catatan_analis3,
                            _token: "{{ csrf_token() }}"
                        },
                        url: url,
                        type: 'POST',
                        url: url,
                        error: function(XMLHttpRequest) {
                            console.log(XMLHttpRequest)
                        },
                        success: function(response) {
                            location.reload();

                        }
                    })
                });

            });
            $('#print').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('#printk').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var form = '';
                var footnote_id = $('#footnote-spk').val();
                var ttd_kiri_id = $('#ttd_kiri-spk').val();
                var ttd_kanan_id = $('#ttd_kanan-spk').val();
                var url = `{{ URL('form/ik') }}/${id_pengajuan}?footnoteId=${footnote_id}&ttdKiriId=${ttd_kiri_id}&ttdKananId=${ttd_kanan_id}`;
                window.open(url, '_blank');
            });

            $('#printlhu').click(function() {
                //alert('dev');
                $('#confirm_printlhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#confirm_printlhu').modal('show');
            });

            $('.printlhu3').click(function() {
                var opsi = $('input[name="opsiLayanan"]:checked').val();
                var kodesample = $('#kodesample').val();
                var template = $('#template').val();
                var id_pengajuan = "{{ $id_pengajuan }}";
                var kop = $('#kop').val();
                var kop_lampiran = $('#kop_lampiran').val();
                var footer = $('#footer').val();
                var footnote = $('#footnote').val();
                var ttd_kiri = $('#ttd_kiri').val();
                var ttd_kanan = $('#ttd_kanan').val();
                var watermark = $('#watermark').val();
                var judul = $('#judul').val();
                var tembusan = $('#tembusan').val();
                var jml_param = $('#jml_param').val();

                //alert('dee');

                if (opsi == 2) {
                    if (template == 't1') {
                        var url = "{{ URL('form3/hasil_uji') }}/" + kodesample + "/" + template + "&" +
                            kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan + "&" +
                            watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + jml_param;
                        window.open(url, '_blank');
                    } else {
                        var url = "{{ URL('form3/hasil_uji2') }}/" + kodesample + "/" + template + "&" +
                            kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan + "&" +
                            watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + jml_param;
                        window.open(url, '_blank');
                    }
                } else {
                    //alert('dev');
                    if (template == 't1') {
                        var url = "{{ URL('form4/hasil_uji') }}/" + kodesample + "/" + template + "&" +
                            kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan + "&" +
                            watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + jml_param;
                        window.open(url, '_blank');
                    } else {
                        var url = "{{ URL('form4/hasil_uji2') }}/" + kodesample + "/" + template + "&" +
                            kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan + "&" +
                            watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + jml_param;
                        window.open(url, '_blank');
                    }
                }

            });
            $('.simpanlhu').click(function() {
                var opsi = $('input[name="opsiLayanan"]:checked').val();
                var kodesample = $('#kodesample').val();
                var template = $('#template').val();
                var id_pengajuan = "{{ $id_pengajuan }}";
                var kop = $('#kop').val();
                var footer = $('#footer').val();
                var footnote = $('#footnote').val();
                var ttd_kiri = $('#ttd_kiri').val();
                var ttd_kanan = $('#ttd_kanan').val();
                var watermark = $('#watermark').val();
                var judul = $('#judul').val();
                var tembusan = $('#tembusan').val();


                $.ajax({
                    data: {
                        id_pengajuan: id_pengajuan,
                        template: template,
                        kop: kop,
                        footer: footer,
                        footnote: footnote,
                        ttd_kiri: ttd_kiri,
                        ttd_kanan: ttd_kanan,
                        watermark: watermark,
                        judul: judul,
                        tembusan: tembusan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: "{{ URL('simpan/preview') }}",
                    type: "POST",
                    success: function(response) {
                        $('#modalana').modal('hide');
                        var status = 'diterima';

                        $("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan +
                            ' telah ' + status);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('#printP').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                window.open(url, '_blank');
            });
            $('#printlhu2').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";

                var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
                window.open(url, '_blank');
            });


            $("#success-alert").hide();
            $('.btn_appr').click(function() {
                var urutan = <?php echo $next_urutan; ?>;
                var file_lhu = <?php echo $file_lhu; ?>;

                // if (urutan == 15 && file_lhu == 0) {
                // 	alert('Upload LHU yang sudah di tanda tangan');
                // 	return false;
                // } else {


                $('#confirm_appr').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('.next_approver_error').text('');
                $("#confirm_appr").modal('show');
                //alert(file_lhu);
                // }
                //$("#yes_app").attr("disabled", true);

            });

            $('.btn_updateba').click(function() {
                $('#btn_appr2').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                //$('.next_approver_error').text('');
                $("#updateba").modal('show');
            });
            $('.btn_rej').click(function() {
                $('#confirm_rej').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                $("#confirm_rej").modal('show');
            });


            $('.yes_app').click(function() {
                // alert('dev 2');
                var id = <?php echo $id_pengajuan; ?>;
                var nilai = 3;
                var urutan = <?php echo $next_urutan; ?>;
                var role = <?php echo $next_role; ?>;
                var cek = <?php echo !empty($oto->hasiluji_app) ? $oto->hasiluji_app : 0; ?>;
                var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                var jml_approver = <?php echo $jml_approver; ?>;
                var note = $('#note').val();

                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;
                // alert(cek);
                if (jml_st > 0 && cek == 1) {
                    alert('Hasil uji belum selesai, pilih setuju atau tolak');
                    $('#confirm_appr').modal('hide');
                    return false
                }

                if (jml_rjt > 0 && cek == 1) {
                    alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
                    $('#confirm_appr').modal('hide');
                    return false
                }

                //alert('dev');
                //return false;

                var approver = [];
                var id_satker = <?php echo $id_satker; ?>;
                var ada = "{{ $jml_next }}";
                $.each($("input[name='approver[]']:checked"), function() {
                    approver.push($(this).val());
                });
                $('.next_approver_error').text('');
                if (approver.length == 0 && ada > 0) {
                    $('.next_approver_error').text('Tidak ada approver yang dipilih');
                    return false;
                }
                $("#yes_app").attr("disabled", true);
                $("#output").html(
                    '<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>'
                );

                var url = "{{ URL('pengajuan/upd_status') }}";
                $.ajax({
                    data: {
                        id: id,
                        nilai: nilai,
                        urutan: urutan,
                        role: role,
                        note: note,
                        id_jenis_pengujian: id_jenis_pengujian,
                        approver: approver,
                        id_satker: id_satker,
                        jml_approver: jml_approver,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_appr').modal('hide');
                        var status = 'approved';
                        $("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        // 	$("#success-alert").alert('close');
                        // 	location.reload();
                        // });
                        $("#yes_app").attr("disabled", false);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });

            });
            $('.yes_param').click(function() {
                var dt = $('#form_usere').serialize();
                var id_sample = $('#id_sample').val();
                var nama_bahan = $('#nama_bahan').val();
                var ket_sample = $('#ket_sample').val();

                var latlot = $('#latlot').val();
                var latlot2 = $('#latlot2').val();
                var lokasi = $('#lokasi').val();
                var id_jenis = $('#id_jenis').val();
                //alert(dt);
                var url = "{{ URL('sample/editstore2') }}";
                $("#yes_param").attr("disabled", true);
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
                            $("#yes_param").attr("disabled", false);
                        }
                    }
                })
            });
            $('.yes_app2').click(function() {
                var id = <?php echo $id_pengajuan; ?>;
                var nilai = 3;
                var urutan = <?php echo $next_urutan; ?>;
                var role = <?php echo $next_role; ?>;
                var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                var jml_approver = <?php echo $jml_approver; ?>;
                var note = $('#note').val();
                var lhunote = $('#lhunote').val();
                var kesimpulan = $('#kesimpulan').val();
                var approver = [];
                var id_satker = <?php echo $id_satker; ?>;
                var cek = <?php echo !empty($oto->hasiluji_app) ? $oto->hasiluji_app : 0; ?>;
                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;
                // alert(cek);
                if (jml_st > 0 && cek == 1) {
                    alert('Hasil uji belum selesai, pilih setuju atau tolak');
                    $('#confirm_appr').modal('hide');
                    return false
                }

                if (jml_rjt > 0 && cek == 1) {
                    alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
                    $('#confirm_appr').modal('hide');
                    return false
                }

                var ada = {{ $jml_next }};
                $.each($("input[name='approver[]']:checked"), function() {
                    approver.push($(this).val());
                });
                $('.next_approver_error').text('');

                // alert('dev 2');
                // return false;

                if (approver.length == 0 && ada > 0) {
                    $('.next_approver_error').text('Tidak ada approver yang dipilih');
                    return false;
                }
                $("#yes_app2").attr("disabled", true);
                $("#output").html(
                    '<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>'
                );
                var url = "{{ URL('pengajuan/upd_status') }}";
                $.ajax({
                    data: {
                        id: id,
                        lhu: 1,
                        nilai: nilai,
                        urutan: urutan,
                        role: role,
                        note: note,
                        lhunote: lhunote,
                        kesimpulan: kesimpulan,
                        id_jenis_pengujian: id_jenis_pengujian,
                        approver: approver,
                        id_satker: id_satker,
                        jml_approver: jml_approver,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_appr').modal('hide');
                        var status = 'approved';

                        $("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        // 	$("#success-alert").alert('close');
                        // 	location.reload();
                        // });
                        $("#yes_app").attr("disabled", true);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });
            $('.yes_rej').click(function() {
                var id = <?php echo $id_pengajuan; ?>;
                var nilai = 2;
                var urutan = <?php echo $next_urutan; ?>;
                var role = <?php echo $next_role; ?>;
                var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                var note = $('#notes').val();
                var cek = <?php echo !empty($oto->hasiluji_app) ? $oto->hasiluji_app : 0; ?>;
                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;
                // console.log(jml_rjt);
                //alert(cek);

                //return false;
                // if (jml_st > 0 && cek == 1) {
                // 	alert('Hasil uji belum selesai, pilih setuju atau tolak');
                // 	$('#confirm_appr').modal('hide');
                // 	return false
                // }

                if (jml_rjt == 0 && cek == 1) {
                    alert("tidak ada hasil reject,klik silahkan klik approve");
                    $('#confirm_appr').modal('hide');
                    return false
                }

                $("#yes_rej").attr("disabled", true);
                var url = "{{ URL('pengajuan/upd_status') }}";

                $.ajax({
                    data: {
                        id: id,
                        nilai: nilai,
                        urutan: urutan,
                        role: role,
                        note: note,
                        id_jenis_pengujian: id_jenis_pengujian,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_appr').modal('hide');
                        var status = 'rejected';

                        $("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
                        // $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        // 	$("#success-alert").alert('close');
                        // 	location.reload();
                        // });
                        $("#yes_rej").attr("disabled", false);
                        $("#success-alert").show();
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });


            $('#ttd_kiri').attr('disabled', true);
            $("#template").on("change", function() {
                var layanan = $("input[name=opsiLayanan]").val();
                if (this.value == 't1' && layanan == '1') {
                    $('#ttd_kiri').attr('disabled', true);
                    $('#ttd_kiri').val('0').change();
                } else {
                    $('#ttd_kiri').attr('disabled', false);
                }
            });
        });

        function chekedAllApprove() {
            var cek = $('#cheked').text();
            if (cek == 'Checked') {
                $('#cheked').text('Unchecked');
                $(".appr").prop('checked', true);
            } else {
                $('#cheked').text('Checked');
                $(".appr").prop('checked', false);
            }

        }

        function myFunction(juml) {
            const element = document.getElementById("tambah_analis_" + juml);
            element.remove()
        }

        $(document).ready(function() {
            $('#simbol').on('show.bs.modal', function(event) {
                var div = $(event.relatedTarget);
                var modal = $(this);
                modal.find('#id_simbol').val(div.data('id'));
            });
        });

        function simbol(value) {
            var id = $('#id_simbol').val();
            var hasil = $('#' + id).val();
            var gabung = hasil + value;
            $('#' + id).val(gabung);
        }

        function pilih_paket(value) {
            var jsone = JSON.parse(value);
            var div_tampung_paket = document.getElementById("div_tampung_paket");
            div_tampung_paket.innerHTML = '';

            const para = document.createElement("div");
            let nomerlur = $('#inc').val();
            var juml = parseInt(nomerlur) + parseInt(jsone.length);
            var jumli = parseInt(nomerlur);
            $('#inc').val(juml);
            var incre = '';
            var keterang = '';
            for (var i = 0; i < jsone.length; i++) {
                jumli++;
                console.log(i);
                keterang =
                    '<div class="col-md-8"> <div class="form-group"><select name="id_analis[]" id="id_analis" class="form-control select2" required><option selected value="0" disabled>-- Pilih Analis --</option>';

                <?php if(!empty($analis)){ ?>
                <?php foreach($analis as $analisas){ ?>
                keterang +=
                    '<option value="<?= $analisas->id ?>"><?= $analisas->id ?> - <?= $analisas->name ?> - <?= $analisas->total_kerja ?> Tugas</option>';
                <?php } ?>
                <?php } ?>

                keterang +=
                    '</select>	</div>  <div class="form-group"><label>Keterangan Tambahan</label>			<input type="text" id="tambahan-' +
                    jumli + '" name="tambahan[]" class="form-control" value="' + jsone[i] +
                    '"><span class="input-group-btn"> <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="tambahan-' +
                    jumli + '">Simbol</button> </span>  </div> </div> <div class="col-md-4"> ';

                incre += '<div class="row" id="tambah_analis_' + jumli + '">';
                incre += keterang;
                incre += '<button class="btn btn-danger" onclick="myFunction(' + jumli +
                    ')"><i class="fa fa-times" aria-hidden="true"></i></button> </div></div>';
            }

            html = incre.trim(); // Never return a space text node as a result
            para.innerHTML = html;
            document.getElementById("div_tampung_paket").appendChild(para);

            $(".select2").select2({
                dropdownParent: $('#modalana')
            });
        }

        $("#unduh-kaji-ulang").click(function() {
            var id_pengajuan = "{{ $id_pengajuan }}";
            var footnote_id = $('.footnote').val();
            var url = `{{ URL('form/kaji') }}/${id_pengajuan}?footnoteId=${footnote_id}`;
            window.open(url, '_blank');
        })

        $(document).ready(function() {
            $.ajax({
                url: '/footnote/list',
                method: 'GET',
                success: function(response) {
                    $('.footnote').empty();
                    $('.footnote').append('<option value="0" selected>-Pilih Footnote-</option>');
                    $.each(response.data, function(key, value) {
                        $('.footnote').append('<option value="' + value.id + '">' + value
                            .footnote + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
        });
    </script>

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
            });
        </script>
    @endif

@endsection
