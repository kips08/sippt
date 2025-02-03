@extends('layouts/app')
@section('title', 'GRK')
@section('judul_utama', 'GRK')
@section('judul_sub', 'GRK')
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

    <?php
    $jml_sample = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>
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


    <div class="modal fade" role="dialog" id="confirm_appr">
        <div class="modal-dialog" style="width:560px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Konfirmasi </strong></h4>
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


                    <div class="row">
                        <label></label><span class="label label-danger pull-right next_approver_error"></span>
                    </div>
                    @if ($pengajuan->next_urutan == 8)
                        <div class="row">
                            <div class="col-6">
                                <div class="form-label">Ketua Verifikator/Validator</div>
                                <div class="form-control-label">
                                    <?php
                                    $hidden = '';
                                    $checked = '';
                                    foreach ($next_approver as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        echo '<input type="radio" name="ketuaVV" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" class="form-ketua"><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-label">Anggota Verifikator/Validator</div>
                                <div class="form-control-label form-anggota">
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col">
                                <div class="form-control-label">
                                    <?php
                                    $hidden = '';
                                    $checked = '';
                                    if ($next_approver->count() > 1) {
                                        if ($pengajuan->next_urutan == 12) {
                                            $approversGrk = collect($pengajuan->grk_approval)
                                                ->pluck('user_id')
                                                ->toArray();
                                            $nextApprover = collect($next_approver)->filter(function ($item) use ($approversGrk) {
                                                return in_array($item->id_user, $approversGrk);
                                            });
                                            foreach ($nextApprover as $key => $n) {
                                                $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                                echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                            }
                                        } elseif ($pengajuan->next_urutan == 15) {
                                            $approverPeninjau = collect($pengajuan->grk_peninjau)
                                                ->pluck('user_id')
                                                ->toArray();
                                            $nextApprover = collect($next_approver)->filter(function ($item) use ($approverPeninjau) {
                                                return in_array($item->id_user, $approverPeninjau);
                                            });
                                            foreach ($nextApprover as $key => $n) {
                                                $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                                echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                            }
                                        } elseif ($pengajuan->next_urutan == 17) {
                                            $lastApproval = collect($history)->where('urutan', 15)->first();
                                            foreach ($next_approver as $key => $n) {
                                                $name = $lastApproval->name == $n->name ? '<b>' . $n->name . '</b>' : $n->name;
                                                if ($lastApproval->name == $n->name) {
                                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ' . $hidden . '><label for="appr' . $n->id_approval . '">' . $name . '</label><br>';
                                                }
                                            }
                                        } elseif ($pengajuan->next_urutan == 18) {
                                            $approversGrk = collect($pengajuan->grk_approval)
                                                ->where('role', 'ketua')
                                                ->pluck('user_id')
                                                ->toArray();
                                            $nextApprover = collect($next_approver)->filter(function ($item) use ($approversGrk) {
                                                return in_array($item->id_user, $approversGrk);
                                            });
                                            foreach ($nextApprover as $key => $n) {
                                                $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                                echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                            }
                                        } else {
                                            foreach ($next_approver as $key => $n) {
                                                $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                                echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                            }
                                        }
                                    } elseif ($next_approver->count() == 1) {
                                        foreach ($next_approver as $key => $n) {
                                            $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                            echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                        }
                                    }
                                    
                                    ?>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!-- </form>		 -->

                </div>
                <div id="output"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_app" id="yes_app">Approve</button>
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
    
    //echo $oto->analis;
    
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
                    <div class="table-responsive">
                        <table class="table table-bordered table-reponsive table-putih-parent">
                            <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
                                enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
                                <tr class="header_kolom">
                                    <th style="vertical-align: middle; text-align:center">
                                        <div class="d-flex justify-content-between">
                                            <p>RINGKASAN ORDER</p>
                                            <a class="btn btn-success"
                                                href="<?= URL::to('grk/verifikasi/'. $pengajuan->grk->id .'/export') ?>"
                                                target="blank">
                                                <i class="fa fa-download"></i>
                                                Export Form
                                            </a>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <td>
                                        <table class="table table-responsive table-putih">
                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Nomor
                                                        Order</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Tipe
                                                        Order</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Nama
                                                        Kontak (*)</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Alamat
                                                        Kontak (*)</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>No
                                                        Telepon / HP (*)</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle; display: none;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Email
                                                        (*)</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
                                                </td>
                                            </tr>



                                            @if ($type == '01')
                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Nama
                                                            Perusahaan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td class="form-control-label">
                                                        <label
                                                            style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Alamat Perusahaan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td class="form-control-label">
                                                        <label
                                                            style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>No
                                                            Telepon</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td class="form-control-label">
                                                        <label
                                                            style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
                                                    </td>
                                                </tr>
                                            @endif


                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Tanggal
                                                        Order</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Jenis
                                                        Pengajuan</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label"><label>Jenis Layanan VV GRK</label></td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo Str::title($pengajuan->grk->submission_type); ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Jenis
                                                        Pelanggan</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp; ?></label>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Dokumen
                                                        Lampiran</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    @if (count($files) > 0)
                                                        <?php foreach ($files as $index => $item) : ?>
                                                        <div>
                                                            <label style="color:#3A3838; font-weight:500;">
                                                                <a href="<?= URL::to('/files/' . $item->file) ?>"
                                                                    target="blank">
                                                                    <i class="fa fa-download"></i> <?= $item->file ?>
                                                                </a>
                                                            </label>
                                                        </div>
                                                        <?php endforeach ?>
                                                    @else
                                                        <label style="color:#3A3838; font-weight:500;">-</label>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="form-control-label">
                                                    <div class="accordion" id="informasi-organisasi">
                                                        <div class="card">
                                                            <div class="card-header" id="headingOne">
                                                                <h2 class="mb-0">
                                                                    <button class="btn btn-link btn-block text-left"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#collapseOne" aria-expanded="true"
                                                                        aria-controls="collapseOne">
                                                                        Informasi Organisasi
                                                                    </button>
                                                                </h2>
                                                            </div>

                                                            <div id="collapseOne" class="collapse show"
                                                                aria-labelledby="headingOne"
                                                                data-parent="#informasi-organisasi">
                                                                <table class="table table-reponsive table-putih-parent">
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Nama
                                                                                Pemilik</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->nama_pemilik ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Nama
                                                                                Pimpinan</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->nama_pimpinan ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Nama
                                                                                Penanggung
                                                                                Jawab</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>:</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->nama_pj ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Jumlah
                                                                                Fasilitas</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->jumlah_fasilitas ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Kriteria
                                                                                Verifikasi</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->kriteria ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Periode
                                                                                Pelaporan</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->periode ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Jumlah
                                                                                Karyawan</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->jumlah_karyawan ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Deskripsi
                                                                                Aktivitas</label></td>
                                                                        <td width="2%" class="form-control-label">
                                                                            <label>
                                                                                :</label>
                                                                        </td>
                                                                        <td class="form-control-label">
                                                                            <label
                                                                                style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->deskripsi_aktivitas ?? '-' }}</label>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="accordion" id="informasi-lingkup">
                                                        <div class="card">
                                                            <div class="card-header" id="headingTwo">
                                                                <h2 class="mb-0">
                                                                    <button
                                                                        class="btn btn-link btn-block text-left collapsed"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#collapseTwo" aria-expanded="false"
                                                                        aria-controls="collapseTwo">
                                                                        Informasi Lingkup
                                                                    </button>
                                                                </h2>
                                                            </div>
                                                            <div id="collapseTwo" class="collapse show"
                                                                aria-labelledby="headingTwo"
                                                                data-parent="#informasi-lingkup">
                                                                <div class="card-body">
                                                                    <table
                                                                        class="table table-reponsive table-putih-parent">
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Batasan
                                                                                    Organisasi (organizational
                                                                                    boundary)</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->bt_organisasi ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Batasan
                                                                                    Pelaporan (reporting boundary)</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <?php
                                                                                $bt_pelaporan = !empty($pengajuan->grk->bt_pelaporan) ? explode(',', $pengajuan->grk->bt_pelaporan) : [];
                                                                                ?>
                                                                                <ul>
                                                                                    @foreach ($bt_pelaporan as $bt)
                                                                                        <li>
                                                                                            {{ $bt }}
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Jenis
                                                                                    Inventarisasi GRK</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->bt_jns_invetarisasi ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Jenis
                                                                                    Emisi/Serapan GRK</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->bt_jns_emisi ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label">
                                                                                <label>Metodologi
                                                                                    Pengumpulan Data</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->metodologi_pengumpulan_data ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Tingkat
                                                                                    Transfer Data</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->tingkat_transfer_data ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label">
                                                                                <label>Materialitas
                                                                                    (materiality)</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->materialitas ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="25%" align="right"
                                                                                class="form-control-label"><label>Tingkat
                                                                                    Jaminan (level of assurance)</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->tingkat_jaminan ?? '-' }}</label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td colspan="3">
                                                                                <label
                                                                                    style="color:#3A3838; font-weight:500;">Sumber
                                                                                    Emisi GRK</label>
                                                                                <table id="example88"
                                                                                    class="table table-striped">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th style="text-align:center;">
                                                                                                Kategori dan Sub kategori
                                                                                            </th>
                                                                                            <th style="text-align:center;">
                                                                                                Sumber Emisi/Serapan</th>
                                                                                            <th style="text-align:center;">
                                                                                                Jumlah Emisi/Serapan* (ton
                                                                                                CO<small>2</small>e)</th>
                                                                                            <th style="text-align:center;">
                                                                                                Justifikasi</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($pengajuan->grk_emisi as $emisi)
                                                                                            <tr>
                                                                                                <td>{{ $emisi->label }}
                                                                                                </td>
                                                                                                <td>{{ $emisi->emisi }}
                                                                                                </td>
                                                                                                <td>{{ $emisi->jumlah }}
                                                                                                </td>
                                                                                                <td>{{ $emisi->justifikasi }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="accordion" id="informasi-tambahan">
                                                        <div class="card">
                                                            <div class="card-header" id="headingThree">
                                                                <h2 class="mb-0">
                                                                    <button
                                                                        class="btn btn-link btn-block text-left collapsed"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#collapseThree" aria-expanded="false"
                                                                        aria-controls="collapseThree">
                                                                        Informasi Tambahan
                                                                    </button>
                                                                </h2>
                                                            </div>
                                                            <div id="collapseThree" class="collapse show"
                                                                aria-labelledby="headingThree"
                                                                data-parent="#informasi-tambahan">
                                                                <div class="card-body">
                                                                    <table
                                                                        class="table table-bordered table-reponsive table-putih-parent">
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="50%" class="form-control-label">
                                                                                <label>Apakah
                                                                                    perusahaan telah mempekerjakan konsultan
                                                                                    dalam membantu mempersiapkan
                                                                                    inventarisasi dan pelaporan emisi GRK
                                                                                    perusahaan?</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                @if (!empty($pengajuan->grk->konsultan_nama) || !empty($pengajuan->grk->konsultan_institusi))
                                                                                    <div class="row">
                                                                                        <div class="col-3">Konsultan</div>
                                                                                        <div class="col-1">:</div>
                                                                                        <div class="col">
                                                                                            {{ $pengajuan->grk->konsultan_nama }}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-3">Institusi</div>
                                                                                        <div class="col-1">:</div>
                                                                                        <div class="col">
                                                                                            {{ $pengajuan->grk->konsultan_institusi }}
                                                                                        </div>
                                                                                    </div>
                                                                                @else
                                                                                    <label
                                                                                        style="color:#3A3838; font-weight:500;">Tidak
                                                                                        Ada</label>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align:middle;">
                                                                            <td width="50%" class="form-control-label">
                                                                                <label>Apakah
                                                                                    perusahaan menyampaikan informasi
                                                                                    terkait
                                                                                    GRK kepada pihak eksternal?</label>
                                                                            </td>
                                                                            <td width="2%" class="form-control-label">
                                                                                <label>
                                                                                    :</label>
                                                                            </td>
                                                                            <td class="form-control-label">
                                                                                @if (!empty($pengajuan->grk->pihak_eksternal))
                                                                                    <label
                                                                                        style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->pihak_eksternal }}</label>
                                                                                @else
                                                                                    <label
                                                                                        style="color:#3A3838; font-weight:500;">Tidak
                                                                                        Ada</label>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="accordion" id="informasi-dokumen">
                                                        <div class="card">
                                                            <div class="card-header" id="headingFour">
                                                                <h2 class="mb-0">
                                                                    <button
                                                                        class="btn btn-link btn-block text-left collapsed"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#collapseFour" aria-expanded="false"
                                                                        aria-controls="collapseFour">
                                                                        Informasi Ketersediaan Dokumen
                                                                    </button>
                                                                </h2>
                                                            </div>
                                                            <div id="collapseFour" class="collapse show"
                                                                aria-labelledby="headingFour"
                                                                data-parent="#informasi-dokumen">
                                                                <div class="card-body">
                                                                    <table id="example88" class="table table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center;">
                                                                                    Dokumen</th>
                                                                                <th style="text-align:center;">
                                                                                    Keterangan</th>
                                                                                <th style="text-align:center;">
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if (!empty($pengajuan->grk_document['ketersediaan']))
                                                                                @foreach ($pengajuan->grk_document['ketersediaan'] as $document)
                                                                                    <tr>
                                                                                        <td>{{ $document->label }}</td>
                                                                                        <td>{{ $document->keterangan }}
                                                                                        </td>
                                                                                        <td>
                                                                                            @if (!empty($document->filename))
                                                                                                <a href="<?= URL::to('/files/' . $document->filename) ?>"
                                                                                                    target="blank">
                                                                                                    <i
                                                                                                        class="fa fa-download"></i>
                                                                                                    <?= $document->filename ?>
                                                                                                </a>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="100%" align="right" colspan="3"
                                                    class="form-control-label">
                                                </td>
                                            </tr>

                                            <!-- Tim Jasa Lainnya -->
                                            @if ($pengajuan->next_urutan >= 11)
                                                <tr style="background-color:#ddd!important">
                                                    <td colspan="{{ $pengajuan->next_urutan >= 11 ? 2 : 3 }}"
                                                        align="left" class="form-control-label">
                                                        Team Verifikasi/Validasi
                                                    </td>
                                                    @if ($pengajuan->next_urutan == 12 && !isset($pengajuan->grk_document['surat_tugas']))
                                                        <td align="right">
                                                            <button type="button"
                                                                class="btn btn-danger btn-generate-surat-tugas">
                                                                Generate Surat Tugas
                                                            </button>
                                                        </td>
                                                    @elseif($pengajuan->next_urutan >= 12 && isset($pengajuan->grk_document['surat_tugas']))
                                                        <td align="right">
                                                            <a href="{{ URL::to('/files/' . $pengajuan->grk_document['surat_tugas'][0]->filename) }}"
                                                                target="blank">
                                                                <i class="fa fa-download"></i>
                                                                Download Surat Tugas
                                                            </a>
                                                        </td>
                                                    @endif
                                                </tr>
                                                <tr style="vertical-align:middle;">
                                                    <td colspan="3" align="right" class="form-control-label">
                                                        <!-- Tabel 1 -->
                                                        <div class="card-text mt-2">
                                                            <div class="table-responsive">
                                                                <table id="example88"
                                                                    class="table table-bordered table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="text-align:center; width:4%">No.
                                                                            </th>
                                                                            <th style="text-align:center; width:10%">
                                                                                Nama</th>
                                                                            <th style="text-align:center; width:15%">
                                                                                Jabatan Dalam Tim
                                                                            </th>
                                                                            <th style="text-align:center; width:15%">
                                                                                Status
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i = 1;
                                                                        if (!empty($pengajuan->grk_approval)) {
                                                                            foreach ($pengajuan->grk_approval as $h) {
                                                                                echo '<tr>';
                                                                                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                                echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . Str::title($h->role) . '</td>';
                                                                                echo '<td style="vertical-align: middle;">' . (empty($h->is_approve) ? 'Menunggu Konfirmasi' : Str::title($h->is_approve)) . '</td>';
                                                                        
                                                                                echo '</tr>';
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                            <!-- END ## Tim Jasa Lainnya -->

                                            <!-- Hasil Jasa Lainnya -->
                                            @if ($pengajuan->next_urutan >= 16)
                                                <tr style="background-color:#ddd!important">
                                                    <td colspan="{{ $pengajuan->next_urutan >= 10 ? 2 : 3 }}"
                                                        align="left" class="form-control-label">
                                                        Team Peninjau Mandiri
                                                    </td>
                                                    <td align="right">
                                                        @if ($pengajuan->next_urutan == 16 && Auth::user()->id == $inbox->approval_by)
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger btn-generate-surat-tugas-peninjau">
                                                                Generate
                                                                {{ isset($pengajuan->grk_document['surat_tugas_peninjau']) ? 'Ulang' : '' }}
                                                                Surat Tugas
                                                            </button>
                                                        @endif
                                                        @if ($pengajuan->next_urutan >= 16 && isset($pengajuan->grk_document['surat_tugas_peninjau']))
                                                            <a href="{{ URL::to('/files/' . $pengajuan->grk_document['surat_tugas_peninjau'][0]->filename) }}"
                                                                target="blank">
                                                                <i class="fa fa-download"></i>
                                                                Download Surat Tugas Peninjau Mandiri
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr style="vertical-align:middle;">
                                                    <td width="100%" colspan="3">
                                                        @if ($pengajuan->next_urutan == 16 && Auth::user()->id == $inbox->approval_by)
                                                            <div class="row">
                                                                <div class="col-10">
                                                                    <div class="form-label">Tim Peninjau Mandiri</div>
                                                                    <?php
                                                                    $selected_peninjau = collect($pengajuan->grk_peninjau)
                                                                        ->pluck(['user_id'])
                                                                        ->values()
                                                                        ->toArray();
                                                                    $avail_approvers = collect($next_approver)
                                                                        ->filter(function ($item) use ($selected_peninjau) {
                                                                            return !in_array($item->id_user, $selected_peninjau);
                                                                        })
                                                                        ->all();
                                                                    
                                                                    $leadPeninjau = collect($pengajuan->grk_peninjau)
                                                                        ->where('role', 'ketua peninjau')
                                                                        ->first();
                                                                    ?>
                                                                    <select name="peninjau" id="ketua_tim"
                                                                        class="form-control">
                                                                        <option value="">Pilih Tim</option>
                                                                        @foreach ($avail_approvers as $approver)
                                                                            <option value="{{ $approver->id }}">
                                                                                {{ $approver->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col align-self-center">
                                                                    <button class="btn btn-success mt-3 add-peninjau">
                                                                        <i class="fa fa-plus"></i>
                                                                    </button>
                                                                    <script>
                                                                        $(document).ready(function() {
                                                                            $('.add-peninjau').click(function(e) {
                                                                                e.preventDefault();
                                                                                var peninjau = $('#ketua_tim').val();
                                                                                if (peninjau === '') {
                                                                                    alert('Pilih Tim Peninjau terlebih dahulu');
                                                                                    return;
                                                                                }

                                                                                const grk_id = `{{ $pengajuan->grk->id }}`
                                                                                $.ajax({
                                                                                    url: `{{ URL('grk/verifikasi/${grk_id}/insert-peninjau') }}`,
                                                                                    type: 'POST',
                                                                                    data: {
                                                                                        id_pengajuan: '{{ $pengajuan->grk->id }}',
                                                                                        peninjau: peninjau,
                                                                                        _token: "{{ csrf_token() }}"
                                                                                    },
                                                                                    success: function(response) {
                                                                                        location.reload();
                                                                                    },
                                                                                    error: function(xhr) {
                                                                                        console.log(xhr.responseText);
                                                                                        alert('Terjadi kesalahan, silahkan coba lagi');
                                                                                    }
                                                                                });
                                                                            });
                                                                        });
                                                                    </script>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        <div class="row">
                                                            <div class="col-12 mt-3">
                                                                <table class="table table-bordered table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>
                                                                                Nama
                                                                            </th>
                                                                            <th>
                                                                                Posisi
                                                                            </th>
                                                                            @if ($pengajuan->next_urutan == 16)
                                                                                <th>
                                                                                    Action
                                                                                </th>
                                                                            @endif
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($pengajuan->grk_peninjau as $peninjau)
                                                                            <tr>
                                                                                <td>
                                                                                    {{ $peninjau->name }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ Str::title($peninjau->role) }}
                                                                                </td>
                                                                                @if ($pengajuan->next_urutan == 16 && Auth::user()->id == $inbox->approval_by)
                                                                                    <td>
                                                                                        <a href="{{ URL('grk/verifikasi/' . $peninjau->id . '/remove-peninjau') }}"
                                                                                            class="btn btn-sm btn-danger remove-peninjau">
                                                                                            <i class="fa fa-minus"></i>
                                                                                        </a>
                                                                                        @if ($leadPeninjau->id != $peninjau->id)
                                                                                            <a href="{{ URL('grk/verifikasi/' . $peninjau->id . '/set-ketua-peninjau') }}"
                                                                                                class="btn btn-sm btn-info remove-peninjau">
                                                                                                Set Ketua
                                                                                            </a>
                                                                                        @endif
                                                                                    </td>
                                                                                @endif
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                            <!-- END ## Hasil Jasa Lainnya -->

                                            <tr style="vertical-align:middle;">
                                                <td width="100%" align="right" colspan="3"
                                                    class="form-control-label">
                                                    @if ($oto->lhu == 1)
                                                        <table id="example88" class="table table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th style="text-align:center; width:4%">No.</th>
                                                                    <th style="text-align:center; width:33%">Kode LHU
                                                                    </th>
                                                                    <th style="text-align:center; width:27%">Jenis
                                                                        Inkubasi
                                                                    </th>
                                                                    <th style="text-align:center; width:27%">Keterangan
                                                                        Produk
                                                                    </th>

                                                                    <th style="text-align:center; width:20%">Action
                                                                    </th>


                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                
                                                                $i = 1;
                                                                if (!empty($sample)) {
                                                                    foreach ($sample as $h) {
                                                                        $tgl = date('d-M-y H:i', strtotime($h->created_at));
                                                                        $info = $h->id_sample . 'Þ' . $h->kode_lhu;
                                                                        $kode = $h->id_sample;
                                                                        echo '<tr>';
                                                                        echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                                        echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
                                                                
                                                                        if (is_null($h->kode_lhu) && $oto->lhu == 1) {
                                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					<button type="button" id=' .
                                                                                $info .
                                                                                ' class="btn btn-success pull-left x_lhu"><i class="fa fa-file-text"></i> Generate LHU</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																												
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																												
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					</td>';
                                                                        } else {
                                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					 <button type="button" id=' .
                                                                                $kode .
                                                                                ' class="btn btn-success pull-left printlhu2"><i class="fa fa-file-text"></i> Cetak LHU</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					   </td>';
                                                                        }
                                                                
                                                                        echo '</tr>';
                                                                    }
                                                                }
                                                                
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    @endif

                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </form>

                            @if($pengajuan->next_urutan >= 17)
                            <tr>
                                <td>
                                    <table class="table table-bordered mt-3">
                                        <?php
                                        $peninjauIds = collect($pengajuan->grk_peninjau)
                                            ->where('role', 'peninjau')
                                            ->pluck('user_id')
                                            ->toArray();
                                        
                                        $ketuaPeninjau = collect($pengajuan->grk_peninjau)
                                            ->where('role', 'ketua peninjau')
                                            ->first();
                                        
                                        $peninjauNoApprove = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $next_urutan)->whereIn('approval_by', $peninjauIds)->where('status', 1)->count();
                                        ?>
                                        <thead>
                                            <tr>
                                                <th colspan="{{ $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0 ? 3 : 5 }}"
                                                    scope="col">
                                                    Dokumen Tinjauan Mandiri
                                                    <br>
                                                    @if ($pengajuan->next_urutan >= 17 && isset($pengajuan->grk_document['ba_peninjauan_mandiri']))
                                                        <a href="{{ URL::to('/files/' . $pengajuan->grk_document['ba_peninjauan_mandiri'][0]->filename) }}"
                                                            target="blank">
                                                            <i class="fa fa-download"></i>
                                                            Download Berita Acara Peninjauan Mandiri
                                                        </a>
                                                    @endif
                                                </th>
                                                <th scope="col" colspan="2">
                                                    @if ($pengajuan->next_urutan == 17 && $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0)
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger generate-ba-tinjauan">
                                                            Gernerate Berita
                                                            Acara Tinjauan Mandiri</button>
                                                    @endif
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="{{ $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0 ? 2 : 1 }}"
                                                    scope="col"> File
                                                </th>
                                                <th scope="col"> Keterangan
                                                </th>
                                                <th scope="col"> Diupload Oleh
                                                </th>
                                                <th>
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @if ($pengajuan->grk_document['dokumen_tinjauan_mandiri'])
                                                @foreach ($pengajuan->grk_document['dokumen_tinjauan_mandiri'] as $document)
                                                    <tr>
                                                        <td
                                                            colspan="{{ $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0 ? 2 : 1 }}">
                                                            <a href="<?= URL::to('/files/' . $document->filename) ?>"
                                                                target="blank">
                                                                <i class="fa fa-download"></i>
                                                                <?= $document->filename ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            {{ $document->keterangan ?? '-' }}
                                                        </td>
                                                        <td>
                                                            {{ $document->uploaded_by ?? '-' }}
                                                        </td>
                                                        <td>
                                                            @if ($pengajuan->next_urutan == 17 && Auth::user()->id == $document->user_id)
                                                                <a href="{{ URL('grk/verifikasi/' . $document->id . '/remove-document') }}"
                                                                    class="btn btn-sm btn-danger remove-peninjau">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            @endif

                            <tr>
                                @if ($pengajuan->next_urutan == 17 && $inbox->status < 3)
                                    <td>
                                        <form method="post" id="form-upload-tinjauan-mandiri"
                                            action="{{ url('/grk/verifikasi/' . $pengajuan->grk->id . '/upload-tinjauan-mandiri') }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <table class="table table-bordered mt-3">
                                                <thead>
                                                    <tr>
                                                        <th colspan="3" scope="col">Upload Dokumen Tinjauan
                                                            Mandiri
                                                        </th>
                                                        <th scope="col">
                                                            <button type="button"
                                                                class="btn btn-success add-row float-right">
                                                                Add More
                                                            </button>
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody class="needs-validation uploads-tinjauan-mandiri">
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="upload[0][filename]"
                                                                class="form-control filename-input" placeholder="Filename"
                                                                required>
                                                        </td>
                                                        <td>
                                                            <input type="file" accept="application/pdf"
                                                                name="upload[0][file]" class="form-control file-input"
                                                                required>
                                                        </td>
                                                        <td>
                                                            <input name="upload[0][keterangan]"
                                                                class="form-control keterangan-input"
                                                                placeholder="Keterangan">
                                                        </td>
                                                        <td>
                                                            @if ($loop->index > 0)
                                                                <button type="button"
                                                                    class="btn btn-danger remove-row">Remove</button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="float-right">
                                                <button type="button"
                                                    class="btn btn-primary upload-tinjauan">Upload</button>
                                            </div>
                                        </form>
                                    </td>
                                @endif
                            </tr>

                            @if ($pengajuan->next_urutan >= 18)
                            <tr>
                                <td>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Dokumen</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        @if ($pengajuan->next_urutan == 18 && !isset($pengajuan->grk_document['dokumen_pernyataan_vv']))
                                            <tbody class="needs-validation">
                                                <form method="post" id="form-upload-pernyatan-vv"
                                                    action="{{ url('/grk/verifikasi/' . $pengajuan->grk->id . '/upload-pernyataan-vv') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <tr>
                                                        <td width="40%">Dokumen pernyataan verifikasi/validasi</td>
                                                        <td width="20%">
                                                            <input type="file" accept="application/pdf,image/*"
                                                                name="upload[0][file]"
                                                                class="form-control-file file-input dokumen-pernyataan"
                                                                id="dokumen-pernyataan" required>
                                                            <div class="invalid-feedback" style="color: red;">
                                                                Harap isi file upload pernyataan verifikasi/validasi
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-primary upload-pernyataan-vv">Upload</button>
                                                        </td>
                                                    </tr>
                                                </form>
                                            </tbody>
                                        @endif
                                        @if ($pengajuan->next_urutan >= 18 && isset($pengajuan->grk_document['dokumen_pernyataan_vv']))
                                            <tbody>
                                                <tr>
                                                    <td width="40%">Dokumen pernyataan verifikasi/validasi</td>
                                                    <td width="20%">
                                                        <a href="<?= URL::to('/files/' . $pengajuan->grk_document['dokumen_pernyataan_vv'][0]->filename) ?>"
                                                            target="blank">
                                                            <i class="fa fa-download"></i>
                                                            <?= $pengajuan->grk_document['dokumen_pernyataan_vv'][0]->filename ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        @endif
                                        @if ($pengajuan->next_urutan >= 19 && isset($pengajuan->grk_document['dokumen_pernyataan_vv_signed']))
                                            <tbody>
                                                <tr>
                                                    <td width="40%">Dokumen Laporan verifikasi/validasi</td>
                                                    <td width="20%">
                                                        <a href="<?= URL::to('/files/' . $pengajuan->grk_document['dokumen_pernyataan_vv_signed'][0]->filename) ?>"
                                                            target="blank">
                                                            <i class="fa fa-download"></i>
                                                            <?= $pengajuan->grk_document['dokumen_pernyataan_vv_signed'][0]->filename ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        @endif
                                    </table>
                                </td>
                            </tr>
                            @endif

                            <tr>
                                <td>
                                    @if (!empty($role_urutan))
                                        @if ($pengajuan->next_urutan == 17)
                                            <?php
                                            $peninjauIds = collect($pengajuan->grk_peninjau)
                                                ->where('role', 'peninjau')
                                                ->pluck('user_id')
                                                ->toArray();
                                            
                                            $ketuaPeninjau = collect($pengajuan->grk_peninjau)
                                                ->where('role', 'ketua peninjau')
                                                ->first();
                                            
                                            $peninjauNoApprove = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $next_urutan)->whereIn('approval_by', $peninjauIds)->where('status', 1)->count();
                                            ?>
                                            @if ($ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0)
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    {{-- <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove fa fa-times"></i>
                                                            Reject</button> --}}
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @elseif($ketuaPeninjau->user_id != Auth::user()->id && in_array(Auth::user()->id, $peninjauIds))
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    {{-- <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove fa fa-times"></i>
                                                            Reject</button> --}}
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @endif
                                        @else
                                            @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @else
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove"></i>
                                                        Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @endif
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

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
                                                    $status_name = 'Rejected by ' . $ph->name;
                                                    $notes = !empty($ph->notes) ? $ph->notes : '-';
                                                    $notes = '<br/>Note : ' . $notes;
                                                }
                                                if ($ph->status == 3) {
                                                    echo '<li style="background:#d2d6de; font-size:12px;">';
                                                    $status_name = 'Approved by ' . $ph->name;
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
                                                        $statuse = $ph1->name;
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
                                @if (Session::get('_WLHU') > 0)
                                    @if ($next_urutan > 9)
                                        <tr class="header_kolom">
                                            <th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
                                        </tr>
                                        <tr>
                                            <td style='text-align:left;vertical-align:middle'>

                                                <button type="button" class="btn btn-success" id="printlhu"
                                                    style="margin-left:10px;">PRINT HASIL</button>

                                            </td>
                                        </tr>
                                    @endif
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
        </div>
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

    {{-- modal generate surat tugas --}}
    <div class="modal fade" role="dialog" id="modal_surat_tugas">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Surat Tugas</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="tanggal_surat_tugas">Tanggal Surat Tugas</label>
                            <input type="text" id="tanggal_surat_tugas" name="tanggal_surat_tugas"
                                class="form-control" placeholder="dd/mm/yyyy">
                            <script>
                                $(document).ready(function() {
                                    $('#tanggal_surat_tugas').datetimepicker({
                                        format: 'd/m/Y',
                                        timepicker: false,
                                        scrollInput: false,
                                        lang: 'en'
                                    });
                                });
                            </script>

                            <table>
                                <tr>
                                    <td>
                                        <label>Tanggal Mulai</label>
                                        <input type="text" id="tgl_mulai_mandays" name="tgl_mulai_mandays"
                                            class="form-control">

                                    </td>
                                    <td>
                                        <label>Tanggal Selesai</label>
                                        <input type="text" id="tgl_selesai_mandays" name="tgl_selesai_mandays"
                                            class="form-control">
                                    </td>
                                </tr>
                            </table>

                            <script>
                                $(document).ready(function() {
                                    $('#tgl_mulai_mandays').datetimepicker({
                                        format: 'd/m/Y',
                                        timepicker: false,
                                        scrollInput: false,
                                        lang: 'en'
                                    });

                                    $('#tgl_selesai_mandays').datetimepicker({
                                        format: 'd/m/Y',
                                        timepicker: false,
                                        scrollInput: false,
                                        lang: 'en',
                                        onShow: function(ct) {
                                            this.setOptions({
                                                minDate: $('#tgl_mulai_mandays').val() ? $('#tgl_mulai_mandays').val() :
                                                    false
                                            })
                                        }
                                    });
                                });
                            </script>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success generate-surat-tugas">Generate</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    {{-- modal generate surat tugas peninjau mandiri --}}
    <div class="modal fade" role="dialog" id="modal_surat_tugas_peninjau">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Surat Tugas</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="tanggal_surat_tugas_peninjau">Tanggal Surat Tugas</label>
                            <input type="text" id="tanggal_surat_tugas_peninjau" name="tanggal_surat_tugas_peninjau"
                                class="form-control" placeholder="dd/mm/yyyy">
                            <script>
                                $(document).ready(function() {
                                    $('#tanggal_surat_tugas_peninjau').datetimepicker({
                                        format: 'd/m/Y',
                                        timepicker: false,
                                        scrollInput: false,
                                        lang: 'en'
                                    });
                                });
                            </script>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success generate-surat-tugas-peninjau">Generate</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="modal_generate_ba_tinjauan">
        <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate BA Tinjauan Mandiri</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="tanggal_ba_peninjau">Tanggal BA</label>
                            <input type="text" id="tanggal_ba_peninjau" name="tanggal_ba_peninjau"
                                class="form-control" placeholder="dd/mm/yyyy">
                            <script>
                                $(document).ready(function() {
                                    $('#tanggal_ba_peninjau').datetimepicker({
                                        format: 'd/m/Y',
                                        timepicker: false,
                                        scrollInput: false,
                                        lang: 'en'
                                    });
                                });
                            </script>
                        </div>
                        <form>
                            <div class="form-group">
                                <input type="checkbox" id="menerbitkan_ba" name="menerbitkan_ba" value="true">
                                <label for="menerbitkan">Menerbitkan Ba</label>
                            </div>
                            <div class="form-group" id="ba_deskripsi_group" style="display: none;">
                                <label for="ba_deskripsi_select">Pilih Opsi BA</label>
                                <select id="ba_deskripsi" name="ba_deskripsi" class="form-control">
                                    <option value="">Pilih Opsi</option>
                                    <option value="Wajar Tanpa Pengecualian (Unmodified)">Wajar Tanpa Pengecualian
                                        (Unmodified)</option>
                                    <option value="Wajar Dengan Pengecualian (Modified)">Wajar Dengan Pengecualian
                                        (Modified)</option>
                                    <option value="Tidak Wajar (Adverse)">Tidak Wajar (Adverse)</option>
                                </select>
                            </div>

                            <script>
                                $(document).ready(function() {
                                    $('#menerbitkan_ba').change(function() {
                                        if ($(this).is(':checked')) {
                                            $('#ba_deskripsi_group').show();
                                        } else {
                                            $('#ba_deskripsi_group').hide();
                                        }
                                    });
                                });
                            </script>
                        </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success generate-ba-peninjau">Generate</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        $(document).ready(function() {
            var date_now = '<?php echo date('d/m/Y'); ?>';

            $('.upload-pernyataan-vv').on('click', function() {
                let isValid = true;
                $('.needs-validation input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    }
                });
                if (!isValid) return false;

                $('#form-upload-pernyatan-vv').submit();

            });

            $('.add-row').click(function() {
                var nextIndex = $('.uploads-tinjauan-mandiri tr').length;
                var newRow = `
                <tr>
                    <td>
                        <input type="text" name="upload[${nextIndex}][filename]" class="form-control filename-input" placeholder="Filename" required>
                    </td>
                    <td>
                        <input type="file" accept="application/pdf" name="upload[${nextIndex}][file]" class="form-control file-input" required>
                    </td>
                    <td>
                        <input name="upload[${nextIndex}][keterangan]" class="form-control keterangan-input" placeholder="Keterangan">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger remove-row">Remove</button>
                    </td>
                </tr>`;
                $('.uploads-tinjauan-mandiri').append(newRow);
            });

            $(document).on('click', '.remove-row', function() {
                if ($('.uploads-tinjauan-mandiri tr').length > 1) {
                    $(this).closest('tr').remove();
                    $('.uploads-tinjauan-mandiri tr').each(function(index) {
                        $(this).find('.filename-input').attr('name', `upload[${index}][filename]`);
                        $(this).find('.file-input').attr('name', `upload[${index}][file]`);
                        $(this).find('.keterangan-input').attr('name',
                            `upload[${index}][keterangan]`);
                    });
                }
            });

            $('.upload-tinjauan').click(function() {
                var isValid = true;
                $('.filename-input').each(function() {
                    if ($(this).val() === '') {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                $('.file-input').each(function() {
                    if ($(this).val() === '') {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                if (isValid) {
                    $('#form-upload-tinjauan-mandiri').submit();
                }
            });

            // $('#tgl_mulai').datetimepicker({
            //     dayOfWeekStart: 1,
            //     changeYear: false,
            //     timepicker: false,
            //     scrollInput: false,
            //     //format:'y-m-d',
            //     lang: 'en',
            //     minDate: date_now
            // });

            // $('#tgl_berakhir').datetimepicker({
            //     dayOfWeekStart: 1,
            //     changeYear: false,
            //     timepicker: false,
            //     scrollInput: false,
            //     //format:'d-m-Y',
            //     lang: 'en',
            //     minDate: date_now
            // });

            $('.btn-generate-surat-tugas').click(function() {
                $('#modal_surat_tugas').modal('show');
            });

            $('.btn-generate-surat-tugas-peninjau').click(function() {
                $('#modal_surat_tugas_peninjau').modal('show');
            });

            $('.generate-ba-tinjauan').click(function() {
                $('#modal_generate_ba_tinjauan').modal('show');
            });

            $('.generate-surat-tugas').click(function() {
                var id = "{{ $pengajuan->grk->id }}";
                var tanggal_surat_tugas = $('#tanggal_surat_tugas').val();
                var tanggal_mulai_mandays = $('#tgl_mulai_mandays').val();
                var tanggal_selesai_mandays = $('#tgl_selesai_mandays').val();
                var url = `{{ URL('grk/verifikasi/${id}/generate-surat-tugas') }}`;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        tanggal: tanggal_surat_tugas,
                        tanggal_mulai_mandays: tanggal_mulai_mandays,
                        tanggal_selesai_mandays: tanggal_selesai_mandays,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#modal_surat_tugas').modal('hide');
                        $("#id_text").html('<b>Success,</b> Generate Surat Tugas berhasil');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500,
                            function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                    }
                });
            });

            $('.generate-surat-tugas-peninjau').click(function() {
                var id = "{{ $pengajuan->grk->id }}";
                var tanggal_surat_tugas_peninjau = $('#tanggal_surat_tugas_peninjau').val();
                var url = `{{ URL('grk/verifikasi/${id}/generate-surat-tugas-peninjauan') }}`;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        tanggal: tanggal_surat_tugas_peninjau,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#modal_surat_tugas').modal('hide');
                        $("#id_text").html('<b>Success,</b> Generate Surat Tugas berhasil');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500,
                            function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                    }
                });
            });

            $('.generate-ba-peninjau').click(function() {
                var tanggal_ba_peninjau = $('#tanggal_ba_peninjau').val();
                var menerbitkan_ba = $('#menerbitkan_ba').is(':checked') ? true : false;
                var ba_deskripsi = $('#ba_deskripsi').val();
                if (!tanggal_ba_peninjau) {
                    alert('Tanggal BA tidak boleh kosong');
                    return;
                }
                $('.generate-ba-peninjau').prop('disabled', true);
                var id = "{{ $pengajuan->grk->id }}";
                var url = `{{ URL('grk/verifikasi/${id}/generate-ba-peninjau') }}`;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        tanggal: tanggal_ba_peninjau,
                        menerbitkan_ba: menerbitkan_ba,
                        ba_deskripsi: ba_deskripsi,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#modal_surat_tugas').modal('hide');
                        $("#id_text").html('<b>Success,</b> Generate BA berhasil');
                        $("#success-alert").fadeTo(2000, 500).slideUp(500,
                            function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                    }
                });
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
                var id_prm = dt[0];
                var id_pengajuan = dt[1];
                //alert(dt);

                $('.tbh_analis').click(function() {

                    var url = "{{ URL('pengajuan4/updateanalis') }}";
                    var id_pengajuan = "{{ $id_pengajuan }}";
                    var id_analis2 = $("[name='id_analis'] option:selected").val();

                    $.ajax({
                        data: {
                            id: id_prm,
                            id_analis: id_analis2,
                            id_pengajuan: id_pengajuan,
                            _token: "{{ csrf_token() }}"
                        },
                        url: url,
                        type: "POST",
                        success: function(response) {
                            $('#modalana').modal('hide');
                            var status = 'diterima';

                            $("#id_text").html('<b>Success,</b>seting analis ' +
                                id_pengajuan + ' telah ' + status);
                            $("#success-alert").fadeTo(2000, 500).slideUp(500,
                                function() {
                                    $("#success-alert").alert('close');
                                    location.reload();
                                });
                        },
                        error: function(XMLHttpRequest) {
                            console.log(XMLHttpRequest);
                        }
                    });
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

            $('#print').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('#printlhu').click(function() {
                $('#confirm_printlhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#confirm_printlhu').modal('show');

                $('.printlhu').click(function() {
                    var opsi = $('input[name="opsiLayanan"]:checked').val();
                    var kodesample = $('#kodesample').val();


                    if (opsi == 2) {
                        var id_pengajuan = "{{ $id_pengajuan }}";
                        var url = "{{ URL('frm/hasil_uji2') }}/" + id_pengajuan + "/" + kodesample;
                        window.open(url, '_blank');
                    } else {
                        var id_pengajuan = "{{ $id_pengajuan }}";
                        var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                        window.open(url, '_blank');
                    }
                });


            });

            $('#printlhu2').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";

                var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $("#success-alert").hide();
            $('.btn_appr').click(function() {
                if ('{{ $pengajuan->next_urutan }}' == 10 && !
                    '{{ $pengajuan->grk_document['surat_tugas'] }}') {
                    alert('Silahkan generate surat tugas terlebih dahulu');
                    return false;
                }
                if ('{{ $pengajuan->next_urutan }}' == 15 &&
                    '{{ $ketuaPeninjau->user_id }}' == '{{ Auth::user()->id }}' &&
                    !'{{ $pengajuan->grk_document['ba_peninjauan_mandiri'] }}') {
                    alert('Silahkan generate surat tugas terlebih dahulu');
                    return false;
                }
                var urutan = <?php echo $next_urutan; ?>;
                var file_lhu = <?php echo $file_lhu; ?>;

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
                //alert(file_lhu);
                //	}
                //$("#yes_app").attr("disabled", true);

            });
            $('.btn_rej').click(function() {
                $('#confirm_rej').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                $("#confirm_rej").modal('show');
            });

            $('.yes_app').click(function() {
                var id = <?php echo $id_pengajuan; ?>;
                var nilai = 3;
                var urutan = <?php echo $next_urutan; ?>;
                var role = <?php echo $next_role; ?>;
                var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                var jml_approver = <?php echo $jml_approver; ?>;
                var note = $('#note').val();

                var jml_st = <?php echo $jml_st; ?>;
                var jml_rjt = <?php echo $jml_rjt; ?>;

                if (jml_st > 0) {
                    alert('Hasil verifikasi/validasi belum selesai, pilih approve atau reject');
                    $('#confirm_appr').modal('hide');
                    return false
                }

                if (jml_rjt > 0) {
                    alert(
                        "Ada hasil verifikasi/validasi yang di reject,klik reject agar kembali ke tahap sebelumnya"
                    );
                    $('#confirm_appr').modal('hide');
                    return false
                }

                var url = "{{ URL('grk/upd-status') }}";
                var approver = [];
                var id_satker = <?php echo $id_satker; ?>;
                var ada = "{{ $jml_next }}";
                if (urutan != 8) {
                    $.each($("input[name='approver[]']:checked"), function() {
                        approver.push($(this).val());
                    });
                } else {
                    $.each($("input[name='anggotaVV[]']:checked"), function() {
                        approver.push($(this).val());
                    });
                    $.each($("input[name='ketuaVV']:checked"), function() {
                        approver.push($(this).val());
                    });
                }
                $('.next_approver_error').text('');
                if (approver.length == 0 && ada > 0) {
                    $('.next_approver_error').text('Tidak ada approver yang dipilih');
                    return false;
                }
                $("#yes_app").attr("disabled", true);
                $("#output").html(
                    '<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>'
                );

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
                        const grk_id = '{{ $pengajuan->grk->id }}'
                        let ketuaVV = [];
                        let anggotaVV = [];
                        $.each($("input[name='anggotaVV[]']:checked"), function() {
                            anggotaVV.push($(this).val());
                        });
                        $.each($("input[name='ketuaVV']:checked"), function() {
                            ketuaVV.push($(this).val());
                        });

                        const current_urutan = '{{ $pengajuan->next_urutan }}';
                        if (current_urutan == 8) {
                            $.ajax({
                                data: {
                                    id_pengajuan: '{{ $pengajuan->grk->id }}',
                                    ketuaVV: ketuaVV[0],
                                    anggotaVV: anggotaVV,
                                    _token: "{{ csrf_token() }}"
                                },
                                url: `{{ URL('grk/verifikasi/${grk_id}/verificator') }}`,
                                type: "POST",
                                success: function(response) {},
                                error: function(XMLHttpRequest) {
                                    console.log(XMLHttpRequest);
                                }
                            });
                        }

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
                $("#yes_rej").attr("disabled", true);
                var url = "{{ URL('grk/upd-status') }}";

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

            $('.form-ketua').on('change', function() {
                const textarea = document.createElement('textarea');
                textarea.innerHTML = "{{ $next_approver }}";
                const decodedString = textarea.value;
                const nextApprover = JSON.parse(decodedString);

                const selectedLead = $(this).val();
                const selelctedLeadArr = selectedLead.split('Þ');

                const memberVV = nextApprover.filter((item) => item.id != selelctedLeadArr[0]);
                let htmlForm = '';
                $('.form-anggota').empty();
                memberVV.map((item) => {
                    const val = item.id +
                        'Þ' + item.id_jns_uji +
                        'Þ' + item.urutan +
                        'Þ' + item.role_id +
                        'Þ' + item.id_satker;
                    htmlForm +=
                        `<input type="checkbox" name="anggotaVV[]" value="${val}" id="anggota${item.id_approval}">`
                    htmlForm += `<label for="anggota${item.id_approval}"> ${item.name} </label><br>`
                })
                $('.form-anggota').append(htmlForm);
            });

        });
    </script>
@endsection
