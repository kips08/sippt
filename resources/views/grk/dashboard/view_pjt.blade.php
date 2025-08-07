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
    <?php
    $jml_sample = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>
    <div class="modal fade" role="dialog" id="modalppc">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tentukan Jumlah PPC</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <label>Jumlah PPC</label>
                    <input type="number" name="qty_ppc" id="qty_ppc" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_ppc" id="tbh_ppc">Update</button>
                </div>
            </div>
            <!-- /.modal-content -->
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
    <div class="modal fade" role="dialog" id="sample_lhu">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode LHU</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    {{-- <h3><label id="no_lhu">XXXXXX</label></h3> --}}
                    <h5><label id="no_lhu">Proses Generate Kode LHU</label></h5>
                    <input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;" value="">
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
                    <h4 class="modal-title"><strong>Generate Kode Produk</strong></h4>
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


                    <div class="row">
                        <label></label><span class="label label-danger pull-right next_approver_error"></span>
                    </div>
                    <div class="row">
                        <div class="form-control-label">
                            <?php
                            $hidden = '';
                            $checked = '';
                            if ($next_approver->count() > 1) {
                                if ($pengajuan->next_urutan == 9) {
                                    $approver = collect($pengajuan->grk_approval)
                                        ->filter(function ($item) {
                                            // return $item->role != 'witness';
                                            return in_array($item->role, ['ketua', 'anggota']);
                                        })
                                        ->filter(function ($item) {
                                            // return $item->role != 'witness';
                                            return empty($item->is_approve) || $item->is_approve == 'approve';
                                        })
                                        ->pluck('user_id')
                                        ->toArray();
                                    $nextApprover = collect($next_approver)->filter(function ($item) use ($approver) {
                                        return in_array($item->id_user, $approver);
                                    });
                                    foreach ($nextApprover as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                        // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                    }
                                } elseif ($pengajuan->next_urutan == 11) {
                                    $approversGrk = collect($pengajuan->grk_approval)
                                        ->filter(function ($item) {
                                            // return $item->role != 'witness';
                                            return in_array($item->role, ['ketua', 'anggota']);
                                        })
                                        ->filter(function ($item) {
                                            // return $item->role != 'witness';
                                            return empty($item->is_approve) || $item->is_approve == 'approve';
                                        })
                                        ->pluck('user_id')
                                        ->toArray();
                            
                                    $nextApprover = collect($next_approver)->filter(function ($item) use ($approversGrk) {
                                        return in_array($item->id_user, $approversGrk);
                                    });
                            
                                    foreach ($nextApprover as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                        // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                    }
                                } elseif ($pengajuan->next_urutan == 15) {
                                    $approverPeninjau = collect($pengajuan->grk_peninjau)->pluck('user_id')->toArray();
                                    $nextApprover = collect($next_approver)->filter(function ($item) use ($approverPeninjau) {
                                        return in_array($item->id_user, $approverPeninjau);
                                    });
                                    foreach ($nextApprover as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                        echo '<input type="checkbox" checked disabled name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                    }
                                } elseif ($pengajuan->next_urutan == 16) {
                                    $lastApproval = collect($history)->where('urutan', 16)->first();
                                    foreach ($next_approver as $key => $n) {
                                        $name = $lastApproval->name == $n->name ? '<b>' . $n->name . '</b>' : $n->name;
                                        if ($lastApproval->name == $n->name) {
                                            $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                            echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ' . $hidden . '><label >' . $name . '</label><br>';
                                        }
                                    }
                                } elseif ($pengajuan->next_urutan == 17) {
                                    $approversGrk = collect($pengajuan->grk_approval)->where('role', 'ketua')->pluck('user_id')->toArray();
                                    $nextApprover = collect($next_approver)->filter(function ($item) use ($approversGrk) {
                                        return in_array($item->id_user, $approversGrk);
                                    });
                                    foreach ($nextApprover as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                    }
                                } else {
                                    foreach ($next_approver as $key => $n) {
                                        $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                        // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                    }
                                }
                            } elseif ($next_approver->count() == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                    // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                }
                            }
                            
                            ?>
                        </div>
                    </div>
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
    $rekomend = !empty($pengajuan->rekomendasi) ? $pengajuan->rekomendasi : '';
    $id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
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
    $pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) ($jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0);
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
    
    $kode_satker = $kode_satker->kode_satker;
    $kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;
    $kode_type = !empty($kode_type->kode_jp) ? $kode_type->kode_jp : 0;
    $kode_bayar = !empty($kode_bayar->kode_bayar) ? $kode_bayar->kode_bayar : 0;
    $kode_ba = !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;
    $kode_samp = !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
    $kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
    $isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
    
    //echo $kode_sample->kode_sample; $oto->sample
    //$oto->lhu = 1;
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
    
    ?>
    <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
        <div id="id_text"><b>Welcome</b></div>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <table class="table table-bordered table-reponsive table-putih-parent">
                        <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
                            enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">


                            <tr class="header_kolom">
                                <th style="vertical-align: middle; text-align:center">
                                    <div class="d-flex justify-content-between">
                                        <p>RINGKASAN ORDER</p>
                                        <a class="btn btn-success"
                                            href="<?= URL::to('grk/verifikasi/' . $pengajuan->grk->id . '/export') ?>"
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
                                            <td width="25%" align="right" class="form-control-label"><label>Nomor
                                                    Order</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
                                            </td>

                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Tipe
                                                    Order</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label
                                                    style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle; display: none;">
                                            <td width="25%" align="right" class="form-control-label"><label>Nama
                                                    Kontak (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
                                            </td>

                                        </tr>

                                        <tr style="vertical-align:middle; display: none;">
                                            <td width="25%" align="right" class="form-control-label"><label>Alamat
                                                    Kontak (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle; display: none;">
                                            <td width="25%" align="right" class="form-control-label"><label>No
                                                    Telepon / HP (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle; display: none;">
                                            <td width="25%" align="right" class="form-control-label"><label>Email
                                                    (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
                                            </td>
                                        </tr>



                                        @if ($type == '01')
                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label"><label>Nama
                                                        Perusahaan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label">
                                                    <label>Alamat Perusahaan</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="25%" align="right" class="form-control-label"><label>No
                                                        Telepon</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
                                                </td>
                                            </tr>
                                        @endif


                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Tanggal
                                                    Order</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
                                            </td>

                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Jenis
                                                    Pengajuan</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Jenis
                                                    Layanan VV GRK</label></td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo Str::title($pengajuan->grk->submission_type); ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Jenis
                                                    Pelanggan</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp; ?></label>
                                            </td>
                                        </tr>
                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Dokumen
                                                    Lampiran</label> </td>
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
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->nama_pemilik ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Nama
                                                                            Pimpinan</label></td>
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->nama_pimpinan ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Nama Penanggung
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
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->jumlah_fasilitas ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Kriteria
                                                                            Verifikasi</label></td>
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->kriteria ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Periode
                                                                            Pelaporan</label></td>
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->periode ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Jumlah
                                                                            Karyawan</label></td>
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
                                                                    <td class="form-control-label">
                                                                        <label
                                                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->grk->jumlah_karyawan ?? '-' }}</label>
                                                                    </td>
                                                                </tr>
                                                                <tr style="vertical-align:middle;">
                                                                    <td width="25%" align="right"
                                                                        class="form-control-label"><label>Deskripsi
                                                                            Aktivitas</label></td>
                                                                    <td width="2%" class="form-control-label"><label>
                                                                            :</label></td>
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
                                                                <button class="btn btn-link btn-block text-left collapsed"
                                                                    type="button" data-toggle="collapse"
                                                                    data-target="#collapseTwo" aria-expanded="false"
                                                                    aria-controls="collapseTwo">
                                                                    Informasi Lingkup
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div id="collapseTwo" class="collapse show"
                                                            aria-labelledby="headingTwo" data-parent="#informasi-lingkup">
                                                            <div class="card-body">
                                                                <table class="table table-reponsive table-putih-parent">
                                                                    <tr style="vertical-align:middle;">
                                                                        <td width="25%" align="right"
                                                                            class="form-control-label"><label>Batasan
                                                                                Organisasi (organizational boundary)</label>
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
                                                                            class="form-control-label"><label>Metodologi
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
                                                                            class="form-control-label"><label>Materialitas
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
                                                                    @if (count($pengajuan->grk_emisi) > 0)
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
                                                                                                Kategori dan Sub
                                                                                                kategori
                                                                                            </th>
                                                                                            <th style="text-align:center;">
                                                                                                Sumber Emisi/Serapan
                                                                                            </th>
                                                                                            <th style="text-align:center;">
                                                                                                Jumlah Emisi/Serapan*
                                                                                                (ton
                                                                                                CO<small>2</small>e)
                                                                                            </th>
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
                                                                                                <td>{{ empty($emisi->jumlah) ? '-' : $emisi->jumlah }}
                                                                                                </td>
                                                                                                <td>{{ $emisi->justifikasi }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion" id="informasi-tambahan">
                                                    <div class="card">
                                                        <div class="card-header" id="headingThree">
                                                            <h2 class="mb-0">
                                                                <button class="btn btn-link btn-block text-left collapsed"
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
                                                                                perusahaan menyampaikan informasi terkait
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
                                                                <button class="btn btn-link btn-block text-left collapsed"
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
                                                                                    <td>{{ $document->keterangan }}</td>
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
                                            <td width="100%" align="right" colspan="3" class="form-control-label">
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="100%" align="right" colspan="3" class="form-control-label">
                                                @if ($oto->lhu == 1)
                                                    <table id="example88" class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align:center; width:4%">No.</th>
                                                                <th style="text-align:center; width:33%">Kode LHU</th>
                                                                <th style="text-align:center; width:27%">Jenis Inkubasi
                                                                </th>
                                                                <th style="text-align:center; width:27%">Keterangan Produk
                                                                </th>

                                                                <th style="text-align:center; width:20%">Action</th>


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


                                                {{-- <button type="button" class="btn btn-success" id="print"
                                                    style="margin-left:10px; width: 175px;"><i class="fa fa-file-o"></i>
                                                    Lihat Penawaran</button>
                                                <button class="btn btn-success" id="unduh_order_excel"
                                                    style="margin-left: 10px;"><i class="fa fa-download"></i> Unduh
                                                    Order</button> --}}

                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </form>

                        @if (isset($pengajuan->grk_document['dokumen_sph_spk']))
                            <tr>
                                <td colspan="3">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th scope="col">Dokumen</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pengajuan->grk_document['dokumen_sph_spk'] as $dokumen_spk_sph)
                                                <tr>
                                                    <td width="40%" id="{{ $dokumen_spk_sph->document_name }}">
                                                        {{ $dokumen_spk_sph->document_name == 'dokumen_sph' ? 'SPH' : 'SPK' }}
                                                    </td>
                                                    <td width="20%">
                                                        <a href="{{ URL::to('/files/' . $dokumen_spk_sph->filename) }}"
                                                            target="_blank">
                                                            <i class="fa fa-download"></i>
                                                            {{ $dokumen_spk_sph->filename }}
                                                        </a>
                                                        @if ($pengajuan->next_urutan == 3 && $dokumen_spk_sph->document_name == 'dokumen_sph')
                                                            <input type="file" accept="application/pdf,image/*"
                                                                name="dokumenSPH"
                                                                class="form-control-file file-input dokumen-sph"
                                                                id="dokumen-sph" required>
                                                            <div class="invalid-feedback" style="color: red;">
                                                                Harap isi
                                                                file
                                                                SPH
                                                            </div>
                                                        @elseif ($pengajuan->next_urutan == 8 && $dokumen_spk_sph->document_name == 'dokumen_spk')
                                                            <input type="file" accept="application/pdf,image/*"
                                                                name="dokumenSPK"
                                                                class="form-control-file file-input dokumen-spk"
                                                                id="dokumen-spk" required>
                                                            <div class="invalid-feedback" style="color: red;">
                                                                Harap isi file SPK
                                                            </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif

                        @if ($pengajuan->next_urutan >= 10)
                            <tr style="background-color:#ddd!important">
                                <td colspan="{{ $pengajuan->next_urutan >= 10 ? 2 : 3 }}" align="left"
                                    class="form-control-label">
                                    Team Verifikasi/Validasi
                                </td>
                                <td align="right">
                                    @if ($pengajuan->next_urutan == 11)
                                        <button type="button" class="btn btn-danger btn-generate-surat-tugas">
                                            Generate Surat Tugas
                                        </button>
                                    @endif
                                    @if (
                                        $pengajuan->next_urutan >= 11 &&
                                            isset($pengajuan->grk_document['surat_tugas'][0]->filename) &&
                                            file_exists('files/' . $pengajuan->grk_document['surat_tugas'][0]->filename))
                                        <a href="{{ URL::to('files/' . $pengajuan->grk_document['surat_tugas'][0]->filename) }}"
                                            class="download-surat-tugas" target="blank">
                                            <i class="fa fa-download"></i>
                                            Download Surat Tugas
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <div class="row">
                                        <div class="col">
                                            <label class="form-label">Tanggal Mulai Perbaikan</label>
                                            <input type="text" value="{{ $pengajuan->grk->start_date_revision }}"
                                                class="form-control" readonly>
                                        </div>
                                        <div class="col">
                                            <label>Tanggal Selesai Perbaikan</label>
                                            <input type="text" value="{{ $pengajuan->grk->end_date_revision }}"
                                                class="form-control" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr style="vertical-align:middle;">
                                <td colspan="3" align="right" class="form-control-label">
                                    <!-- Tabel 1 -->
                                    <div class="card-text mt-2">
                                        <div class="table-responsive">
                                            <table id="example88" class="table table-bordered table-striped">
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
                                                        <th style="text-align:center; width:15%">
                                                            File
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (!empty($pengajuan->grk_approval))
                                                        @foreach ($pengajuan->grk_approval as $h)
                                                            <tr>
                                                                <td align="center" style="vertical-align: middle;">
                                                                    {{ $loop->index + 1 }}</td>
                                                                <td style="vertical-align: middle;">
                                                                    {{ $h->name ?? $h->witness_name }}
                                                                </td>
                                                                <td style="vertical-align: middle;">
                                                                    {{ Str::title($h->role) }}</td>
                                                                <td style="vertical-align: middle;">
                                                                    {{ empty($h->is_approve) ? 'Menunggu Konfirmasi' : Str::title($h->is_approve) }}
                                                                </td>
                                                                <td style="vertical-align: middle;">
                                                                    <a target="blank" class="btn btn-sm btn-info"
                                                                        href="{{ URL::to('grk/verifikasi/' . $h->grk_id . '/surat-penugasan-verificator?verificator_id=' . $h->id) }}">
                                                                        Download File Penugasan
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                        <!-- END ## Tim Jasa Lainnya -->

                        {{-- penunjukan tim verifikasi/validasi --}}
                        @if ($pengajuan->next_urutan == 9)
                            <tr style="vertical-align:middle;">
                                <td width="100%" colspan="3">
                                    {{-- insert tim verifikator/validator --}}
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="form-label">Tim Verifikasi/Validasi</div>
                                            <?php
                                            $selectedVerifikator = collect($pengajuan->grk_approval)
                                                ->pluck(['user_id'])
                                                ->values()
                                                ->toArray();
                                            
                                            $avail_approvers = collect($next_approver)
                                                ->filter(function ($item) use ($selectedVerifikator) {
                                                    return !in_array($item->id_user, $selectedVerifikator);
                                                })
                                                ->all();
                                            
                                            $leadPeninjau = collect($pengajuan->grk_approval)->where('role', 'ketua')->first();
                                            ?>

                                            <select name="verifikator" id="ketua_tim" class="form-control">
                                                <option value="">Pilih Tim</option>
                                                @foreach ($avail_approvers as $approver)
                                                    <option value="{{ $approver->id }}">
                                                        {{ $approver->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col align-self-center">
                                            <button class="btn btn-success mt-3 add-verifikator">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-success mt-3 add-witness"
                                                value="{{ $pengajuan->grk->id }}"> Tambah Witness
                                            </button>
                                            <script>
                                                $(document).ready(function() {
                                                    $('.add-verifikator').click(function(e) {
                                                        e.preventDefault();
                                                        $('.add-verifikator').attr('disabled', true);
                                                        $('.add-verifikator').html(
                                                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                                                        );
                                                        let verifikator = $('#ketua_tim').val();
                                                        if (verifikator === '') {
                                                            alert('Pilih Tim Verifikasi/Validasi terlebih dahulu');
                                                            $('.add-verifikator').html('<i class="fa fa-plus"></i>');
                                                            $('.add-verifikator').attr('disabled', false);
                                                            return;
                                                        }

                                                        const grk_id = `{{ $pengajuan->grk->id }}`
                                                        $.ajax({
                                                            url: `{{ URL('grk/verifikasi/${grk_id}/insert-verifikator') }}`,
                                                            type: 'POST',
                                                            data: {
                                                                id_pengajuan: '{{ $pengajuan->grk->id }}',
                                                                peninjau: verifikator,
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
                                                        <th>
                                                            Status
                                                        </th>
                                                        @if ($pengajuan->next_urutan == 9)
                                                            <th>
                                                                Action
                                                            </th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($pengajuan->grk_approval as $approval)
                                                        <tr>
                                                            <td>
                                                                {{ $approval->name ?? $approval->witness_name }}
                                                            </td>
                                                            <td>
                                                                {{ Str::title($approval->role) }}
                                                            </td>
                                                            <td>
                                                                {{ empty($approval->is_approve) ? 'Menunggu Konfirmasi' : ($approval->is_approve == 'approve' ? 'Sanggup' : 'Tidak Sanggup') }}
                                                            </td>
                                                            @if ($pengajuan->next_urutan == 9)
                                                                <td>
                                                                    <a href="{{ URL('grk/verifikasi/' . $approval->id . '/remove-peninjau') }}"
                                                                        class="btn btn-sm btn-danger remove-peninjau">
                                                                        <i class="fa fa-minus"></i>
                                                                    </a>
                                                                    @if ($approval->role != 'witness')
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-warning btn-set-as"
                                                                            value="{{ $approval->id }}">
                                                                            Set As
                                                                        </button>
                                                                    @endif

                                                                    @if ($leadPeninjau->id != $approval->id && $approval->role != 'witness')
                                                                        <a href="{{ URL('grk/verifikasi/' . $approval->id . '/set-ketua-verifikator') }}"
                                                                            class="btn btn-sm btn-info remove-peninjau">
                                                                            Set Ketua
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                                <script>
                                                                    $(document).ready(function() {
                                                                        $('.remove-peninjau').click(function(e) {
                                                                            $('.remove-peninjau').attr('disabled', true);
                                                                            $('.remove-peninjau').html(
                                                                                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                                                                            );
                                                                        });
                                                                    });
                                                                </script>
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

                        <!-- Hasil Jasa Lainnya -->
                        @if ($pengajuan->next_urutan >= 15)
                            <tr style="background-color:#ddd!important">
                                <td colspan="{{ $pengajuan->next_urutan >= 10 ? 2 : 3 }}" align="left"
                                    class="form-control-label">
                                    Team Peninjau Mandiri
                                </td>
                                <td align="right">
                                    @if ($pengajuan->next_urutan == 15)
                                        <button type="button"
                                            class="btn btn-sm btn-danger btn-generate-surat-tugas-peninjau">
                                            Generate
                                            {{ isset($pengajuan->grk_document['surat_tugas_peninjau']) ? 'Ulang' : '' }}
                                            Surat Tugas
                                        </button>
                                    @endif
                                    @if (
                                        $pengajuan->next_urutan >= 15 &&
                                            isset($pengajuan->grk_document['surat_tugas_peninjau']) &&
                                            file_exists('files/' . $pengajuan->grk_document['surat_tugas_peninjau'][0]->filename))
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
                                    @if ($pengajuan->next_urutan == 15)
                                        <div class="row">
                                            <div class="col-10">
                                                <div class="form-label">Tim Peninjau Mandiri</div>
                                                <?php
                                                $approval_lead = $pengajuan->grk_approval->where('role', 'ketua')->first();
                                                
                                                $selected_peninjau = collect($pengajuan->grk_peninjau)
                                                    ->pluck(['user_id'])
                                                    ->values()
                                                    ->toArray();
                                                
                                                $avail_approvers = collect($next_approver)
                                                    ->filter(function ($item) use ($selected_peninjau, $approval_lead) {
                                                        return !in_array($item->id_user, $selected_peninjau) && $approval_lead->user_id != $item->id_user;
                                                    })
                                                    ->all();
                                                
                                                $leadPeninjau = collect($pengajuan->grk_peninjau)->where('role', 'ketua peninjau')->first();
                                                ?>
                                                <select name="peninjau" id="ketua_tim" class="form-control">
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
                                                        @if ($pengajuan->next_urutan == 15)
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
                                                            @if ($pengajuan->next_urutan == 15)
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

                        @if ($pengajuan->next_urutan >= 17)
                            <tr style="vertical-align:middle;">
                                <td colspan="3">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Dokumen</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        @if (
                                            $pengajuan->next_urutan == 17 &&
                                                !isset($pengajuan->grk_document['dokumen_pernyataan_vv']) &&
                                                Auth::user()->id == $inbox->approval_by)
                                            <tbody class="needs-validation-upload-pernyataan-vv">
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
                                        @if ($pengajuan->next_urutan >= 17 && isset($pengajuan->grk_document['dokumen_pernyataan_vv']))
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
                                        @if ($pengajuan->next_urutan >= 18 && isset($pengajuan->grk_document['dokumen_pernyataan_vv_signed']))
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
                                    @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                        <div class="box-footer" style="height:30px; float:right;">
                                            <button type="button" class="btn btn-danger btn_rej"><i
                                                    class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
                                            <button type="button" class="btn btn-success btn_appr"><i
                                                    class="fa fa-check"></i> Approve</button>
                                        </div>
                                    @elseif ($pengajuan->next_urutan == 17)
                                        <?php
                                        $peninjauIds = collect($pengajuan->grk_peninjau)->where('role', 'peninjau')->pluck('user_id')->toArray();
                                        
                                        $ketuaPeninjau = collect($pengajuan->grk_peninjau)->where('role', 'ketua peninjau')->first();
                                        $peninjauNoApprove = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $next_urutan)->whereIn('approval_by', $peninjauIds)->where('status', 1)->count();
                                        
                                        $aldyApprove = DB::table('tbl_inbox')
                                            ->where('id_pengajuan', $id_pengajuan)
                                            ->where('urutan', $next_urutan)
                                            ->where('approval_by', Auth::user()->id)
                                            ->where('status', 3)
                                            ->first();
                                        ?>
                                        @if ($ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0)
                                            <div class="box-footer" style="height:30px; float:right;">
                                                <button type="button" class="btn btn-danger btn_rej"
                                                    style="margin-left:390px;"><i
                                                        class="glyphicon glyphicon-remove fa fa-times"></i>
                                                    Reject
                                                </button>
                                                <button type="button" class="btn btn-success btn_appr"><i
                                                        class="fa fa-check"></i> Approve</button>
                                            </div>
                                        @elseif($ketuaPeninjau->user_id != Auth::user()->id && in_array(Auth::user()->id, $peninjauIds) && empty($aldyApprove))
                                            <div class="box-footer" style="height:30px; float:right;">
                                                {{-- <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove fa fa-times"></i>
                                                        Reject
                                                    </button> --}}
                                                <button type="button" class="btn btn-success btn_appr"><i
                                                        class="fa fa-check"></i> Approve
                                                </button>
                                            </div>
                                        @endif
                                    @else
                                        <div class="box-footer" style="height:30px; float:right;">
                                            <button type="button" class="btn btn-danger btn_rej"><i
                                                    class="glyphicon glyphicon-remove"></i>
                                                Reject</button>
                                            <button type="button" class="btn btn-success btn_appr"><i
                                                    class="fa fa-check"></i> Approve</button>
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    </table>

                    <form action="<?= URL::to('/pengajuan/unduhOrderExcelKonsultasi') ?>" method="POST"
                        style="display : none;">
                        {{ csrf_field() }}
                        <input name="id_pengajuan" value="{{ $id_pengajuan }}" />
                        <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
                    </form>

                </div>


            </div>
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">HISTORY</h5>
                </div>
                <div class="card-body">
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
                                    
                                        echo '<span class="text">' .
                                            $status_name .
                                            '' .
                                            $notes .
                                            '<br/>' .
                                            $date_point .
                                            '</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            					</li>';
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
                                                $statuse = 'Admin Eksekutif ';
                                            } else {
                                                $statuse = $ph1->name . " - $ph1->nama_level";
                                            }
                                            echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
                                            echo '<span class="text">' .
                                                $status_name .
                                                ' : ' .
                                                $statuse .
                                                '</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </li>';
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

                        <tr class="header_kolom">

                            <th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
                        </tr>

                        <tr>
                            <td>
                                @php
                                    $nominal = !empty($pengajuan->grk->nominal)
                                        ? 'Rp ' . number_format($pengajuan->grk->nominal, 0, ',', '.')
                                        : '-';
                                @endphp
                                Nominal : <b>{{ $nominal }}</b>
                            </td>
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
                </div>
            </div>

        </div>

        <div class="modal fade" role="dialog" id="modal-add-witness">
            <div class="modal-dialog" style="width:500px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Witness<strong></strong></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span></button>

                    </div>

                    <div class="modal-body">
                        <form method="POST" id="form-add-witness">
                            @csrf
                            @method('post')
                            <input type="hidden" name="id-grk" class="id-grk">
                            <div class="form-group">
                                <label for="witness">Nama</label>
                                <input type="text" class="form-control" name="name" placeholder="Nama Witness">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success save-witness">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" role="dialog" id="modal-set-team">
            <div class="modal-dialog" style="width:500px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><strong>Set Role Team</strong></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span></button>

                    </div>

                    <form method="POST" id="form-set-as-verificator">
                        <div class="modal-body">
                            @csrf
                            @method('put')
                            <input type="hidden" name="id-vericator" class="id-vericator">
                            <div class="form-group">
                                <label for="role">Pilih Role</label>
                                <select class="form-control" id="role" name="role">
                                    <option value="anggota">Anggota</option>
                                    <option value="observer">Observer</option>
                                    <option value="tenaga ahli">Tenaga Ahli</option>
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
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
                        <form class="needs-validation-surat-tugas">
                            <div class="form-group">
                                <label for="tanggal_surat_tugas">Tanggal Surat Tugas</label>
                                <input type="text" id="tanggal_surat_tugas" name="tanggal_surat_tugas"
                                    class="form-control" placeholder="dd/mm/yyyy" required>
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

                                <div class="form-group mt-2">
                                    <label>Nomor Surat</label>
                                    <input type="text" id="nomor_surat_surat_tugas" placeholder="nomor surat"
                                        name="nomor_surat" class="form-control" required>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <label>Tanggal Mulai Deskreview</label>
                                        <input type="text" id="tgl_mulai_mandays" name="tgl_mulai_mandays"
                                            class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label>Tanggal Selesai Deskreview</label>
                                        <input type="text" id="tgl_selesai_mandays" name="tgl_selesai_mandays"
                                            class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label class="form-label">Tanggal Mulai Perbaikan</label>
                                        <input type="text" id="tgl_mulai_perbaikan" name="tgl_mulai_perbaikan"
                                            class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label>Tanggal Selesai Perbaikan</label>
                                        <input type="text" id="tgl_selesai_perbaikan" name="tgl_selesai_perbaikan"
                                            class="form-control" required>
                                    </div>
                                </div>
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

                                        $('#tgl_mulai_perbaikan').datetimepicker({
                                            format: 'd/m/Y',
                                            timepicker: false,
                                            scrollInput: false,
                                            lang: 'en',
                                            onShow: function(ct) {
                                                this.setOptions({
                                                    minDate: 'today'
                                                })
                                            }
                                        });

                                        $('#tgl_selesai_perbaikan').datetimepicker({
                                            format: 'd/m/Y',
                                            timepicker: false,
                                            scrollInput: false,
                                            lang: 'en',
                                            onShow: function(ct) {
                                                this.setOptions({
                                                    minDate: $('#tgl_mulai_perbaikan').val() ? $('#tgl_mulai_perbaikan')
                                                        .val() : false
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
                        <form class="needs-validation">
                            <div class="form-group">
                                <label for="">Nomor Surat</label>
                                <input type="text" class="form-control" name="nomor_surat_peninjau"
                                    id="nomor_surat_peninjau" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_mulai_surat_tugas_peninjau">Tanggal Mulai Surat Tugas</label>
                                <input type="text" id="tanggal_mulai_surat_tugas_peninjau"
                                    name="tanggal_mulai_surat_tugas_peninjau" class="form-control"
                                    placeholder="dd/mm/yyyy" required>

                                <label for="tanggal_selesai_surat_tugas_peninjau">Tanggal Selesai Surat Tugas</label>
                                <input type="text" id="tanggal_selesai_surat_tugas_peninjau"
                                    name="tanggal_selesai_surat_tugas_peninjau" class="form-control"
                                    placeholder="dd/mm/yyyy" required>
                                <script>
                                    $(document).ready(function() {
                                        $('#tanggal_mulai_surat_tugas_peninjau').datetimepicker({
                                            format: 'd/m/Y',
                                            timepicker: false,
                                            scrollInput: false,
                                            lang: 'en'
                                        });

                                        $('#tanggal_selesai_surat_tugas_peninjau').datetimepicker({
                                            format: 'd/m/Y',
                                            timepicker: false,
                                            scrollInput: false,
                                            lang: 'en',
                                            onShow: function(ct) {
                                                this.setOptions({
                                                    minDate: $('#tanggal_mulai_surat_tugas_peninjau').val() ? $(
                                                        '#tanggal_mulai_surat_tugas_peninjau').val() : false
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

                    <div class="modal-body needs-validation-ba">
                        <div class="form-group">
                            <label for="nomor_surat_ba">Nomor Surat</label>
                            <input type="text" id="nomor_surat_ba" class="form-control" name="nomor_surat_ba"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_ba_peninjau">Tanggal BA</label>
                            <input type="text" id="tanggal_ba_peninjau" name="tanggal_ba_peninjau"
                                class="form-control" placeholder="dd/mm/yyyy" required>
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

                        <div class="form-group">
                            <input type="checkbox" id="menerbitkan_ba" name="menerbitkan_ba" value="true">
                            <label for="menerbitkan">Menerbitkan Ba</label>
                        </div>

                        <div class="form-group" id="ba_deskripsi_group" style="display: none;">
                            <label for="ba_deskripsi_select">Pilih Opsi BA</label>
                            <select id="ba_deskripsi" name="ba_deskripsi" class="form-control" required>
                                <option value="" selected disabled>Pilih Opsi</option>
                                <option value="Wajar Tanpa Pengecualian (Unmodified)">Wajar Tanpa Pengecualian
                                    (Unmodified)</option>
                                <option value="Wajar Dengan Pengecualian (Modified)">Wajar Dengan Pengecualian
                                    (Modified)</option>
                                <option value="Tidak Wajar (Adverse)">Tidak Wajar (Adverse)</option>
                                <option value="Lainnya">Lainnya</option>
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

                                $('#ba_deskripsi').change(function() {
                                    if ($(this).val() == 'Lainnya') {
                                        $('#ba_deskripsi_group').append(`
                                            <div class="form-group mt-2">
                                                <input type="text" class="form-control" name="ba_deskripsi" id="ba_deskripsi_lainnya" placeholder="Keterangan Lainnya..." required>
                                            </div>`)
                                    }
                                })
                            });
                        </script>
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
            $('.btn-generate-surat-tugas').click(function() {
                if ('{{ $pengajuan->next_urutan }}' == 10 &&
                    '{{ empty($leadPeninjau) }}') {
                    alert('Silahkan pilih salah satu ketua terlebih dahulu');
                    return false;
                }
                $('#modal_surat_tugas').modal('show');
            });

            $('.btn-generate-surat-tugas-peninjau').click(function() {
                if ('{{ $pengajuan->next_urutan }}' == 16 &&
                    '{{ empty($leadPeninjau) }}') {
                    alert('Silahkan pilih salah satu ketua terlebih dahulu');
                    return false;
                }
                $('#modal_surat_tugas_peninjau').modal('show');
            });

            $('.generate-ba-tinjauan').click(function() {
                $('#modal_generate_ba_tinjauan').modal('show');
            });

            $('.generate-surat-tugas').click(function() {
                var isValid = true;
                $('.needs-validation-surat-tugas input[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    } else {
                        $(this).removeClass('is-invalid')
                    }
                });
                if (!isValid) return false;
                $('.download-surat-tugas').attr('href', '#');
                $('.download-surat-tugas').html('Loading...');
                var id = "{{ $pengajuan->grk->id }}";
                var tanggal_surat_tugas = $('#tanggal_surat_tugas').val();
                var tanggal_mulai_mandays = $('#tgl_mulai_mandays').val();
                var tanggal_selesai_mandays = $('#tgl_selesai_mandays').val();
                var tgl_mulai_perbaikan = $('#tgl_mulai_perbaikan').val();
                var tgl_selesai_perbaikan = $('#tgl_selesai_perbaikan').val();
                var nomor_surat = $('#nomor_surat_surat_tugas').val();
                var url = `{{ URL('grk/verifikasi/${id}/generate-surat-tugas') }}`;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        tanggal: tanggal_surat_tugas,
                        tanggal_mulai_mandays: tanggal_mulai_mandays,
                        tanggal_selesai_mandays: tanggal_selesai_mandays,
                        tgl_mulai_perbaikan: tgl_mulai_perbaikan,
                        tgl_selesai_perbaikan: tgl_selesai_perbaikan,
                        nomor_surat: nomor_surat,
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
                var isValid = true;
                $('.needs-validation input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    }
                });
                if (!isValid) return false;
                $('.generate-surat-tugas-peninjau').attr('disabled', true);
                $('.generate-surat-tugas-peninjau').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Loading...'
                );
                var tanggal_mulai_surat_tugas_peninjau = $('#tanggal_mulai_surat_tugas_peninjau').val();
                var tanggal_selesai_surat_tugas_peninjau = $('#tanggal_selesai_surat_tugas_peninjau').val();
                var nomor_surat = $('#nomor_surat_peninjau').val();
                var url = `{{ URL('grk/verifikasi/${id}/generate-surat-tugas-peninjauan') }}`;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        tanggal_mulai: tanggal_mulai_surat_tugas_peninjau,
                        tanggal_selesai: tanggal_selesai_surat_tugas_peninjau,
                        nomor_surat: nomor_surat,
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
                    },
                    error: function() {
                        alert('Terjadi kesalahan, silahkan coba lagi');
                        $('.generate-surat-tugas-peninjau').html('Generate');
                        $('.generate-surat-tugas-peninjau').attr('disabled', false);
                    }
                });
            });

            $('.generate-ba-peninjau').click(function() {
                let isValid = true
                $('.needs-validation-ba input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    } else {
                        $(this).removeClass('is-invalid')
                    }
                });

                $('.needs-validation-ba select[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    } else {
                        $(this).removeClass('is-invalid')
                    }
                });
                if (!isValid) return false;
                $('.generate-ba-peninjau').attr('disabled', true);
                $('.generate-ba-peninjau').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                );

                var nomor_surat = $('#nomor_surat_ba').val();
                var tanggal_ba_peninjau = $('#tanggal_ba_peninjau').val();
                var menerbitkan_ba = $('#menerbitkan_ba').is(':checked') ? true : false;
                let ba_deskripsi = $('#ba_deskripsi').val();
                if (ba_deskripsi == 'Lainnya') {
                    ba_deskripsi = $('#ba_deskripsi_lainnya').val();
                }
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
                        nomor_surat: nomor_surat,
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
                    },
                    error: function() {
                        alert('Terjadi Kesalahan Harap Coba Lagi')
                        $('.generate-ba-peninjau').html('Generate');
                        $('.generate-ba-peninjau').attr('disabled', false);
                    }
                });
            });

            $('.file-input').on('change', function() {
                const allowedTypes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg',
                    'image/gif'
                ];
                const file = this.files[0];
                const errorMessage = $('#errorMessage');

                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        $(this).addClass('is-invalid')
                        this.value = ''; // Clear the input
                    } else {
                        $(this).removeClass('is-invalid')
                    }
                }
            });

            $('.upload-sph').on('click', function() {
                let isValid = true;
                $('.needs-validation input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    }
                });
                if (!isValid) return false;

                $('.upload-sph').attr('disabled', true);
                $('.upload-sph').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...'
                );
                const id = "{{ $pengajuan->grk->id }}"
                const url = `{{ URL('/grk/verifikasi/${id}/upload-sph-spk') }}`;
                const formData = new FormData();

                formData.append('_token', '{{ csrf_token() }}');
                if ('{{ $pengajuan->next_urutan }}' == 4) {
                    const sphFile = $('#dokumen-sph')[0].files[0];
                    formData.append('dokumenSPH', sphFile)
                }

                if ('{{ $pengajuan->next_urutan }}' >= 9) {
                    const spkFile = $('#dokumen-spk')[0].files[0];
                    formData.append('dokumenSPK', spkFile)
                }

                $.ajax({
                    url: url, // Replace with your server endpoint
                    type: 'POST',
                    data: formData,
                    contentType: false, // Necessary for FormData
                    processData: false, // Prevent jQuery from converting the data
                    success: function(response) {
                        location.reload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Upload failed!', textStatus, errorThrown);
                        $('.upload-sph').removeAttr('disabled');
                        $('.upload-sph').html('Upload');
                    }
                });

            });

            $('.show-file').on('click', function() {
                const selectedFile = $(this).attr('id');
                const filePath = `/files/${selectedFile}`;

                if (selectedFile.endsWith('.jpg') || selectedFile.endsWith('.jpeg') || selectedFile.endsWith('.png') ||
                    selectedFile.endsWith('.gif') || selectedFile.endsWith('.pdf')) {
                    // Open the file in a new tab
                    window.open(filePath, '_blank');
                } else {
                    // Unsupported file type
                    errorMessage.text('Unsupported file type. Only images and PDFs are supported.');
                }
            })

            $("#unduh_order_excel").click(function() {
                $("#tbn_unduh_order").click();
                return false;
            });

            $(document).ready(function() {
                var date_now = '<?php echo date('d/m/Y'); ?>';
                $('.add-witness').click(function(e) {
                    const id = $(this).val();
                    const url = `{{ URL('/grk/verifikasi/${id}/add-witness') }}`
                    $('#form-add-witness').attr('action', url)
                    $('#modal-add-witness').modal('show')
                    $('.id-grk').val(id);
                })

                $('.save-witness').click(function() {
                    $('.save-witness').attr('disabled', true);
                    $('.save-witness').html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                    );
                    $('#form-add-witness').submit()
                })

                $('.btn-set-as').click(function(e) {
                    const id = $(this).val();
                    const url = `{{ URL('/grk/verifikasi/${id}/set-role-verificator') }}`
                    $('#modal-set-team').modal('show')
                    $('.id-vericator').val(id);
                    $('#form-set-as-verificator').attr('action', url)
                })

                $('#btn_survey').click(function() {
                    //alert('isi survey');
                    var id_pengajuan = "{{ $id_pengajuan }}";
                    var url = "{{ URL('isisurvey') }}/3/" + id_pengajuan;
                    window.location.href = url;
                });
                $('#bayar').click(function() {
                    $('#confirm_bayar').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#confirm_bayar').modal('show');

                    $('.bayar').click(function() {
                        var url = "{{ URL('pengajuan/upd_bayar') }}";
                        var id_pengajuan = "{{ $id_pengajuan }}";
                        var lunas = 1;
                        $.ajax({
                            data: {
                                id_pengajuan: id_pengajuan,
                                lunas: lunas,
                                _token: "{{ csrf_token() }}"
                            },
                            url: url,
                            type: "POST",
                            success: function(response) {
                                $('#confirm_bayar').modal('hide');
                                var status = 'diterima';

                                $("#id_text").html(
                                    '<b>Success,</b> Pembayaran untuk pengajuan no ' +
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
                    var id_pengajuan = "{{ $id_pengajuan }}";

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

                $('.printlhu2').click(function() {
                    var val = $(this).get(0).id;
                    //alert(val);

                    var akses = "{{ $akses }}";
                    var id_pengajuan = "{{ $id_pengajuan }}";

                    var url = "{{ URL('form3/hasil_uji') }}/" + val + '/t1';
                    window.open(url, '_blank');

                });

                $('.tambahlab').click(function() {
                    $('#modallab').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#modallab').modal('show');

                });

                $('.tambahppc').click(function() {
                    $('#modalppc').modal({
                        backdrop: 'static',
                        keyboard: false
                    });

                    $('#modalppc').modal('show');
                });

                $('.tambahjdw').click(function() {
                    $('#modaljdw').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#modaljdw').modal('show');
                });

                $('.x_sample').click(function() {
                    $('#sample_kode').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#sample_kode').modal('show');
                    var val = $(this).get(0).id;
                    var dt = val.split('Þ');
                    var id_sample = dt[0];
                    var kode_lab = dt[1];
                    var kode_sampe = "{{ $kode_samp }}";


                    kode_sampe = kode_sampe.toString().substr(-6);
                    kode_sampe = parseInt(kode_sampe) + 1;
                    //alert(kode_sampe);
                    var pjg = ('' + kode_sampe).length;
                    if (pjg == 1) {
                        kode_sampe = "00000" + kode_sampe;
                    } else if (pjg == 2) {
                        kode_sampe = "0000" + kode_sampe;
                    } else if (pjg == 3) {
                        kode_sampe = "000" + kode_sampe;
                    } else if (pjg == 4) {
                        kode_sampe = "00" + kode_sampe;
                    } else if (pjg == 5) {
                        kode_sampe = "0" + kode_sampe;
                    } else {
                        kode_sampe = kode_sampe;
                    }
                    var nomor_sample = "S" + kode_lab + kode_sampe;

                    $("#no_sample").text(nomor_sample);
                    $('#no_sample2').val(nomor_sample);

                    //alert('sarwo');

                    $('.update_sample').click(function() {
                        var url = "{{ URL('pengajuan/gen_sample') }}";
                        $("#update_sample").attr("disabled", true);
                        $.ajax({
                            data: {
                                id_sample: id_sample,
                                kode: nomor_sample,
                                _token: "{{ csrf_token() }}"
                            },
                            url: url,
                            type: "POST",
                            success: function(response) {
                                $('#sample_kode').modal('hide');
                                var status = 'telah update';

                                $("#id_text").html('<b>Success,</b> kode sample  ' +
                                    nomor_sample + ' telah ' + status);
                                $("#success-alert").fadeTo(2000, 500).slideUp(500,
                                    function() {
                                        $("#success-alert").alert('close');
                                        location.reload();
                                        $("#update_sample").attr("disabled", false);
                                    });
                            },
                            error: function(XMLHttpRequest) {
                                console.log(XMLHttpRequest);
                            }
                        });
                    });
                });

                $('#upload2').click(function() {

                    var id_pengajuan = "{{ $id_pengajuan }}";
                    $('#no_berita_acara').val(id_pengajuan);
                    var url = "{{ URL('Upload') }}/lhu" + "/" + id_pengajuan;
                    $(location).attr('href', url);

                    //$(location).attr('href',url);

                });

                $('#upload').click(function() {
                    var id_pengajuan = "{{ $id_pengajuan }}";
                    $('#no_berita_acara').val(id_pengajuan);
                    $('#uploadfrm').modal('show');
                });

                $('#updateBA').click(function() {
                    $('#updateba').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#updateba').modal('show');
                    var kode_satker = "{{ $kode_satker }}";
                    var kode_uji = "{{ $kode_uji }}";
                    var kode_type = "{{ $kode_type }}";
                    var kode_bayar = "{{ $kode_bayar }}";
                    var kode_ba = "{{ $kode_ba }}";

                    //console.log(kode_ba);

                    var no_berita_acara = kode_satker;
                    var currentTime = new Date()
                    var year = currentTime.getFullYear();
                    year = year.toString().substr(-2);

                    kode_ba = kode_ba.toString().substr(-6);
                    kode_ba = parseInt(kode_ba) + 1;
                    var pjg = ('' + kode_ba).length;

                    if (pjg == 1) {
                        kode_ba = "00000" + kode_ba;
                    } else if (pjg == 2) {
                        kode_ba = "0000" + kode_ba;
                    } else if (pjg == 3) {
                        kode_ba = "000" + kode_ba;
                    } else if (pjg == 4) {
                        kode_ba = "00" + kode_ba;
                    } else if (pjg == 5) {
                        kode_ba = "0" + kode_ba;
                    } else {
                        kode_ba = kode_ba;
                    }

                    var kode = "O" + kode_satker + "" + kode_uji + kode_type + kode_bayar + "" + kode_ba;

                    $("#no_berita_acar").text(kode);
                    $('#no_berita_acara').val(kode);

                    $('.updateBA').click(function() {
                        var url = "{{ URL('pengajuan/updateBA') }}";
                        var id_pengajuan = "{{ $id_pengajuan }}";
                        var no_berita_acara = $('#no_berita_acara').val();
                        //alert(no_berita_acara);

                        if (no_berita_acara != '') {
                            $.ajax({
                                data: {
                                    id_pengajuan: id_pengajuan,
                                    no_berita_acara: no_berita_acara,
                                    _token: "{{ csrf_token() }}"
                                },
                                url: url,
                                type: "POST",
                                success: function(response) {
                                    $('#updateba').modal('hide');
                                    var status = 'Telah di update';

                                    $("#id_text").html(
                                        '<b>Success,</b> Update Generate No. Order untuk pengajuan no ' +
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
                        } else

                        {
                            alert('Data Tidak Boleh Kosong');

                        }
                    });
                });

                $('.del_sample').click(function() {
                    alert('Delete kode Sample');
                    return false;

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

                    $('.printlhu3').click(function() {
                        var opsi = $('input[name="opsiLayanan"]:checked').val();
                        var kodesample = $('#kodesample').val();
                        var id_pengajuan = "{{ $id_pengajuan }}";

                        if (opsi == 2) {

                            var url = "{{ URL('form3/hasil_uji') }}/" + kodesample + '/t1';
                            window.open(url, '_blank');

                        } else {

                            var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                            window.open(url, '_blank');
                        }

                    });

                });

                $("#success-alert").hide();
                $('.btn_appr').click(function() {
                    if ('{{ $pengajuan->next_urutan }}' == 10 &&
                        '{{ empty($leadPeninjau) }}') {
                        alert('Silahkan pilih salah satu ketua terlebih dahulu');
                        return false;
                    }
                    var urutan = <?php echo $next_urutan; ?>;
                    var file_lhu = <?php echo $file_lhu; ?>;
                    var upload = '<?php echo $oto->upload; ?>';


                    if (upload == 1 && file_lhu == 0) {
                        alert('Upload LHU yang sudah di tanda tangan');
                        return false;

                    } else {


                        $('#confirm_appr').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                        $('.next_approver_error').text('');
                        $("#confirm_appr").modal('show');
                        //alert(file_lhu);
                    }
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

                    var id = <?php echo $id_pengajuan; ?>;
                    var nilai = 3;
                    var urutan = <?php echo $next_urutan; ?>;
                    var role = <?php echo $next_role; ?>;
                    var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                    var jml_approver = <?php echo $jml_approver; ?>;
                    var note = $('#note').val();
                    var approver = [];
                    var id_satker = <?php echo $id_satker; ?>;
                    var ada = <?= $jml_next ?>;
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

                $('.tbh_lab').click(function() {
                    var id_sample = $("[name='id_sample'] option:selected").val();
                    var id_lab = $("[name='id_lab'] option:selected").val();
                    var id = <?php echo $id_pengajuan; ?>;
                    var url = "{{ URL('pengajuan/updateLAB') }}";

                    $("#tbh_lab").attr("disabled", true);
                    $.ajax({
                        data: {
                            id_pengajuan: id,
                            id_sample: id_sample,
                            id_lab: id_lab,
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

                                $('#frm_user').modal('hide');
                                $("#id_text").html('<b>Success,</b> Tambah Laboratorium');
                                $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                    $("#success-alert").alert('close');
                                    location.reload();
                                    $("#tbh_lab").attr("disabled", false);
                                });
                            }
                        }
                    })

                });

                $('.tbh_ppc').click(function() {
                    var qty_ppc = $('#qty_ppc').val();
                    var id = <?php echo $id_pengajuan; ?>;
                    var url = "{{ URL('pengajuan/updatePPC') }}";
                    $("#tbh_ppc").attr("disabled", true);
                    $.ajax({
                        data: {
                            id_pengajuan: id,
                            qty_ppc: qty_ppc,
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

                                $('#frm_user').modal('hide');
                                $("#id_text").html('<b>Success,</b> Tambah PPC');
                                $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                    $("#success-alert").alert('close');
                                    location.reload();
                                    $("#tbh_ppc").attr("disabled", false);
                                });
                            }
                        }
                    })
                });
                $('.tbh_jdw').click(function() {
                    //alert('demo');
                    var id = <?php echo $id_pengajuan; ?>;

                    var tgl_mulai = $('#tgl_mulai').val();
                    var jml_hari = $('#jml_hari').val();
                    var tgl_berakhir = $('#tgl_berakhir').val();


                    //alert(url)

                    var startDay = new Date(tgl_mulai);
                    var endDay = new Date(tgl_berakhir);
                    var millisecondsPerDay = 1000 * 60 * 60 * 24;
                    var millisBetween = endDay.getTime() - startDay.getTime();
                    var days = Math.round(millisBetween / millisecondsPerDay);
                    days = days + 1;

                    var url = "{{ URL('pengajuan/insertJDW') }}";

                    $("#tbh_jdw").attr("disabled", true);
                    $.ajax({
                        data: {
                            id_pengajuan: id,
                            tgl_mulai: tgl_mulai,
                            tgl_berakhir: tgl_berakhir,
                            jml_hari: days,
                            _token: "{{ csrf_token() }}"
                        },
                        url: url,
                        type: 'POST',
                        error: function(XMLHttpRequest) {
                            console.log(XMLHttpRequest)
                        },
                        success: function(response) {

                            if (response != 'taken') {

                                $('#frm_user').modal('hide');
                                $("#id_text").html('<b>Success,</b> Tambah PPC');
                                $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                    $("#success-alert").alert('close');
                                    location.reload();
                                    $("#tbh_jdw").attr("disabled", false);
                                });
                            }
                        }
                    })
                });

                $('.yes_rej').click(function() {
                    var id = <?php echo $id_pengajuan; ?>;
                    var nilai = 2;
                    var urutan = <?php echo $next_urutan; ?>;
                    var role = <?php echo $next_role; ?>;
                    var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
                    var note = $('#notes').val();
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

            });
        </script>
    @endsection
