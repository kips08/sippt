@extends('layouts/app')
@section('title', 'Kalibrasi')
@section('judul_utama', 'Kalibrasi')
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
    $jml_sample = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>
    <div class="modal fade" role="dialog" id="modalana" style="overflow:hidden;">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Pilih Team</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Team</label>
                        <select name="id_analis" id="id_analis" class="form-control select2" required>
                            <option selected value="0" disabled>-- Pilih Team --</option>
                            @if (!empty($analis))
                                @foreach ($analis as $analis)
                                    <option value="{{ $analis->id }}"> {{ $analis->id }} - {{ $analis->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan Tambahan</label>
                        <input type="text" id="tambahan" name="tambahan" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol"
                                data-id="tambahan">Simbol</button>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="id_prm" id="id_prm">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Simpan</button>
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
                    <h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong> pengajuan
                        ini ?</h4>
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
                                    <label>Keterangan LHU</label>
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
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" class="appr" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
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

    <div class="modal fade" role="dialog" id="modalres">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Input Resolusi Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <input type="hidden" class="form-control" id="id_prm4" name="id_prm4" value="">
                    <div id="hs" name="hs">

                        <div class="input-group">
                            <input type="text" class="form-control" id="kl_resolusi" name="kl_resolusi">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol"
                                    data-id="kl_resolusi">Simbol</button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_res" id="tbh_res">Update</button>
                </div>
            </div>
        </div>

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
    $jns_pengujian = !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
    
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
    $file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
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
    if ($status != 4) {
        $jmlinbox = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1);
        $cekurutan = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
        if ($cekurutan->urutan != $next_urutan) {
            DB::table('tbl_uji_kalibrasi')
                ->where('id_pengajuan', $id_pengajuan)
                ->update(['next_urutan' => $cekurutan->urutan]);
        }
    }
    $jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
    ?>
    <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
        <div id="id_text"><b>Welcome</b></div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissable">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissable">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <!-- <div class="col-lg-12"> -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
                        enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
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
                                                    <label>Alamat Kontak (*)</label> </td>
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
                                                    <label>Tanggal Order</label> </td>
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
                                                <td colspan="3" align="right" class="form-control-label">
                                                    <div class="table-responsive">
                                                        <table id="example88" class="table table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th style="text-align:center; width:4%">No.</th>
                                                                    <th style="text-align:center; width:4%">Nomor Kalibrasi
                                                                    </th>
                                                                    <th style="text-align:center; width:10%">Jenis
                                                                        Kalibrasi</th>
                                                                    <th style="text-align:center; width:10%">Nama Alat</th>
                                                                    <th style="text-align:center; width:10%">Kapasitas</th>
                                                                    <th style="text-align:center; width:10%">Titik
                                                                        Kalibrasi</th>
                                                                    <th style="text-align:center; width:10%">Metode
                                                                        Kalibrasi</th>

                                                                    <th style="text-align:center; width:20%">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $i = 1;
                                                                $total = 0;
                                                                if (!empty($sample)) {
                                                                    foreach ($sample as $n) {
                                                                        $info = '';
                                                                        $info = $n->id_sample . 'Þ' . $n->nama_bahan . 'Þ' . $n->ket_sample . 'Þ' . $n->kl_pabrik . 'Þ' . $n->kl_tipe . 'Þ' . $n->kl_seri . 'Þ' . $n->kl_resolusi . 'Þ' . $n->kl_kapasitas . 'Þ' . $n->kl_titik . 'Þ' . $n->kl_name_metode . 'Þ' . $n->kl_val_metode . 'Þ' . $n->kl_nomor . 'Þ' . $n->tempat_kalibrasi . 'Þ' . $n->keterangan;
                                                                
                                                                        echo '<tr>';
                                                                        echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->kl_nomor . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->nama_bahan . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->kl_kapasitas . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->kl_titik . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $n->kl_name_metode . '</td>';
                                                                        if ($next_urutan < 14 && $status < 4) {
                                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                																				<a href="#" title="Delete" id="' .
                                                                                $info .
                                                                                '" class="edit_param"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Edit</button></a></td>';
                                                                        } else {
                                                                            echo '<td align="center" style="vertical-align: middle;"></td>';
                                                                        }
                                                                        echo '</tr>';
                                                                    }
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="right" class="form-control-label">
                                                    @if ($oto->analis == 1)
                                                        <p class="card-text">
                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">ID</th>
                                                                        <th style="text-align:center; width:10%">Kode Alat
                                                                        </th>
                                                                        <th style="text-align:center; width:4%">Nomor
                                                                            Kalibrasi</th>
                                                                        <th style="text-align:center; width:10%">Tipe</th>
                                                                        <th style="text-align:center; width:20%">Parameter
                                                                            Kalibrasi</th>
                                                                        <th style="text-align:center; width:20%">Catatan CS</th>
                                                                        <th style="text-align:center; width:10%">Nama/Jml
                                                                            Analis</th>
                                                                        <th style="text-align:center; width:10%">Action
                                                                        </th>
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
                                                                            if ($h->jenis == 0) {
                                                                                $info = '<button type="button" id="info" class="btn btn-primary pull-left btn_edit_param2">Parameter Uji</i></button>';
                                                                            } elseif ($h->jenis == 1) {
                                                                                $info = '<button type="button" id="info" class="btn btn-success pull-left btn_edit_param2">Alat</i></button>';
                                                                            } else {
                                                                                $info = '<button type="button" id="info" class="btn btn-warning pull-left btn_edit_param2">Orang</i></button>';
                                                                            }
                                                                            $val_ana = DB::table('tbl_jadwalkomite')->select(DB::raw('count(user_id) as count'))->where('id_param', $h->id)->first();
                                                                            $name_ana = DB::table('tbl_jadwalkomite')->join('users', 'users.id', '=', 'tbl_jadwalkomite.user_id')->where('id_param', $h->id)->get();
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
                                                                            if ($h->jenis == 0) {
                                                                                echo '<tr>';
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $h->id . '.</td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $h->kode_sample . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;">' . $h->kl_nomor . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $st . '<br>' . $info . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $param . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $h->catatan_cs . '</td>';
                                                                                echo '<td style="vertical-align: middle;">';
                                                                    
                                                                                $info2 = '';
                                                                                foreach ($name_ana as $p2) {
                                                                                    $info2 = $info2 . ', ' . $p2->name;
                                                                                }
                                                                                echo substr($info2, 2);
                                                                                echo ' <b>(' . $val_ana->count . ')</b>';
                                                                    
                                                                                echo '</td>';
                                                                                echo '<td style="vertical-align: right;">';
                                                                                echo '<input type="hidden" id="ya_id" value="">';
                                                                                if ($h->jenis == 0) {
                                                                                    if ($val_ana->count == 0) {
                                                                                        echo '<button type="button" id="' . $info1 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i>Assign Team </button></td>';
                                                                                    } else {
                                                                                        echo '<button type="button" id="' . $info1 . '" class="btn btn-red disabled"><i class="fa fa-check"></i>Assign Team </button></td>';
                                                                                    }
                                                                                } else {
                                                                                    echo '<button type="button" id="' . $info1 . '" class="btn btn-red disabled"><i class="fa fa-check"></i>Assign Team </button></td>';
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
                                                        <p class="card-text">
                                                        <div class="table-responsive">
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:10%">Parameter
                                                                        </th>
                                                                        <th style="text-align:center; width:15%">Nama Team
                                                                        </th>
                                                                        <th style="text-align:center; width:15%">Keterangan
                                                                            Tambahan</th>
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
                                                                            echo '<tr>';
                                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
                                                                            echo '<td style="vertical-align: middle;">' . $h->catatan_analis . '</td>';
                                                                            if ($oto->analis_app == 1) {
                                                                                echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_delete_param"><i class="fa fa-trash"></i> Delete</button></td>';
                                                                            } else {
                                                                                echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_delete_param disabled" style="display:none;"><i class="fa fa-trash"></i> Delete</button></td>';
                                                                            }                                                                            
                                                                            echo '</tr>';
                                                                        }
                                                                    }
                                                                    
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                            </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                        @elseif($oto->huji == 1)
                                                            <p class="card-text">
                                                            <div class="table-responsive">
                                                                <table id="example88"
                                                                    class="table table-bordered table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="text-align:left; width:15%">Kode
                                                                                Alat</th>
                                                                            <th style="text-align:left; width:10%">
                                                                                No.Kalibrasi</th>
                                                                            <th style="text-align:left; width:15%">Nama
                                                                                Alat</th>
                                                                            <th style="text-align:left; width:15%">
                                                                                Parameter</th>
                                                                            <th style="text-align:left; width:10%">Resolusi
                                                                            </th>

                                                                            <th style="text-align:left; width:15%">Lampiran
                                                                                Laporan</th>
                                                                            <th style="text-align:left; width:10%">Action
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i = 1;
                                                                        if (!empty($pic_ppc)) {
                                                                            foreach ($pic_ppc as $h) {
                                                                                $idsampee = $h->id_sample;
                                                                                $idparam = $h->id_parameter_uji;
                                                                                $stu = DB::table('tbl_uji_sample')->where('id_sample', $idsampee)->first();
                                                                                $pra = DB::table('tbl_uji_parameter')->where('id', $idparam)->first();
                                                                                $kodesamp = !empty($stu->kode_sample) ? $stu->kode_sample : 0;
                                                                                $baku_mutu = !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;
                                                                                $info = $h->id_tr . 'Þ' . $kodesamp;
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
                                                                        
                                                                                $info3 = $h->id_tr . 'Þ' . $h->user_id . 'Þ' . $h->id_pengajuan;
                                                                                if ($h->tipe == 1) {
                                                                                    $st = 'Insitu';
                                                                                } else {
                                                                                    $st = 'Laboratorium';
                                                                                }
                                                                                $info4 = $h->id_sample . 'Þ' . $h->kl_resolusi;
                                                                        
                                                                                echo '<tr>';
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $kodesamp . '.</td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 50px;">' . $stu->kl_nomor . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->ket_sample . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;">' . $param . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $stu->kl_resolusi;
                                                                                echo '<br><button type="button" id="' . $info4 . '" class="btn btn-success pull-left inputres"> <i class="fa fa fa-edit"></i></button>';
                                                                                echo '</td>';
                                                                                echo '<td style="vertical-align: middle;">
                                                                        																					<button type="button" id="' .
                                                                                    $h->id_tr .
                                                                                    '" class="btn btn-danger pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button>
                                                                        																					<button type="button" id="' .
                                                                                    $info .
                                                                                    '" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i></button>
                                                                        																					</td>';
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
                                                        @else
                                                            <p class="card-text">
                                                            <div class="table-responsive">
                                                                <table id="example88"
                                                                    class="table table-bordered table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="text-align:center; width:4%">No.
                                                                            </th>
                                                                            <th style="text-align:left; width:15%">Kode
                                                                                Alat</th>
                                                                            <th style="text-align:left; width:15%">
                                                                                No.Kalibrasi</th>
                                                                            <th style="text-align:left; width:15%">Metode
                                                                            </th>
                                                                            <th style="text-align:left; width:15%">Titik
                                                                            </th>
                                                                            <th style="text-align:left; width:15%">Nama
                                                                                Alat</th>
                                                                            <th style="text-align:left; width:15%">
                                                                                Parameter</th>
                                                                            <th style="text-align:left; width:15%">Acuan
                                                                            </th>
                                                                            <th style="text-align:left; width:15%">Lampiran
                                                                                Laporan</th>
                                                                            <th style="text-align:center; width:15%">Status
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i = 1;
                                                                        if (!empty($pic_ppc)) {
                                                                            foreach ($pic_ppc as $h) {
                                                                                $idsampee = $h->id_sample;
                                                                                $idparam = $h->id_parameter_uji;
                                                                                $stu = DB::table('tbl_uji_sample')->where('id_sample', $idsampee)->first();
                                                                                $pra = DB::table('tbl_uji_parameter')->where('id', $idparam)->first();
                                                                                $kodesamp = !empty($stu->kode_sample) ? $stu->kode_sample : 0;
                                                                                $baku_mutu = !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;
                                                                                //$info2 = $h->id_param;
                                                                                $info3 = $h->id_tr . 'Þ' . $h->user_id . 'Þ' . ($h->$info2 = $h->id);
                                                                                $info = $h->id_tr . 'Þ' . $kodesamp;
                                                                        
                                                                                if ($h->st == 2 || $h->st == 4) {
                                                                                    $stat = 'Approve';
                                                                                } elseif ($h->st == 3 || $h->st == 5) {
                                                                                    $stat = 'Reject';
                                                                                } else {
                                                                                    $stat = 'Sedang Proses';
                                                                                }
                                                                        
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
                                                                        
                                                                                echo '<tr>';
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                        
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $kodesamp . '.</td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->kl_nomor . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->kl_name_metode . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->kl_titik . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->ket_sample . '</div></td>';
                                                                                echo '<td style="vertical-align: middle;">' . $param . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $h->kl_acuan . '</td>';
                                                                                echo '<td style="vertical-align: middle;">
                                                                        																				<button type="button" id="' .
                                                                                    $h->id_tr .
                                                                                    '" class="btn btn-danger pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button>
                                                                        																				<button type="button" id="' .
                                                                                    $info .
                                                                                    '" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i></button>
                                                                        																					</td>';
                                                                                echo '<td style="vertical-align: right;">' . $stat . '</td>';
                                                                                echo '</tr>';
                                                                            }
                                                                        }
                                                                        
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            </p>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="100%" align="right" colspan="3"
                                                    class="form-control-label">



                                                </td>
                                            </tr>

                                        </table><!--table-->
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <?php
                                        //  echo $no_berita_acara;
                                        //   echo $oto->lhusimpul;
                                        // echo "<br>";
                                        //  eccho
                                        ?>
                                        @if (!empty($role_urutan))
                                            @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                <?php
											
											$analis_cek = DB::table('tbl_jadwalkomite')->selectRaw('distinct id_param')
															->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param','=','tbl_uji_parameter.id')
															->where('tbl_jadwalkomite.id_pengajuan',$id_pengajuan)->get();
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
                                                            ->get();
											$terima_cek = DB::table('tbl_jadwalkomite')->selectRaw('distinct id_param')
															->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param','=','tbl_uji_parameter.id')
															->where('tbl_jadwalkomite.id_pengajuan',$id_pengajuan)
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
                                    </td>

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

                                </tr>
                            </table><!--table-->
                        </div>
                    </form> <!--form-->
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
                                @if ($next_urutan > 9 or $status == 4)
                                    <tr class="header_kolom">
                                        <th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
                                    </tr>
                                    <tr>
                                        <td style='text-align:left;vertical-align:middle'>
                                            @if ($status != 4 || $status != 2)
                                                <button type="button" class="btn btn-success" id="printlhu"
                                                    style="margin-left:10px;">PRINT HASIL</button>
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
                            </table>
                        </form>
                    </div>
                </div><!--./card-body-->
            </div><!--./card-->
        </div><!-- ./col-lg-3-->
        <!-- </div>  ./col-lg-12 -->
    </div><!-- ./row-->

    <div class="modal fade" role="dialog" id="modal_vlamp">
        <div class="modal-dialog">
            <div class="modal-content" style="width:150%">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>File Lampiran</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="id_pengajuan" value ="{{ @$id_pengajuan }}"
                                class="form-control">
                            <input type="hidden" class="form-control" id="id_prm4" name="id_prm4" value="">
                            <table id="example88" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:4%">No.</th>
                                        <th style="text-align:center; width:40%">Parameter</th>
                                        <th style="text-align:center; width:40%">Nama File</th>
                                        <th style="text-align:center; width:30%">Action </th>
                                    </tr>
                                </thead>
                                <tbody id="lampiran">
                                </tbody>

                            </table>


                        </div>
                    </div>

                </div>
                <div class="modal-footer">

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="modal_param">
        <div class="modal-dialog" style="width:800px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Deskripsi Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">

                    <form role="form" id="form_usere">
                        {{ csrf_field() }}
                        <!-- text input -->
                        <input type="hidden" class="form-control" id="id_sample2" name="id_sample" value="">
                        <span class="label label-danger pull-right al_prs_error"></span>
                        <div class="row align-items-center">
                            <div class="col-4">
                                <label>Jenis Kalibrasi</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <select id="nama_bahan" name="nama_bahan" class="form-control">
                                    <option value="" disabled>Jenis Kalibrasi</option>
                                    <option value="awal">Kalibrasi Awal</option>
                                    <option value="ulang">Kalibrasi Ulang</option>
                                    <option value="tambah">Penambahan Ruang Lingkup</option>
                                </select>
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Tempat Kalbrasi</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="tempat_kalibrasi" name="tempat_kalibrasi" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Nama Alat</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="keterangan" name="keterangan" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Nomor Kalibrasi</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_nomor2" name="kl_nomor2" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;display:none;">
                            <div class="col-4">
                                <label>Pabrik Pembuat</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_pabrik" name="kl_pabrik" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;display:none;">
                            <div class="col-4">
                                <label>Type</label><span class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_tipe" name="kl_tipe" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;display:none;">
                            <div class="col-4">
                                <label>Nomor Seri</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_seri" name="kl_seri" class="form-control">
                            </div>
                        </div>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Kapasitas</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_kapasitas" name="kl_kapasitas" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;display:none;">
                            <div class="col-4">
                                <label>Resolusi</label><span
                                    class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_resolusi" name="kl_resolusi" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Titik Kalibrasi</label><span
                                    class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_titik" name="kl_titik" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Metode Kalibrasi</label><span
                                    class="label label-danger pull-right kl_name_metode"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="kl_name_metode" name="kl_name_metode" class="form-control">
                            </div>
                        </div>

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Acuan</label><span class="label label-danger pull-right acuan"></span>
                            </div>
                            <div class="col-8">
                                <!-- <input type="text" id="acuan" name="acuan" class="form-control"> -->
                                <select id="acuan" name="acuan" class="form-control">
                                    <option value="-">-- Pilih Acuan --</option>
                                    @foreach ($acuan as $acu)
                                        <option value="{{ $acu->acuan }}">{{ $acu->acuan }}</option>
                                    @endforeach
                                </select>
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
                            <!-- <div class="radio-inline">
           <label>
            <input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
            Asli
           </label>
          </div> -->
                            <div class="radio-inline">
                                <label>
                                    <input type="radio" name="opsiLayanan" id="opsi2" value="2"
                                        checked="checked">
                                    Salinan<br>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{ @$id_pengajuan }}">
                            <div class="form-group">
                                <label><br>Pilih Kode Alat</label><span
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
                                    <option id="t2" value="t2">Cap Basah</option>
                                    <option id="t1" value="t1">Elektronik</option>
                                </select>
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
                            <div class="form-group" style="display: none;">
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
                            <div class="form-group" style="display: none;">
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
                                <label><br>Pilih Logo Kiri</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="logo_kiri" id="logo_kiri" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($logos))
                                        @foreach ($logos as $data)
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
                            <button type="button" class="btn btn-warning printlhu3">Proses Print</button>
                            <button type="button" class="btn btn-primary simpanlhu">Simpan</button>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="modal_lamp">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="post" id="upload_form2" enctype="multipart/form-data">
                                <div class="alert alert-danger print-error-msg" style="display:none">
                                    <ul></ul>
                                </div>

                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="form-group">
                                    <input type="hidden" name="id_pengajuan" value ="{{ $id_pengajuan }}"
                                        class="form-control">
                                    <input type="hidden" class="form-control" id="id_prm2" name="id_prm2"
                                        value="">
                                    <input type="hidden" class="form-control" id="kode_sample" name="kode_sample"
                                        value="">
                                    <label>Lampiran : (Max : 20 mb)</label>
                                    <input type="file" name="gambar" id="gambar" class="form-control">

                                </div>

                                <div class="form-group">
                                    <button class="btn btn-success upload-image" id="upload2" name="upload2"
                                        type="submit">Upload</button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
                <div class="modal-footer">

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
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
    <script src="{{ url('lte/plugins/select2/js/select2.full.min.js') }}"></script>
    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(".select2").select2();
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

            $('.edit_param').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                $('#id_sample2').val(dt[0]);
                $('#nama_bahan').val(dt[1]);
                $('#ket_sample').val(dt[2]);
                $('#kl_pabrik').val(dt[3]);
                $('#kl_tipe').val(dt[4]);
                $('#kl_seri').val(dt[5]);
                $('#acuan').val(dt[10]).change();
                $('#kl_kapasitas').val(dt[7]);
                $('#kl_resolusi').val(dt[7]);
                $('#kl_titik').val(dt[8]);
                $('#kl_name_metode').val(dt[9]);
                $('#kl_nomor2').val(dt[11]);
                $('#tempat_kalibrasi').val(dt[12]);
                $('#keterangan').val(dt[13]);
                $('#modal_param').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modal_param').modal('show');
            });

            $('.yes_param').click(function() {
                var dt = $('#form_usere').serialize();
                var id_sample = $('#id_sample').val();
                var nama_bahan = $('#nama_bahan').val();
                var ket_sample = $('#ket_sample').val();

                var kl_pabrik = $('#kl_npabrik').val();
                var kl_tipe = $('#kl_tipe').val();
                var kl_seri = $('#kl_seri').val();
                var kl_kapasitas = $('#kl_kapasitas').val();
                var kl_resolusi = $('#kl_resolusi').val();
                var kl_titik = $('#kl_titik').val();
                var id_jenis = $('#id_jenis').val();
                var kl_name_metode = $('#kl_name_metode').val();

                var url = "{{ URL('sample/edit3') }}";
                $(".yes_param").attr("disabled", true);
                $(".yes_param").text("Loading...");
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
                            $(".yes_param").attr("disabled", false);

                        }
                    }
                })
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
                var id_analis2 = $("[name='id_analis'] option:selected").val();
                var id_prm = $('#id_prm').val();
                var tambahan = $('#tambahan').val();

                $.ajax({
                    data: {
                        id: id_prm,
                        id_analis: id_analis2,
                        tambahan: tambahan,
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
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('.ya_app').click(function() {

                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                //alert(dt);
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
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#ya_app").attr("disabled", false);
                        });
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
                var id_prm = dt[0];
                var id_analis = dt[1];
                var id_pengajuan = dt[2];

                var url = "{{ URL('pengajuan/inputhasil/update2') }}";
                $("#no_app").attr("disabled", true);
                $("#output2").html(
                    '<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>'
                    );
                $.ajax({
                    data: {
                        id: id_prm,
                        st: 3,
                        id_analis: id_analis,
                        id_pengajuan: id_pengajuan,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#confirm_appr').modal('hide');
                        var status = 'Reject';
                        $("#id_text").html('<b>Success,</b> Hasil uji ' + status);
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#no_app").attr("disabled", false);
                        });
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
            $('.x_lhu').click(function() {
                $('#sample_lhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#sample_lhu').modal('show');
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                var id_sample = dt[0];
                var kode_lab = dt[1];
                var kode_lhu = "{{ $kode_lhu }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";

                var currentTime = new Date()
                var year = currentTime.getFullYear();
                var bln = currentTime.getMonth();
                var bln = bln + 1;
                year = year.toString().substr(-2);
                //bln = m.toString();
                var pbln = ('' + bln).length;

                if (bln == 1) {
                    blne = "I";
                } else if (bln == 2) {
                    blne = "II";
                } else if (bln == 3) {
                    blne = "III";
                } else if (bln == 4) {
                    blne = "IV";
                } else if (bln == 5) {
                    blne = "V";
                } else if (bln == 6) {
                    blne = "VI";
                } else if (bln == 7) {
                    blne = "VII";
                } else if (bln == 8) {
                    blne = "VIII";
                } else if (bln == 9) {
                    blne = "IX";
                } else if (bln == 10) {
                    blne = "X";
                } else if (bln == 11) {
                    blne = "XI";
                } else {
                    blne = "XII";
                }
                var kode_satker = "{{ $kode_satker }}";
                var url = "{{ URL('pengajuan/gen_lhu') }}";
                $.ajax({
                    data: {
                        kode_satker: kode_satker,
                        id_pengajuan: id_pengajuan,
                        bln: blne,
                        year: year,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#x_lhu').modal('hide');
                        var status = 'LHU telah update';
                        //	$("#id_text").html('<b>Success,</b> Generate kode LHU');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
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
                var logo_kiri = $('#logo_kiri').val();

                if (opsi == 2) {
                    if (template == 't1') {
                        var url = "{{ URL('gabunganform51/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                    } else {
                        var url = "{{ URL('gabunganform51/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                    }
                } else {
                    // alert(template);
                    if (template == 't1') {
                        var url = "{{ URL('gabunganform52/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                    } else {
                        var url = "{{ URL('gabunganform52/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                    }
                }
                // if (opsi == 2) {
                // 	var id_pengajuan = "{{ $id_pengajuan }}";
                // 	var url = "{{ URL('form4/hasil_uji2') }}/" + id_pengajuan + "/" + kodesample;
                // 	window.open(url, '_blank');
                // } else {
                // 	var id_pengajuan = "{{ $id_pengajuan }}";
                // 	var url = "{{ URL('form4/hasil_uji') }}/" + id_pengajuan;
                // 	window.open(url, '_blank');

                // }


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
                var url = "{{ URL('form4/penerimaan') }}/" + id_pengajuan;
                window.open(url, '_blank');
            });
            $('.printlhu2').click(function() {
                var val = $(this).get(0).id;
                //alert(val);

                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var url = "{{ URL('form4/hasil_uji') }}/" + val;
                window.open(url, '_blank');

            });

            $('.viewlamp').click(function() {
                var id = $(this).get(0).id;
                //alert(val);
                $.ajax({
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    url: "{{ URL('analis/getLamp') }}",
                    type: "POST",
                    success: function(response) {
                        $('#lampiran').html(response);
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
                $('#id_prm4').val(id);
                $('#modal_vlamp').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#modal_vlamp").modal('show');
            });

            $(".btn_delete_param").click(function() {
                if (!confirm('Are you sure?')) {
                    return false;
                }
                var id = $(this).attr('id');
                // alert(id);
                var url = "{{ url('analis/deleteParamByIdParam') }}";
                $.ajax({
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            $("#id_text").html('<b>Success,</b> Data telah dihapus');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                window.location.reload();
                            });
                        } else {
                            $("#id_text").html('<b>Error,</b>' + response.pesan);
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                window.location.reload();
                            });
                        }
                    }
                });
            });

            $("#success-alert").hide();
            $('.btn_appr').click(function() {
                var urutan = <?php echo $next_urutan; ?>;
                var file_lhu = <?php echo $file_lhu; ?>;
                // alert(urutan);

                // if (urutan == 12 && file_lhu == 0) {
                // alert('Upload LHU yang sudah di tanda tangan');
                // return false;
                // } else {


                $('#confirm_appr').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('.next_approver_error').text('');
                $("#confirm_appr").modal('show');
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
                var cek = <?php echo !empty($oto->hasiluji_app) ? $oto->hasiluji_app : 0; ?>;
                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;
                var approver = [];
                var id_satker = <?php echo $id_satker; ?>;
                var ada = {{ $jml_next }};
                $.each($("input[name='approver[]']:checked"), function() {
                    approver.push($(this).val());
                });
                $('.next_approver_error').text('');

                //alert(cek);
                //return false;

                if (jml_st > 0 && cek == 1) {
                    alert('Hasil uji belum selesai, pilih approve atau reject');
                    $('#confirm_appr').modal('hide');
                    return false
                }

                if (jml_rjt > 0 && cek == 1) {
                    alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
                    $('#confirm_appr').modal('hide');
                    return false
                }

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
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#yes_app").attr("disabled", true);
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('.yes_app').click(function() {

                var id = <?php echo $id_pengajuan; ?>;
                var nilai = 3;
                var urutan = <?php echo $next_urutan; ?>;
                var role = <?php echo $next_role; ?>;
                var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                var jml_approver = <?php echo $jml_approver; ?>;
                var note = $('#note').val();
                var cek = <?php echo !empty($oto->hasiluji_app) ? $oto->hasiluji_app : 0; ?>;
                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;
                // alert(cek);
                //return false;

                if (jml_st > 0 && cek == 1) {
                    alert('Hasil uji belum selesai, pilih approve atau reject');
                    $('#confirm_appr').modal('hide');
                    return false
                }

                if (jml_rjt > 0 && cek == 1) {
                    alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
                    $('#confirm_appr').modal('hide');
                    return false
                }

                var approver = [];
                var id_satker = <?php echo $id_satker; ?>;
                var ada = {{ $jml_next }};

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
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#yes_app").attr("disabled", false);
                        });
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
                // alert(cek);
                if (jml_st > 0 && cek == 1) {
                    alert('Hasil uji belum selesai, pilih approve atau reject');
                    $('#confirm_appr').modal('hide');
                    return false
                }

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
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#yes_rej").attr("disabled", false);
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $(".btn_delete_attach").click(function() {
                var id = $(this).attr('id');
                //alert(id);

                var url = "{{ url('analis/deleteattach') }}";
                $.ajax({
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.reload();

                        } else {
                            window.location.reload();

                        }
                    }
                });



            });

            $('.inputlamp').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                $('#id_prm2').val(dt[0]);
                $('#kode_sample').val(dt[1]);
                $('#modal_lamp').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $("#modal_lamp").modal('show');
            });

            $('#upload_form2').on('submit', function(event) {
                event.preventDefault();
                // $('#id_prm').val(val);
                var id_pengajuan = "{{ $id_pengajuan }}";
                var lk = "{{ URL('DataPengajuan3/view') }}/" + id_pengajuan;
                var file = $('#gambar').val();
                var id_tr = $('#id_prm2').val();
                //var dt = $("#upload_form").serialize();
                //alert(id_tr);
                $('.upload-image').text("Proses....");
                $('.upload-image').prop('disabled', true);

                var formData = new FormData();
                formData.append('id_pengajuan', id_pengajuan);
                formData.append('id_tr', id_tr);
                formData.append('gambar', document.querySelector('#gambar').files[0]);
                $.ajax({
                    url: "{{ route('Upload.store33') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {
                        window.location = lk;
                    }
                })
            });

        });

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

        $('.inputres').click(function() {
            var val = $(this).get(0).id;
            var dt = val.split('Þ');
            $('#id_prm4').val(dt[0]);
            $('#kl_resolusi').val(dt[1]);
            $('#modalres').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#modalres").modal('show');
        });

        $('.tbh_res').click(function() {
            var id_prm = $('#id_prm4').val();
            var kl_resolusi = $('#kl_resolusi').val();
            // alert(id_prm);

            if (kl_resolusi == '') {
                alert('isian catatan harus lengkap ?');
                return false;
            }
            var url = "{{ URL('pengajuan3/HASIL32') }}";
            $("#tbh_uji").attr("disabled", true);
            $.ajax({
                data: {
                    id_prm: id_prm,
                    kl_resolusi: kl_resolusi,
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
@endsection
