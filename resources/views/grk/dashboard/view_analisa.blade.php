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

    <div class="modal fade" role="dialog" id="confirm_save">
        <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Proses Hasil Pengujian</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center">Apakah Hasil Analisa akan di proses? Cek Hasil Analisa yang masih Kosong </h4>
                    <input type="hidden" id="save_res" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success yes_save">Proses Selanjutnya</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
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
                        ini ? dengan memilih reject, hasil analisa akan di reset ulang</h4>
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

    <div class="modal fade" role="dialog" id="modalhasiluji">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Input Hasil</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <input type="hidden" class="form-control" id="tipe" name="tipe" value="2">
                    <input type="hidden" class="form-control" id="id_prm" name="id_prm" value="">
                    <div id="hs" name="hs">
                        <label>Hasil</label>
                        <input type="text" class="form-control" id="hasiluji" name="hasiluji">
                        <label>Metode</label>
                        <input type="text" class="form-control" id="metode_uji" name="metode_uji">

                        <label>Baku Mutu</label>
                        <input type="text" class="form-control" id="bakumutu" name="bakumutu">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_uji" id="tbh_uji">Update</button>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" role="dialog" id="confirm_appr">
        <div class="modal-dialog" style="width:420px">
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
                        <div class="form-control-label">
                            <?php
                            $hidden = '';
                            $checked = '';
                            if (count($next_approver) > 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    if ($pengajuan->next_urutan == 10) {
                                        $lastApproval = collect($history)->where('urutan', 9)->first();
                                        $name = $lastApproval->name == $n->name ? '<b>' . $n->name . '</b>' : $n->name;
                                        if ($lastApproval->name == $n->name) {
                                            echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ' . $hidden . '><label >' . $name . '</label><br>';
                                        }
                                    } else {
                                        echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ' . $hidden . '><label >' . $n->name . '</label><br>';
                                    }
                                }
                            } elseif (count($next_approver) == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
                                    // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label >' . $n->name . '</label><br>';
                                }
                            }
                            
                            ?>
                        </div>
                        {{-- <span class="form-text">Yang di <b>Bold</b> merupakan Manajer Lembaga yang menunjuk</span> --}}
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
    $id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
    $nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
    $alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
    $hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
    $email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
    $company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
    $alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
    $phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
    $tgl_pengujian = !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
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
    $pernyataan_setuju = !empty($pengajuan->pernyataan_setuju) && (int) $pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
    $bahasa = !empty($pengajuan->bahasa) && (int) $pengajuan->bahasa > 1 ? 'Inggris' : 'Indonesia';
    $sisa_sample = !empty($pengajuan->sisa_sample) && (int) $pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
    $next_urutan = !empty($pengajuan->next_urutan) ? (int) $pengajuan->next_urutan : 0;
    $next_role = !empty($pengajuan->next_role) ? (int) $pengajuan->next_role : 0;
    $id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int) $pengajuan->id_jenis_pengujian : 0;
    $status = !empty($pengajuan->status) ? (int) $pengajuan->status : 0;
    $id_satker = !empty($pengajuan->id_satker) ? (int) $pengajuan->id_satker : 0;
    $jml_approver = !empty($pengajuan->jml_approver) ? (int) $pengajuan->jml_approver : 0;
    $akses = Session::get('_AKSES');
    $lunas = !empty($pengajuan->lunas) ? (int) $pengajuan->lunas : 0;
    $acuan = !empty($pengajuan->acuan) ? (string) $pengajuan->acuan : '';
    
    $updated_at = date('d-M-y H:i', strtotime($pengajuan->updated_at));
    
    $role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
    
    $inbox = DB::table('tbl_inbox')
        ->where('id_pengajuan', $id_pengajuan)
        ->where('approval_by', Auth::user()->id)
        ->where('urutan', $next_urutan)
        ->first();
    
    $next = DB::table('tbl_approval')
        ->select(DB::raw('min(urutan) as urutan'))
        ->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])
        ->where('id_satker', $id_satker)
        ->orderBy('urutan', 'ASC')
        ->first();
    $jml_next = !empty($next->urutan) ? $next->urutan : 0;
    
    $check = ['tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*'];
    $selected_check = DB::table('tbl_uji_kalibrasi')
        ->select($check)
        ->leftJoin('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
        ->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
        //->where('tbl_uji_parameter.id_analis', Auth::user()->id)
        ->whereNull('tbl_uji_parameter.updated_by')
        ->whereNull('deleted_at')
        ->get();
    
    $urutan = !empty($inbox->urutan) ? (int) $inbox->urutan : 0;
    $status = !empty($inbox->status) ? (int) $inbox->status : 0;
    $jml_st = DB::table('tbl_uji_parameter')
        ->select(DB::raw('count(id) as count'))
        ->where('id_pengajuan', $id_pengajuan)
        ->where('id_analis', Auth::user()->id)
        ->where('st', 0)
        ->get();
    
    $jml_st = $jml_st[0]->count;
    
    $jml_st2 = DB::table('tbl_uji_parameter')
        ->select(DB::raw('count(id) as count'))
        ->where('id_pengajuan', $id_pengajuan)
        ->where('id_analis', Auth::user()->id)
        ->where('st', 3)
        ->get();
    $jml_st2 = $jml_st2[0]->count;
    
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
                                        <!-- END ## Hasil Jasa Lainnya -->
                                    </table>
                                </td>
                            </tr>
                        </form>

                        <?php
                        $currentApproval = collect($pengajuan->grk_approval)
                            ->where('user_id', Auth::user()->id)
                            ->first();
                        ?>
                        @if ($pengajuan->next_urutan == 10 && empty($currentApproval->is_approve))
                            <form method="POST"
                                action="{{ URL::to('grk/verifikasi/' . $pengajuan->grk->id . '/update-terms-verification') }}">
                                @method('put')
                                @csrf
                                <tr>
                                    <td colspan="3">
                                        <p>
                                            1. Saya menyatakan <b>sanggup/tidak sanggup</b> ditunjuk sebagai Tim
                                            {{ Str::title($pengajuan->grk->submission_type) }}
                                        </p>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="rd-sanggup" name="is_approve"
                                                class="custom-control-input" value="approve" required>
                                            <label class="custom-control-label" for="rd-sanggup">
                                                Sanggup
                                            </label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="rd-tidak-sanggup" name="is_approve"
                                                class="custom-control-input" value="not_approve" required>
                                            <label class="custom-control-label" for="rd-tidak-sanggup">
                                                Tidak Sanggup
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        <p> 2. Saya menyatakan <b>pernah/tidak melakukan</b> layanan konsultansi terkait
                                            penyiapan atau
                                            penyajian klaim informasi lingkungan terhadap perusahaan ini dalam 2 (dua)
                                            tahun
                                            terakhir.</p>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="rd-capable" name="first_time"
                                                class="custom-control-input" value="0" required>
                                            <label class="custom-control-label" for="rd-capable">
                                                Pernah
                                            </label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="rd-not-capable" name="first_time"
                                                class="custom-control-input" value="1" required>
                                            <label class="custom-control-label" for="rd-not-capable">
                                                Tidak Pernah
                                            </label>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="3">
                                        <button class="btn btn-sm btn-primary float-right btn-submit-terms">Submit</button>
                                    </td>
                                </tr>
                            </form>
                        @elseif (!empty($currentApproval->is_approve))
                            <tr>
                                <td colspan="3">
                                    <p>
                                        1. Saya menyatakan
                                        <b>{{ $currentApproval->is_approve == 'approve' ? 'Sanggup' : 'Tidak Sanggup' }}</b>
                                        ditunjuk sebagai Tim
                                        {{ Str::title($pengajuan->grk->submission_type) }}
                                    </p>
                                    <p>
                                    <p> 2. Saya menyatakan
                                        <b>{{ $currentApproval->first_time == 1 ? 'Tidak Pernah' : 'Pernah' }}</b> layanan
                                        konsultansi terkait
                                        penyiapan atau
                                        penyajian klaim informasi lingkungan terhadap perusahaan ini dalam 2 (dua)
                                        tahun
                                        terakhir.
                                    </p>
                                    </p>
                                </td>
                            </tr>
                        @endif

                        @if ($pengajuan->next_urutan >= 12)
                            <tr>
                                <td>
                                    <div class="card mt-2">
                                        <div class="card-body">
                                            @if ($pengajuan->next_urutan >= 12)
                                                <form method="post" id="form-upload-perbaikan"
                                                    action="{{ url('/grk/verifikasi/' . $pengajuan->grk->id . '/upload-request-perbaikan') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <?php
                                                    $grkLeadApproval = collect($pengajuan->grk_approval)
                                                        ->where('role', 'ketua')
                                                        ->where('user_id', Auth::user()->id)
                                                        ->values()
                                                        ->first();
                                                    ?>
                                                    {{-- @if (!empty($grkLeadApproval) && $grkLeadApproval->is_approve == 'approve' && empty($pengajuan->grk->start_date_revision))
                                                        <div class="row">
                                                            <div class="col">
                                                                <label class="form-label">Tanggal Mulai Perbaikan</label>
                                                                <input type="text" id="tgl_mulai_mandays"
                                                                    name="tgl_mulai_mandays" class="form-control">
                                                            </div>
                                                            <div class="col">
                                                                <label>Tanggal Selesai Perbaikan</label>
                                                                <input type="text" id="tgl_selesai_mandays"
                                                                    name="tgl_selesai_mandays" class="form-control">
                                                            </div>
                                                        </div>
                                                        <script>
                                                            $(document).ready(function() {
                                                                $('#tgl_mulai_mandays').datetimepicker({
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
                                                    @else
                                                        <div class="row">
                                                            <div class="col">
                                                                <label class="form-label">Tanggal Mulai Perbaikan</label>
                                                                <input type="text" id="tgl_mulai_mandays"
                                                                    value="{{ $pengajuan->grk->start_date_revision }}"
                                                                    class="form-control" readonly>
                                                            </div>
                                                            <div class="col">
                                                                <label>Tanggal Selesai Perbaikan</label>
                                                                <input type="text" id="tgl_selesai_mandays"
                                                                    value="{{ $pengajuan->grk->end_date_revision }}"
                                                                    class="form-control" readonly>
                                                            </div>
                                                        </div>
                                                    @endif --}}

                                                    <div class="row">
                                                        <div class="col">
                                                            <label class="form-label">Tanggal Mulai Perbaikan</label>
                                                            <input type="text"
                                                                value="{{ $pengajuan->grk->start_date_revision }}"
                                                                class="form-control" readonly>
                                                        </div>
                                                        <div class="col">
                                                            <label>Tanggal Selesai Perbaikan</label>
                                                            <input type="text"
                                                                value="{{ $pengajuan->grk->end_date_revision }}"
                                                                class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    @if ($pengajuan->next_urutan == 12 && $inbox->status < 3)
                                                        <table class="table table-bordered mt-3">
                                                            <thead>
                                                                <tr>
                                                                    <th colspan="3" scope="col">Upload Dokumen Hasil
                                                                        Temuan Tim Verikasi/Validasi
                                                                    </th>
                                                                    <th scope="col">
                                                                        <button type="button"
                                                                            class="btn btn-success add-row float-right">
                                                                            Add More
                                                                        </button>
                                                                    </th>
                                                                </tr>
                                                            </thead>

                                                            <tbody class="needs-validation uploads-perbaikan">
                                                                <tr>
                                                                    <td>
                                                                        <input type="text" name="upload[0][filename]"
                                                                            class="form-control filename-input"
                                                                            placeholder="Filename" required>
                                                                    </td>
                                                                    <td>
                                                                        <input type="file" accept="application/pdf"
                                                                            name="upload[0][file]"
                                                                            class="form-control file-input" required>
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
                                                                class="btn btn-primary upload-perbaikan">Upload</button>
                                                        </div>
                                                    @endif
                                                </form>
                                            @endif

                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th colspan="4" scope="col">Dokumen Hasil Temuan Tim
                                                            Verikasi/Validasi</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="needs-validation">
                                                    @if (isset($pengajuan->grk_document['dokumen_request_perbaikan']))
                                                        <?php
                                                        $grkDocuments = collect($pengajuan->grk_document['dokumen_request_perbaikan'])
                                                            ->where('user_id', Auth::user()->id)
                                                            ->values()
                                                            ->all();
                                                        ?>
                                                        @foreach ($grkDocuments as $perbaikan_document)
                                                            <tr>
                                                                <td>
                                                                    <label
                                                                        class="form-label">{{ Str::title(str_replace('_', ' ', $perbaikan_document->document_name)) }}</label>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ URL::to('/files/' . $perbaikan_document->filename) }}"
                                                                        target="blank">
                                                                        <i class="fa fa-download"></i>
                                                                        Download File
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <label
                                                                        class="form-label">{{ $perbaikan_document->keterangan }}</label>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>

                                            @if ($pengajuan->next_urutan >= 13)
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4" scope="col">Dokumen
                                                                Perbaikan Oleh User</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @if (isset($pengajuan->grk_document['dokumen_perbaikan']))
                                                            <?php
                                                            $grkDocuments = collect($pengajuan->grk_document['dokumen_perbaikan'])->values()->all();
                                                            ?>
                                                            @foreach ($grkDocuments as $perbaikan_document)
                                                                <tr>
                                                                    <td>
                                                                        <label
                                                                            class="form-label">{{ Str::title(str_replace('_', ' ', $perbaikan_document->document_name)) }}</label>
                                                                    </td>
                                                                    <td>
                                                                        <label
                                                                            class="form-label">{{ Str::title($perbaikan_document->uploaded_by) }}</label>
                                                                    </td>
                                                                    <td>
                                                                        <a href="{{ URL::to('/files/' . $perbaikan_document->filename) }}"
                                                                            target="blank">
                                                                            <i class="fa fa-download"></i>
                                                                            Download File
                                                                        </a>
                                                                    </td>
                                                                    <td>
                                                                        <label
                                                                            class="form-label">{{ $perbaikan_document->keterangan }}</label>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        @if ($pengajuan->next_urutan >= 16)
                            <tr>
                                <td>
                                    <table class="table table-bordered mt-3">
                                        <?php
                                        $peninjauIds = collect($pengajuan->grk_peninjau)->where('role', 'peninjau')->pluck('user_id')->toArray();
                                        
                                        $ketuaPeninjau = collect($pengajuan->grk_peninjau)->where('role', 'ketua peninjau')->first();
                                        
                                        $peninjauNoApprove = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $next_urutan)->whereIn('approval_by', $peninjauIds)->where('status', 1)->count();
                                        ?>
                                        <thead>
                                            <tr>
                                                <th colspan="{{ $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0 ? 3 : 5 }}"
                                                    scope="col">
                                                    Dokumen Tinjauan Mandiri
                                                    <br>
                                                    @if ($pengajuan->next_urutan >= 16 && isset($pengajuan->grk_document['ba_peninjauan_mandiri']))
                                                        <a href="{{ URL::to('/files/' . $pengajuan->grk_document['ba_peninjauan_mandiri'][0]->filename) }}"
                                                            target="blank">
                                                            <i class="fa fa-download"></i>
                                                            Download Berita Acara Peninjauan Mandiri
                                                        </a>
                                                    @endif
                                                </th>
                                                <th scope="col" colspan="2">
                                                    @if ($pengajuan->next_urutan == 16 && $ketuaPeninjau->user_id == Auth::user()->id && $peninjauNoApprove == 0)
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger generate-ba-tinjauan">
                                                            Generate Berita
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
                                                            @if ($pengajuan->next_urutan == 16 && Auth::user()->id == $document->user_id)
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

                            @if ($pengajuan->next_urutan == 16 && $inbox->status < 3)
                                <tr>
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
                                </tr>
                            @endif
                        @endif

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
                                        @if (
                                            $pengajuan->next_urutan == 18 &&
                                                !isset($pengajuan->grk_document['dokumen_pernyataan_vv_signed']) &&
                                                Auth::user()->id == $inbox->approval_by)
                                            <tbody class="needs-validation">
                                                <form method="post" id="form-upload-laporan-vv"
                                                    action="{{ url('/grk/verifikasi/' . $pengajuan->grk->id . '/upload-laporan-vv') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <tr>
                                                        <td width="40%">Dokumen Laporan verifikasi/validasi (sudah di
                                                            TTD
                                                            tim VV + Manajer puncak)</td>
                                                        <td width="20%">
                                                            <input type="file" accept="application/pdf,image/*"
                                                                name="upload[0][file]"
                                                                class="form-control-file file-input dokumen-pernyataan"
                                                                id="dokumen-pernyataan" required>
                                                            <div class="invalid-feedback" style="color: red;">
                                                                Harap isi file upload laporan verifikasi/validasi
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-primary upload-laporan-vv">Upload</button>
                                                        </td>
                                                    </tr>
                                                </form>
                                            </tbody>
                                        @endif
                                        @if (
                                            $pengajuan->next_urutan >= 18 &&
                                                isset($pengajuan->grk_document['dokumen_pernyataan_vv_signed']) &&
                                                Auth::user()->id == $inbox->approval_by)
                                            <tbody>
                                                <tr>
                                                    <td width="40%">Dokumen pernyataan verifikasi/validasi</td>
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
                                    @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)
                                        @if ($jml_st == 0 && $jml_st2 == 0)
                                            @if ($pengajuan->next_urutan == 10)
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    @if ($currentApproval->is_approve == 'not_approve')
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;">
                                                            <i class="glyphicon glyphicon-remove fa fa-times"></i>
                                                            Reject
                                                        </button>
                                                    @endif
                                                    @if ($currentApproval->is_approve == 'approve')
                                                        <button type="button" class="btn btn-success btn_appr">
                                                            <i class="fa fa-check"></i> Approve
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <button type="button" class="btn btn-danger btn_rej"
                                                    style="margin-left:390px;">
                                                    <i class="glyphicon glyphicon-remove fa fa-times"></i>
                                                    Reject
                                                </button>
                                                <button type="button" class="btn btn-success btn_appr">
                                                    <i class="fa fa-check"></i> Approve
                                                </button>
                                            @endif
                                        @endif
                                    @endif
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">HISTORY</h5>
                </div>
                <div class="card-body">
                    <table>
                        <tr class="header_kolom">

                        </tr>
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
                                        if ($ph->urutan > 7) {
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
                                            //	}
                                    
                                            echo '<span class="text">' .
                                                $status_name .
                                                '' .
                                                $notes .
                                                '<br/>' .
                                                $date_point .
                                                '</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li>';
                                        }
                                    }
                                    ?>
                                </ul>

                            </td>
                        </tr>

                        <tr>
                            <td style='text-align:center;vertical-align:middle'>
                                <div class="box direct-chat direct-chat-warning">
                                    <div class="box-body">
                                        <div class="direct-chat-messages">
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
                                                        echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
                                                        echo '<span class="text">' .
                                                            $status_name .
                                                            ' : ' .
                                                            $ph1->name .
                                                            " - $ph1->nama_level" .
                                                            '</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>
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
                        <input type="text" id="nomor_surat_ba" class="form-control" name="nomor_surat_ba" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_ba_peninjau">Tanggal BA</label>
                        <input type="text" id="tanggal_ba_peninjau" name="tanggal_ba_peninjau" class="form-control"
                            placeholder="dd/mm/yyyy" required>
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


    </div>
    </div>
    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.generate-ba-tinjauan').click(function() {
                $('#modal_generate_ba_tinjauan').modal('show');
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
                        $('#modal_generate_ba_tinjauan').modal('hide');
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

            $('.btn-submit-terms').click(function() {
                var isApprove = $('input[name="is_approve"]:checked').val();
                var firstTime = $('input[name="first_time"]:checked').val();

                if (!is_approve || !firstTime) {
                    alert('Harap pilih opsi terlebih dahulu sebelum melakukan submit')
                    return false;
                }

                $('.btn-submit-terms').attr('disabled', true);
                $('.btn-submit-terms').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                );
                $('#form-terms').submit();
            })

            $('.upload-laporan-vv').on('click', function() {
                let isValid = true;
                $('.needs-validation input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    }
                });
                if (!isValid) return false;

                $('#form-upload-laporan-vv').submit();

            });

            $('.add-row').click(function() {
                var nextIndex = $('.uploads-perbaikan tr').length;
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
                $('.uploads-perbaikan').append(newRow);
            });

            $(document).on('click', '.remove-row', function() {
                if ($('.uploads-perbaikan tr').length > 1) {
                    $(this).closest('tr').remove();
                    $('.uploads-perbaikan tr').each(function(index) {
                        $(this).find('.filename-input').attr('name', `upload[${index}][filename]`);
                        $(this).find('.file-input').attr('name', `upload[${index}][file]`);
                        $(this).find('.keterangan-input').attr('name',
                            `upload[${index}][keterangan]`);
                    });
                }
            });

            $('.upload-perbaikan').click(function() {
                var isValid = true;
                $('input:file').each(function() {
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
                    $('#form-upload-perbaikan').submit();
                }
            });
        });

        $('.inputhasil').click(function() {
            var val = $(this).get(0).id;
            //alert(val);
            $('#id_prm').val(val);
            $('#modalhasiluji').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#modalhasiluji").modal('show');
        });

        $('.tbh_uji').click(function() {
            var tipe = $("[name='tipe'] option:selected").val();
            var hs = $('#hasiluji').val();
            var id_prm = $('#id_prm').val();
            var bakumutu = $('#bakumutu').val();
            var satuan = $('#satuan').val();
            var metode_uji = $('#metode_uji').val();
            if (hs == '' || bakumutu == '' || satuan == '' || metode_uji == '') {
                alert('isian harus lengkap');
                return false;
            }

            var url = "{{ URL('pengajuan11/HASIL3') }}";
            $("#tbh_uji").attr("disabled", true);
            $.ajax({
                data: {
                    id_prm: id_prm,
                    metode_uji: metode_uji,
                    hs: hs,
                    tipe: tipe,
                    bakumutu: bakumutu,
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
        $('.save2').click(function() {
            // alert('click');
            var idpr = $(this).get(0).id;
            //alert(idpr);
            var analisa = $('#hasil' + idpr).val();
            var url = "{{ URL('pengajuan/inputhasil/proses') }}";
            var id = <?php echo $id_pengajuan; ?>;
            var lk = "{{ URL('DataPengajuan/view') }}/" + id;
            $.ajax({
                data: {
                    id: idpr,
                    hasil: analisa,
                    _token: "{{ csrf_token() }}"
                },
                type: 'POST',
                url: url,
                error: function(XMLHttpRequest) {
                    //alert('sarwosssssssssssss');
                    //	window.location = lk;
                    //location.reload(lk);
                },
                success: function(response) {
                    //if(response != 'taken'){
                    //	location.reload(lk);
                    //window.location = lk;

                    //}
                }
            });
            //});
        });


        $('.btn_appr').click(function() {
            if ('{{ $pengajuan->next_urutan }}' == 18 &&
                '{{ $inbox->approval_by }}' == '{{ Auth::user()->id }}' &&
                !'{{ $pengajuan->grk_document['dokumen_pernyataan_vv_signed'] }}') {
                alert(
                    'Silahkan Upload Dokumen Laporan verifikasi/validasi (sudah di TTD tim VV + Manajer puncak) terlebih dahulu'
                );
                return false;
            }
            $('#confirm_appr').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#confirm_appr").modal('show');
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
            $.each($("input[name='approver[]']:checked"), function() {
                approver.push($(this).val());
            });
            var ada = {{ $jml_next }};
            if (approver.length == 0) {
                alert('tidak ada Approval yang dituju');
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
                    if ('{{ $pengajuan->next_urutan }}' == 10) {
                        let id_approve = '{{ $pengajuan->grk->id }}'
                        let url_approve = `{{ URL('/grk/verifikasi/${id_approve}/update-approval') }}`;
                        $.ajax({
                            data: {
                                id: '{{ $pengajuan->grk->id }}',
                                is_approve: 'approve',
                                _token: "{{ csrf_token() }}"
                            },
                            url: url_approve,
                            type: "PUT",
                            success: function(response) {},
                            error: function(XMLHttpRequest) {
                                console.log(XMLHttpRequest);
                            }
                        });
                    }

                    location.reload();
                    $("#yes_app").attr("disabled", false);
                },
                error: function(XMLHttpRequest) {
                    console.log(XMLHttpRequest);
                }
            });
        });


        $('.btn_rej').click(function() {
            //alert('test');
            $('#confirm_rej').modal({
                backdrop: 'static',
                keyboard: false
            });
            $("#confirm_rej").modal('show');
        });
        $('.yes_rej').click(function() {
            //alert('test');
            var id = <?php echo $id_pengajuan; ?>;
            var nilai = 2;
            var urutan = <?php echo $next_urutan; ?>;
            var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
            var role = <?php echo $next_role; ?>;
            var note = $('#notes').val();
            var url = "{{ URL('pengajuan/upd_status') }}";
            $("#yes_rej").attr("disabled", true);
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
                    if ('{{ $pengajuan->next_urutan }}' == 9) {
                        let id_approve = '{{ $pengajuan->grk->id }}'
                        let url_approve = `{{ URL('/grk/verifikasi/${id_approve}/update-approval') }}`;
                        $.ajax({
                            data: {
                                id: '{{ $pengajuan->grk->id }}',
                                is_approve: 'not_approve',
                                _token: "{{ csrf_token() }}"
                            },
                            url: url_approve,
                            type: "PUT",
                            success: function(response) {},
                            error: function(XMLHttpRequest) {
                                console.log(XMLHttpRequest);
                            }
                        });
                    }
                    $('#confirm_rej').modal('hide');
                    $("#success-alert").alert('close');
                    location.reload();
                    $("#yes_rej").attr("disabled", false);
                    //});
                },
                error: function(XMLHttpRequest) {
                    console.log(XMLHttpRequest);
                }
            });
        });
    </script>
@endsection
