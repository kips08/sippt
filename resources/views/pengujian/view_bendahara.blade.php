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
            padding: 6px;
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
    $total_bayar = !empty($pengajuan->total_bayar) ? (int) $pengajuan->total_bayar : 0;
    $total_e_billing = !empty($tbl_e_billing->total_bayar) ? (int) $tbl_e_billing->total_bayar : 0;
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
                                    <div class="form-group">
                                        <label>Metode Bayar </label>
                                        <select class="form-control" name="metode_bayar" id="metode_bayar">
                                            <option value="Langsung Kas Negara">Langsung Kas Negara </option>
                                            <option value="Transfer">Transfer/cash</option>
                                        </select>
                                    </div>

                                </td>
                            </tr>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning bayar">Terima</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="upload">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning bayar">Process</button>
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
                    <h4 class="modal-title"><strong>Update Nomor Berita Acara</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Nomor Berita Acara:</label>
                            <input type="text2" name="no_berita_acara" id="no_berita_acara" style="width:84%;"
                                value="">
                        </div>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-warning updateBA">Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" role="dialog" id="uploadfrm">
        <div class="modal-dialog" style="width:450px">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Upload E-Billing</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>
                <form class="kt-form kt-form--label-right" method="post" action="{{ url('Upload/store') }}"
                    enctype="multipart/form-data">


                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing"> Nomor E-BILLING:</label>
                        <div class="col-lg-6">
                            <input type="text" name="no_billing" class="form-control">
                            <input type="text" name="id_pengajuan" class="form-control">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing"> File</label>
                        <div class="col-lg-6">
                            <input type="file" name="gambar" id="gambar" accept=".pdf, .png, .jpg, .jpeg">
                            <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 1 MB</small>
                        </div>
                    </div>


                    <div class="modal-footer">


                        <button class="btn btn-success upload-image" type="submit">Upload</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="simponi">
        <div class="modal-dialog" style="width:700px">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Upload E-Billing</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>
                <form class="kt-form kt-form--label-right" method="post" action="{{ url('Upload/store') }}"
                    enctype="multipart/form-data">


                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing"> Nomor E-BILLING:</label>
                        <div class="col-lg-6">
                            <input type="text" name="no_billing" class="form-control">
                            <input type="text" name="id_pengajuan" class="form-control">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing"> File</label>
                        <div class="col-lg-6">
                            <input type="file" name="gambar" id="gambar" accept=".pdf, .png, .jpg, .jpeg">
                            <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 1 MB</small>
                        </div>
                    </div>


                    <div class="modal-footer">


                        <button class="btn btn-success upload-image" type="submit">Upload</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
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
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ' . $hidden . '><label>' . $n->name . '</label><br>';
                                }
                            } elseif ($next_approver->count() == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label>' .$n->name.'</label><br>';
                                    // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label>' . $n->name . '</label><br>';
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
    $id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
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
    $bsert = !empty($pengajuan->bsert) ? (int) $pengajuan->bsert : 0;
    $jns_tarif = !empty($pengajuan->jns_tarif) ? $pengajuan->jns_tarif : '';
    
    $updated_at = date('d-M-y H:i', strtotime($pengajuan->updated_at));
    $role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
    $inbox = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->orderBy('id', 'DESC')->first();
    $file_billing = !empty($pengajuan->file_billing) ? $pengajuan->file_billing : 0;
    $jenis_billing = !empty($pengajuan->jenis_billing) ? $pengajuan->jenis_billing : '';
    $no_billing = !empty($pengajuan->no_billing) ? $pengajuan->no_billing : 0;
    $type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';
    $next = DB::table('tbl_approval')
        ->select(DB::raw('min(urutan) as urutan'))
        ->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])
        ->where('id_satker', $id_satker)
        ->orderBy('urutan', 'ASC')
        ->first();
    $jml_next = !empty($next->urutan) ? $next->urutan : 0;
    $type = !empty($pengajuan->type) ? $pengajuan->type : '';
    $bukti_bayar = !empty($pengajuan->bukti_bayar) ? (int) $pengajuan->bukti_bayar : 0;
    $bukti_bayar2 = !empty($pengajuan->bukti_bayar) ? $pengajuan->bukti_bayar : 0;
    if ($status != 4) {
        $jmlinbox = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1);
        $cekurutan = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
        if ($cekurutan->urutan < $next_urutan) {
            DB::table('tbl_uji_kalibrasi')
                ->where('id_pengajuan', $id_pengajuan)
                ->update(['next_urutan' => $cekurutan->urutan]);
        }
    }
    $bayar_bayar = DB::table('tbl_bayar')->where('no_billing', $pengajuan->no_billing)->first();
    $ntpn = !empty($pengajuan->ntpn) ? $pengajuan->ntpn : $bayar_bayar->NTPN;
    $ntb = !empty($pengajuan->ntb) ? $pengajuan->ntb : $bayar_bayar->NTB;
    $cekbayar = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('KODE_PARAM')->first();
    $cek_simponi = $cekbayar->count;
    
    $cekbayar2 = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)->where('KODE_PARAM', '')->first();
    $cek_simponi2 = $cekbayar2->count;
    
    $cekbayar3 = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)->where('KODE_PARAM', '-')->first();
    $cek_simponi3 = $cekbayar3->count;
    
    //echo $cek_simponi;
    
    ?>
    <div class='alert alert-info alert-dismissable' id="success-alert">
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

                                <th style="vertical-align: middle; text-align:center">Ringkasan Orders</th>
                                {{-- <td>

		   </td> --}}

                            </tr>
                            <tr>

                                <td>
                                    <table class="table table-responsive table-putih" style="margin-bottom: 0px;">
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
                                    </table>
                                </td>
                            </tr>

                            <tr class="header_kolom">

                                <th style="vertical-align: middle; text-align:center"> PERMINTAAN PENGUJIAN</th>
                            </tr>
                            <tr>

                                <td>
                                    <table class="table table-responsive table-putih" style="margin-bottom: 0px;">




                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label"><label>Nama
                                                    Kontak (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
                                            </td>

                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="20%" align="right" class="form-control-label"><label>Alamat
                                                    Kontak (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="15%" align="right" class="form-control-label"><label>No
                                                    Telepon / HP (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="15%" align="right" class="form-control-label"><label>Email
                                                    (*)</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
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



                                        @if ($type == 'perusahaan')
                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label"><label>Nama
                                                        Perusahaan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label">
                                                    <label>Alamat Perusahaan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label"><label>No
                                                        Telepon</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
                                                </td>
                                            </tr>
                                        @endif

                                    </table>
                                </td>

                            </tr>


                            <tr class="header_kolom">

                                <th style="vertical-align: middle; text-align:center">PENGUJIAN</th>
                            </tr>
                            <tr>

                                <td>
                                    <table class="table table-responsive table-putih" style="margin-bottom: 0px;">

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label">
                                                <label>Tanggal</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
                                            </td>

                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="15%" align="right" class="form-control-label"><label>Jenis
                                                    Pengajuan</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?></label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td width="15%" align="right" class="form-control-label"><label>Parameter
                                                    Uji</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;">
                                                    <?php $info = '';
                                                    foreach ($parameter_uji as $p) {
                                                        if ($pengajuan->tarif_baru == 'tidak') {
                                                            $param2 = explode('->', $p->kriteria_uji);
                                                        } else {
                                                            $param2 = explode('|', $p->kriteria_uji);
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
                                                        $info = $info . ', ' . $param;
                                                    }
                                                    echo substr($info, 2);
                                                    ?>
                                                </label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td colspan="3">
                                                <table id="example88" class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center; width:4%">No.</th>
                                                            <th style="text-align:center; width:20%">Ket. Sample</th>
                                                            <th style="text-align:center; width:20%">Labotarium</th>
                                                            <th style="text-align:center; width:25%">Parameter/Tarif </th>
                                                            <th style="text-align:center; width:20%">Catatan CS</th>
                                                            <th style="text-align:center; width:10%">Sub Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        $total = 0;
                                                        if (!empty($parameter_uji)) {
                                                            foreach ($parameter_uji as $n) {
                                                                if ($pengajuan->tarif_baru == 'tidak') {
                                                                    $param2 = explode('->', $n->kriteria_uji);
                                                                } else {
                                                                    $param2 = explode('|', $n->kriteria_uji);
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
                                                        
                                                                $lab = DB::table('tbl_laboratorium')->where('id_lab', $n->id_lab)->first();
                                                        
                                                                echo '<tr>';
                                                                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                                echo '<td style="vertical-align: middle;">' . $lab->nama_lab . '</td>';
                                                                echo '<td style="vertical-align: middle;">Kode:' . $n->KODE_PARAM . '<br>Param:' . $param . '<br>Harga:Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';
                                                                echo '<td style="vertical-align: middle;">' . $n->catatan_cs . '</td>';
                                                        
                                                                $total = $n->tarif_kriteria_uji;
                                                                echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
                                                                echo '</tr>';
                                                                $subtotal = $total + $subtotal;
                                                            }
                                                        }
                                                        
                                                        if ($type == 04) {
                                                            // $diskon = 25;
                                                            $diskon = 0;
                                                        } else {
                                                            $diskon = 0;
                                                        }
                                                        // $total = $subtotal- ($diskon/100*$subtotal);
                                                        $total = $subtotal;
                                                        
                                                        $rupiah = 'Rp ' . number_format($total, 0, ',', '.');
                                                        
                                                        ?>
                                                        <tr style="display:none">
                                                            <td colspan="4"><b>DISKON</b></td>
                                                            <td colspan="2" style="text-align: right;">
                                                                {{ $diskon }} %
                                                            </td>
                                                        </tr>
                                                        <tr style="display:none;">
                                                            <td colspan="4"><b>TOTAL BIAYA PENGUJIAN</b></td>
                                                            <td colspan="2" style="text-align: right;">
                                                                {{ $rupiah }}
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                                <div class="row" style="display:none">
                                                    <div class="col-lg-12">
                                                        <table id="example881" class="table table-bordered">
                                                            <tr>
                                                                <td><b>2. BIAYA SERTIFIKAT</b></td>
                                                                <td style="text-align: right;"><?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <table id="example882" class="table table-bordered">
                                                            <tr>
                                                                <?php
                                                                $totalall = $total + $bsert;
                                                                DB::table('tbl_uji_kalibrasi')
                                                                    ->where('id_pengajuan', $id_pengajuan)
                                                                    ->update(['total_bayar' => $total]);
                                                                ?>
                                                                <td><b>TOTAL BIAYA</b></td>
                                                                <td style="text-align: right;"><?php echo 'Rp ' . number_format($total, 0, ',', '.'); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>



                                                <button type="button" class="btn btn-success" id="modal-lihat-penawaran"
                                                    style="margin-left:10px; width: 200px;" data-toggle="modal"
                                                    data-target="#unduh-penawaran-modal">
                                                    <i class="fa fa-file-o"></i>
                                                    Lihat Penawaran
                                                </button>

                                                {{-- modal penawaran --}}
                                                <div class="modal fade" id="unduh-penawaran-modal" data-backdrop="static"
                                                    data-keyboard="false" tabindex="-1"
                                                    aria-labelledby="unduh-penawaran-label" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">
                                                                    Lihat Penawaran
                                                                </h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <select name="footnote_id"
                                                                            class="form-control select2 footnote" id="footnote-p">
                                                                            <option value="0" selected>
                                                                                -Pilih Footnote-
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Kembali</button>
                                                                <button type="button" class="btn btn-primary"
                                                                    id="print">Lihat
                                                                    Penawaran</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button class="btn btn-success" id="unduh_order_excel"
                                                    style="margin-left: 10px;"><i class="fa fa-download"></i> Unduh
                                                    Order</button>
                                            </td>

                                        </tr>




                                    </table>
                                </td>

                            </tr>
                        </form>
                        <tr>
                            <td>

                                @if (!empty($role_urutan))
                                    @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)
                                        @if ($type_bayar == '02')
                                            <div class="box-footer" style="height:30px; float:right;">
                                                <button type="button" class="btn btn-danger btn_rej"
                                                    style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i>
                                                    Reject</button>
                                                <button type="button" class="btn btn-success btn_appr"><i
                                                        class="fa fa-check"></i> Approve Kontrak</button>
                                            </div>
                                        @elseif($type_bayar == '06')
                                            @if ($oto->bayar == 1)
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove"></i> Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Lanjut Pengujian</button>
                                                </div>
                                            @else
                                                <div class="box-footer" style="height:30px; float:right;">
                                                    <button type="button" class="btn btn-danger btn_rej"
                                                        style="margin-left:390px;"><i
                                                            class="glyphicon glyphicon-remove"></i> Reject</button>
                                                    <button type="button" class="btn btn-success btn_appr"><i
                                                            class="fa fa-check"></i> Approve</button>
                                                </div>
                                            @endif
                                        @else
                                            @if ($oto->bayar == 1)
                                                @if ($lunas != 0)
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Reject</button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i> Sudah Membayar</button>
                                                    </div>
                                                @endif
                                            @else
                                                @if ($oto->upload == 1)
                                                        <div class="box-footer" style="height:30px; float:right;">
                                                                <button type="button" class="btn btn-danger btn_rej"
                                                                    style="margin-left:390px;"><i
                                                                        class="glyphicon glyphicon-remove"></i> Reject</button>
                                                            @if ($no_billing)
                                                                <button type="button" class="btn btn-success btn_appr"><i
                                                                        class="fa fa-check"></i> Approve</button>
                                                            @endif
                                                        </div>
                                                @else
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Reject</button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i> Approve</button>
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endif
                                @endif
                            </td>
                        </tr>
                    </table>
                    <form action="{{ url('/pengajuan/unduhOrderExcel') }}" method="POST" style="display : none;">
                        {{ csrf_field() }}
                        <input name="id_pengajuan" value="{{ @$id_pengajuan }}" />
                        <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
                    </form>
                </div>
            </div>


        </div>
        <!-- /.col-md-6 -->
        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">

                </div>
                <div class="card-body">

                    <table class="table table-reponsive">
                        <tr class="header_kolom">

                            <th style="vertical-align: middle; text-align:left"> HISTORY </th>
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
                            <td style='text-align:center;vertical-align:middle'>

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
                            <td style='text-align:center;vertical-align:left'>
                                <div style='text-align:center;vertical-align:left'>
                                    @if (Session::get('_WFTERIMA') > 0)
                                        <!-- <button type="button" class="btn btn-success pull-left" id="print" style="margin-left:10px;">Print Form</button> -->
                                    @endif


                                    @if (Session::get('_WLHU') > 0 && $oto->lhu == 1)
                                        <!-- <button type="button" class="btn btn-success pull-left" id="printlhu" style="margin-left:10px;">Print Hasil</button> -->
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
                        </tr>
                        <tr>
                            <td style='text-align:left;vertical-align:middle'>
                                @if ($type_bayar == '02')
                                    <button type="button" class="btn btn-success pull-left" id="status"
                                        style="margin-left:1px;" disabled>KONTRAKTUAL</button>
                                @else
                                    @if ($lunas == 0)
                                        @if ($oto->bayar == 1)
                                            @if ($bukti_bayar && $next_urutan == $role_urutan->urutan)
                                                <button type="button" class="btn btn-danger pull-left" id="bayar"
                                                    style="margin-left:10px;">TERIMA BAYAR</button>
                                            @else
                                                <button type="button" class="btn btn-danger pull-left" id="bayar"
                                                    style="margin-left:10px;" disabled>TERIMA BAYAR</button>
                                            @endif
                                        @else
                                            <button type="button" class="btn btn-danger pull-left"
                                                style="margin-left:10px;" id="status" disabled>BELUM BAYAR</button>
                                        @endif
                                    @else
                                        <button type="button" class="btn btn-success pull-left" id="status"
                                            style="margin-left:10px;" disabled>PEMBAYARAN LUNAS</button>

                                    @endif
                                @endif

                            </td>
                        </tr>
                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left">NTPN/NTB</th>
                        </tr>
                        <tr>
                            <td style='text-align:left;vertical-align:middle'>
                                <?php
                                echo 'NTPN :' . $ntpn;
                                echo '<br>';
                                echo 'NTB :' . $ntb;
                                ?>
                            </td>
                        </tr>
                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left">E-BILLING</th>
                        </tr>

                        <tr>
                            <td style='text-align:left;vertical-align:middle'>


                                <?php //.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
      //$no_billing
      //echo $file_billing;
      if ($type_bayar == '02') {
          if ($no_billing != null || $no_billing != '') {
              echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:0px;">UPDATE E-Billing </button>';
          } else {
              echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:0px;">UPLOAD E-Billing </button>';
          }
          
            if($jns_tarif != 'blu'){
                if ($cek_simponi == 0 && $cek_simponi2 == 0 && $cek_simponi3 == 0) {
                    echo '<button type="button" class="btn btn-success pull-left" id="upload2b" name="upload2b" style="margin-left:0px;" >SIMPONI</button>';
                } else {
                    echo '<button type="button" class="btn btn-success pull-left" id="upload2c" name="upload2b" style="margin-left:0px;" >CEK KODE SIMPONI</button>';
                }
            }

          if ($file_billing && $jenis_billing == 'manual') {
              $download = '';
              $download = URL('BA/' . $file_billing);
              $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_billing . ' </a>';
              echo 'File Upload Manual:' . $link;
          } else {
              if ($no_billing > 0) {
                  $billing2 = URL('billing/' . $id_pengajuan . '/' . $no_billing);
                  $link2 = '<a href="' . $billing2 . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $no_billing . ' </a>';
                  echo '<button type="button" class="btn btn-primary pull-left" id="upload2d" name="upload2d" style="margin-left:0px;" >CEK SIMPONI</button>';
                  echo 'File Generate:' . $link2;
              }
          }
      } elseif ($type_bayar == '06') {
      } else {
          if ($file_billing || $lunas == 1) {
              //echo $next_urutan;
              // if($jns_pengujian == 'Pengujian'){
              if ($next_urutan == 4) {
                  echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPDATE E-Billing </button>';
              }
              
                if($jns_tarif != 'blu'){
                    if ($oto->upload == 1) {
                        if ($cek_simponi == 0 && $cek_simponi2 == 0 && $cek_simponi3 == 0) {
                            echo '<button type="button" class="btn btn-success pull-left" id="upload2b" name="upload2b" style="margin-left:0px;" >SIMPONI</button>';
                        } else {
                            echo '<button type="button" class="btn btn-success pull-left" id="upload2c" name="upload2b" style="margin-left:0px;" >CEK KODE SIMPONI</button>';
                        }
                        echo '</br>';
                        echo '</br>';
                    }
                }
              // }else{
              // 	if($next_urutan == 5){
              // 		echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPDATE E-Billing </button>';
              // 		echo "</br>";
              // 		echo "</br>";
              // 	}
              // }
          } else {
              if ($oto->upload == 1) {
                  if ($no_billing != null || $no_billing != '') {
                      echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:0px;">UPDATE E-Billing </button>';
                  } else {
                      echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:0px;">UPLOAD E-Billing </button>';
                  }
                  
                    if($jns_tarif != 'blu'){
                        if ($cek_simponi == 0 && $cek_simponi2 == 0 && $cek_simponi3 == 0) {
                            echo '<button type="button" class="btn btn-success pull-left" id="upload2b" name="upload2b" style="margin-left:0px;" >SIMPONI</button>';
                        } else {
                            echo '<button type="button" class="btn btn-success pull-left" id="upload2c" name="upload2b" style="margin-left:0px;" >CEK KODE SIMPONI</button>';
                        }                
                    }
              }
          }

          if ($file_billing && $jenis_billing == 'manual') {
              $download = '';
              $download = URL('BA/' . $file_billing);
              $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_billing . ' </a>';
              echo 'File Upload Manual:' . $link;
          } else {
              if ($no_billing > 0) {
                  $billing2 = URL('billing/' . $id_pengajuan . '/' . $no_billing);
                  $link2 = '<a href="' . $billing2 . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $no_billing . ' </a>';
                  echo '<button type="button" class="btn btn-primary pull-left" id="upload2d" name="upload2d" style="margin-left:0px;" >CEK SIMPONI</button>';
                  echo 'File Generate:' . $link2;
              }
          }
      } ?>

                            </td>
                        </tr>

                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left"> BUKTI BAYAR</th>
                        </tr>

                        <tr>
                            <td style='text-align:left;vertical-align:middle'>

                                <?php //.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
      //$no_billing
      if ($bukti_bayar) {
          $download = '';
          $download = URL('BB/' . $bukti_bayar2);
          $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $bukti_bayar2 . ' </a>';
          //$no_billing
          echo 'Bukti Bayar :' . $link;
      } else {
          //if ($oto->upload == 1){
          echo 'BELUM BAYAR';
      }
    //}
    //if($no_billing){

    //echo "<br>No LHU : ".$no_billing;
    //}
    ?>

                            </td>
                        </tr>
                        <tr>
                            <td style='text-align:center;vertical-align:middle'>
                                <?php if (!empty($users)) {
      } ?>
                            </td>
                        </tr>
                    </table>

                </div>

            </div>



            <div>


            </div>


            <div class="modal fade" role="dialog" id="confirm_del">
                <div class="modal-dialog" style="width:400px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                            <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                            <h4 class="modal-title"><strong>Print LHu</strong></h4>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Jenis Tampilan :</label><span
                                        class="label label-danger pull-right layanan_uji_error"></span><br>
                                    <div class="radio-inline">
                                        <label>
                                            <input type="radio" name="opsiLayanan" id="opsi1" value="1"
                                                checked="checked">
                                            Satu Lembar
                                        </label>
                                    </div>
                                    <div class="radio-inline">
                                        <label>
                                            <input type="radio" name="opsiLayanan" id="opsi2" value="2">
                                            Berdasarkan Kode Sample<br>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="hidden" name="id_pengajuan" id="id_pengajuan"
                                        value="{{ @$id_pengajuan }}">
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
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-warning printlhu">Proses Print</button>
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

            <div class="modal fade" role="dialog" id="upload_bayar2">
                <div class="modal-dialog" style="width:800px">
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
                                            <input type="hidden" name="id_pengajuan" value ="{{ @$id_pengajuan }}"
                                                class="form-control">
                                            <label id="text_simponi">Nomor E-Billing akan tergenerate otomatis dari
                                                SIMPONI</label>

                                        </div>

                                        <div class="form-group">
                                            <button class="btn btn-success upload-image" type="submit">Generate</button>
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
            <div class="modal fade" role="dialog" id="upload_bayar">
                <div class="modal-dialog" style="width:800px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form method="post" id="upload_form" enctype="multipart/form-data">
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

                                            <input type="hidden" name="id_pengajuan" value ="{{ @$id_pengajuan }}"
                                                class="form-control">
                                            <label>Kode E-Billing:</label>
                                            <input type="text" name="no_billing" id="no_billing" class="form-control"
                                                maxlength="15"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            <label>File E-Billing : (Max : 2 mb) (*Format File :
                                                jpeg,png,pdf,jpg,gif,svg)</label>
                                            <input type="file" name="gambar" id="gambar" class="form-control"
                                                accept=".pdf, .png, .jpg, .jpeg, .gif, .svg">

                                        </div>

                                        <div class="form-group">
                                            <button class="btn btn-success upload-image" type="submit">Upload</button>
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
            <script type="text/javascript">
                $(function() {
                    $('#example88').dataTable({});
                });
                $("#unduh_order_excel").click(function() {
                    $("#tbn_unduh_order").click();
                    return false;
                });
                $('#bayar').click(function() {
                    $('#confirm_bayar').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#confirm_bayar').modal('show');

                    $('.bayar').click(function() {
                        var url = "{{ URL('pengajuan/upd_bayar') }}";
                        var id_pengajuan = "{{ @$id_pengajuan }}";
                        var metode_bayar = document.getElementById("metode_bayar").value;

                        var lunas = 1;
                        $.ajax({
                            data: {
                                id_pengajuan: id_pengajuan,
                                lunas: lunas,
                                metode_bayar: metode_bayar,
                                _token: "{{ csrf_token() }}"
                            },
                            url: url,
                            type: "POST",
                            success: function(response) {
                                $('#confirm_bayar').modal('hide');
                                var status = 'diterima';

                                $("#id_text").html('<b>Success,</b> Pembayaran untuk pengajuan no ' +
                                    id_pengajuan + ' telah ' + status);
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

                });

                $('#upload2').click(function() {
                    $('#upload_bayar').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#upload_bayar').modal('show');
                    $('#upload_form').on('submit', function(event) {
                        event.preventDefault();
                        var bill = $('#no_billing').val();
                        var id_pengajuan = "{{ @$id_pengajuan }}";
                        var lk = "{{ URL('DataPengajuan/view') }}/" + id_pengajuan;
                        var file = $('#gambar2').val();
                        if (bill == '') {
                            alert('Isi nomor Billing');
                            return false
                        }
                        if (file == '') {
                            alert('File Tidak Boleh Kosong');
                            return false
                        }
                        var dt = $("#upload_form").serialize();
                        var formData = new FormData();
                        formData.append('id_pengajuan', id_pengajuan);
                        formData.append('gambar', document.querySelector('#gambar').files[0]);
                        $.ajax({
                            url: "{{ route('Upload.store') }}",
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

                $('#upload').click(function() {
                    var id_pengajuan = "{{ @$id_pengajuan }}";
                    $('#no_berita_acara').val(id_pengajuan);
                    $('#uploadfrm').modal('show');
                });

                $('.del_sample').click(function() {
                    alert('Delete kode Sample');
                    return false;

                });

                $('#print').click(function() {
                    var akses = "{{ $akses }}";
                    var id_pengajuan = "{{ @$id_pengajuan }}";
                    var footnote_id = $('#footnote-p').val();
                    var form = '';
                    var url = `{{ URL('form5/penerimaan') }}/${id_pengajuan}?footnoteId=${footnote_id}`;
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
                            var id_pengajuan = "{{ @$id_pengajuan }}";
                            var url = "{{ URL('frm/hasil_uji2') }}/" + id_pengajuan + "/" + kodesample;
                            window.open(url, '_blank');
                        } else {
                            var id_pengajuan = "{{ @$id_pengajuan }}";
                            var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                            window.open(url, '_blank');

                        }


                    });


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

                    var no_billing = <?= $no_billing ?>;
                    var total_bayar = <?= $total_bayar ?>;
                    var total_e_billing = <?= $total_e_billing ?>;
                    var jenis = '<?= $jenis_billing ?>';
                    var upload = <?= $oto->upload ?>;
                    var type_bayar = '<?= $type_bayar ?>';
                    $('.next_approver_error').text('');
                    if (upload == 1) {
                        if (type_bayar == '01') {
                            if (jenis == 'simponi') {
                                if (total_bayar == total_e_billing) {
                                    $('#confirm_appr').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                    $('#confirm_appr').modal('show');
                                } else {
                                    alert('Silahkan Generate Ulang Simponi');
                                    $('#confirm_appr').modal('hide');
                                    return false
                                }
                            } else if (jenis == 'manual') {
                                if (no_billing != '') {
                                    $('#confirm_appr').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                    $('#confirm_appr').modal('show');
                                } else {
                                    alert('Silahkan Update Billing');
                                    $('#confirm_appr').modal('hide');
                                    return false
                                }
                            } else {
                                if (no_billing != '' && total_bayar == total_e_billing) {
                                    $('#confirm_appr').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                    $('#confirm_appr').modal('show');
                                } else {
                                    alert('No. Billing Belum Diisi / Total Bayar Tidak Sama ');
                                    alert('Silahkan Update No. Billing atau Generate Simponi Kembali');
                                    $('#confirm_appr').modal('hide');
                                    return false
                                }
                            }
                        } else {
                            $('#confirm_appr').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                            $('#confirm_appr').modal('show');
                        }
                    } else {
                        $('#confirm_appr').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                        $('#confirm_appr').modal('show');
                    }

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

                var isSubmittingSimponi = false;
                $('#upload2b').click(function() {
                    // alert('demo1');
                    $('#upload_bayar2').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#upload_bayar2').modal('show');
                    // Re-bind submit handler setiap kali modal dibuka, pastikan hanya 1 handler
                    $('#upload_form2').off('submit').on('submit', function(event) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        if (isSubmittingSimponi) return false;
                        isSubmittingSimponi = true;
                        $('.upload-image').text('Loading...');
                        $('.upload-image').attr('disabled', 'disabled');
                        var bill = $('#no_billing').val();
                        var id_pengajuan = "{{ @$id_pengajuan }}";
                        var lk = "{{ URL('DataPengajuan/view') }}/" + id_pengajuan;
                        var file = $('#gambar2').val();

                        var dt = $("#upload_form2").serialize();
                        var formData = new FormData();
                        formData.append('id_pengajuan', id_pengajuan);
                        formData.append('gambar', document.querySelector('#gambar').files[0]);

                        $.ajax({
                            url: "{{ route('Upload.simponi') }}",
                            method: "POST",
                            data: new FormData(this),
                            dataType: 'JSON',
                            contentType: false,
                            cache: false,
                            processData: false,
                            success: function(data) {
                                isSubmittingSimponi = false;
                                window.location = lk;
                            },
                            error: function(XMLHttpRequest) {
                                isSubmittingSimponi = false;
                                $('.upload-image').text('Generate');
                                $('.upload-image').attr('disabled', false);
                                alert('Gagal Generate')
                            }
                        });
                        return false;
                    });
                });

                $('#upload2d').click(function() {
                    // alert('demo1');
                    $('#upload_bayar2').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#upload_bayar2').modal('show');
                    $('.upload-image').text('Cek');
                    $('#text_simponi').text('Silakan Klik Tombol Cek');
                    $('#upload_form2').off('submit').on('submit', function(event) {
                        event.preventDefault();
                        var bill = $('#no_billing').val();
                        var id_pengajuan = "{{ @$id_pengajuan }}";
                        var lk = "{{ URL('DataPengajuan5/view') }}/" + id_pengajuan;
                        var file = $('#gambar2').val();

                        var dt = $("#upload_form2").serialize();
                        var formData = new FormData();
                        formData.append('id_pengajuan', id_pengajuan);
                        formData.append('gambar', document.querySelector('#gambar').files[0]);
                        $.ajax({
                            url: "{{ route('Cek.simponi') }}",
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
                            $('#confirm_rej').modal('hide');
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
