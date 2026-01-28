@extends('layouts/app')
@section('title', 'Kalibrasi')
@section('judul_utama', 'Kalibrasi')
@section('judul_sub', 'Kalibrasi')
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
    $jml_sample = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    $type_bayar = !empty($pengajuan->type_bayar) ? (int) $pengajuan->type_bayar : 0;
    $sbayar = !empty($oto->sbayar) ? $oto->sbayar : 0;
    $survey = !empty($oto->survey) ? $oto->survey : 0;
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

                                    <h4 class="text-center text_warning">Terima Sebesar untuk pembayaran</strong> pengajuan
                                        ini ?</h4>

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
                            <input type="file" name="gambar" id="gambar" accept=".jpeg, .png, .pdf, .jpg">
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
                                    if((int)$pengajuan->next_urutan >= 3 &&  (int)$pengajuan->next_urutan <= 6){
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.' checked disabled><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
									}else{
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
									}
                                }
                            } elseif ($next_approver->count() == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label >' . $n->name . '</label><br>';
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
    $spm = !empty($pengajuan->spm) ? $pengajuan->spm : 0;
    $id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
    $nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
    $alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
    $hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
    $email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
    $company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
    $alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
    $phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
    $tgl_pengujian = !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
    $no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '0';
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
    
    $updated_at = date('d-M-y H:i', strtotime($pengajuan->updated_at));
    $role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
    
    $inbox = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
    
    $file_billing = !empty($pengajuan->file_billing) ? $pengajuan->file_billing : 0;
    
    $next = DB::table('tbl_approval')
        ->select(DB::raw('min(urutan) as urutan'))
        ->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])
        ->where('id_satker', $id_satker)
        ->orderBy('urutan', 'ASC')
        ->first();
    
    $jml_next = !empty($next->urutan) ? $next->urutan : 0;
    $type = !empty($pengajuan->type) ? $pengajuan->type : '';
    $isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
    $no_billing = !empty($pengajuan->no_billing) ? $pengajuan->no_billing : 0;
    $bukti_bayar = !empty($pengajuan->bukti_bayar) ? (int) $pengajuan->bukti_bayar : 0;
    $bukti_bayar2 = !empty($pengajuan->bukti_bayar) ? $pengajuan->bukti_bayar : 0;
    $file_lhu = !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
    $file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
    $file_lhu_adendum = !empty($pengajuan->file_lhu_adendum) ? $pengajuan->file_lhu_adendum : 0;
    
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

                                <th style="vertical-align: middle; text-align:center">Ringkasan Order</th>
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

                                <th style="vertical-align: middle; text-align:center"> PERMINTAAN KALIBRASI</th>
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
                                                    <label>Alamat Perusahaan</label>
                                                </td>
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
                                <th style="vertical-align: middle; text-align:center">KALIBRASI</th>
                            </tr>

                            <tr>
                                <td>
                                    <table class="table table-responsive table-putih" style="margin-bottom: 0px;">

                                        <tr style="vertical-align:middle;">
                                            <td width="25%" align="right" class="form-control-label">
                                                <label>Tanggal</label>
                                            </td>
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

                                        @if (!empty($pengajuan->tempat_kalibrasi))
                                            <tr style="vertical-align:middle;">
                                                <td width="15%" align="right" class="form-control-label">
                                                    <label>
                                                        Tempat Kalibrasi
                                                    </label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td class="form-control-label">
                                                    <label
                                                        style="color:#3A3838; font-weight:500;">{{ $pengajuan->tempat_kalibrasi }}</label>
                                                </td>
                                            </tr>
                                        @endif

                                        <tr style="vertical-align:middle;">
                                            <td width="15%" align="right" class="form-control-label"><label>Parameter
                                                    Uji</label> </td>
                                            <td width="2%" class="form-control-label"><label> :</label></td>
                                            <td class="form-control-label">
                                                <label style="color:#3A3838; font-weight:500;">
                                                    <ol>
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
                                                        
                                                            $info .= '<li>' . $param . '</li>';
                                                        }
                                                        
                                                        echo $info;
                                                        ?>
                                                    </ol>
                                                </label>
                                            </td>
                                        </tr>

                                        <tr style="vertical-align:middle;">
                                            <td colspan="3">
                                                <table id="example88" class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center; width:4%">No.</th>
                                                            <th style="text-align:center; width:20%">Ket. Alat</th>
                                                            <th style="text-align:center; width:20%">Parameter Kalibrasi
                                                            </th>
                                                            <th style="text-align:center; width:20%">Tarif</th>
                                                            <th style="text-align:center; width:10%">Sub Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        $total = 0;
                                                        if (!empty($parameter_uji)) {
                                                            foreach ($parameter_uji as $n) {
                                                                if ($n->jenis == 0) {
                                                                    $info = '<button type="button" id="info" class="btn btn-primary pull-left btn_edit_param2">Parameter Uji</i></button>';
                                                                } elseif ($n->jenis == 1) {
                                                                    $info = '<button type="button" id="info" class="btn btn-success pull-left btn_edit_param2">Alat</i></button>';
                                                                } else {
                                                                    $info = '<button type="button" id="info" class="btn btn-warning pull-left btn_edit_param2">Orang</i></button>';
                                                                }
                                                                echo '<tr>';
                                                                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                                echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '<br>' . $info . '</td>';
                                                                echo '<td style="vertical-align: middle;">Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';
                                                        
                                                                $total = $n->tarif_kriteria_uji;
                                                                echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
                                                                echo '</tr>';
                                                                $subtotal = $total + $subtotal;
                                                                $diskonAll = isset($n->diskon_all) ? $n->diskon_all : 0;
                                                            }
                                                        }
                                                        
                                                        if ($type == 04) {
                                                            // $diskon = 25;
                                                            $diskon = 0;
                                                        } else {
                                                            $diskon = 0;
                                                        }
                                                        $diskon = !is_null($diskonAll) ? $diskonAll : $diskon;
                                                        $total = $subtotal - ($diskon / 100) * $subtotal;
                                                        
                                                        $rupiah = 'Rp ' . number_format($total, 0, ',', '.');
                                                        
                                                        ?>
                                                        <tr style="display:none">
                                                            <td colspan="4"><b>DISKON</b></td>
                                                            <td>
                                                                {{ $diskon }} %
                                                            </td>
                                                        </tr>
                                                        <tr style="display:none;">
                                                            <td colspan="4"><b>TOTAL BIAYA KALIBRASI</b></td>
                                                            <td>
                                                                {{ $rupiah }}
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                                <div class="row" style="display:none;">
                                                    <div class="col-lg-12">
                                                        <table id="example88" class="table table-bordered">
                                                            <tr>
                                                                <td><b>2. BIAYA SERTIFIKAT</b></td>
                                                                <td style="text-align: right;"><?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?></td>
                                                            </tr>
                                                            <?php
                                                            $ppc = 0;
                                                            $totalall = $total + $bsert + $ppc;
                                                            DB::table('tbl_uji_kalibrasi')
                                                                ->where('id_pengajuan', $id_pengajuan)
                                                                ->update(['total_bayar' => $total]);
                                                            
                                                            ?>

                                                            <tr style="display: none;">
                                                                <td><b>3. JUMLAH PETUGAS/HARI</b></td>
                                                                <td style="text-align: right;">
                                                                    <?php echo $pengajuan->qty_ppc; ?>*<?php echo $pengajuan->jml_hari; ?> * Rp.530.000 =
                                                                    <?php echo 'Rp ' . number_format($ppc, 0, ',', '.'); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <table id="example88" class="table table-bordered">
                                                            <tr>

                                                                <td><b>TOTAL BIAYA</b></td>
                                                                <td style="text-align: right;"><?php echo 'Rp ' . number_format($total, 0, ',', '.'); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>


                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table id="example88" class="table table-bordered">
                                                            <tr>
                                                                <td><b>SPM (Hari Kerja)</b></td>
                                                                <td style="text-align: right;"><?php echo $spm . ' Hari Kerja'; ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table id="example88" class="table table-bordered">
                                                            <tr>
                                                                <td><button type="button" class="btn btn-success"
                                                                        id="print"
                                                                        style="margin-left:10px; width: 175px;"><i
                                                                            class="fa fa-file-o"></i> Lihat
                                                                        Penawaran</button></td>
                                                                <td><button class="btn btn-success" id="unduh_order_excel"
                                                                        style="margin-left: 10px;"><i
                                                                            class="fa fa-download"></i> Unduh
                                                                        Order</button></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>


                                            </td>

                                        </tr>




                                    </table>
                                </td>

                            </tr>
                        </form>
                        <tr>
                            <td>
                                @if ($isi_survey == 0 && $survey == 1)
                                    @if ($survey_balai->survey != null)
                                        <a href="{{ $survey_balai->survey }}" target="_blank" class="btn btn-primary"
                                            rel="noopener noreferrer">Survey Balai</a>
                                    @endif
                                    <button type="button" class="btn btn-danger" id="btn_survey"
                                        style="margin-left:10px;">Isi Survey</button>
                                @else
                                    @if (!empty($role_urutan))
                                        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

                                            @if ($pengajuan->type_bayar == '02')

                                                @if ($next_urutan == 15)
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:370px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Cancel </button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i>Permohonan Selesai</button>

                                                    </div>
                                                @else
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:370px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Cancel </button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i>Persetujuan Kontrak</button>

                                                    </div>
                                                @endif
                                            @elseif($type_bayar == '06')
                                                @if ($sbayar == 1)
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Cancel </button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i>Tidak Ada Pembayaran</button>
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
                                                @if ($sbayar == 1)
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Cancel </button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i>Sudah Membayar</button>

                                                    </div>
                                                @elseif($next_urutan > 12)
                                                    @if ($survey_balai->survey != null)
                                                        <a href="{{ $survey_balai->survey }}" target="_blank"
                                                            class="btn btn-primary" rel="noopener noreferrer">Survey
                                                            Balai</a>
                                                    @endif
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i> Permohonan Selesai</button>

                                                    </div>
                                                @elseif($next_urutan <= 2)
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:370px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Cancel
                                                            Order</button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i> Request Billing</button>
                                                    </div>
                                                @else
                                                    <div class="box-footer" style="height:30px; float:right;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:370px;"><i
                                                                class="glyphicon glyphicon-remove"></i> Reject</button>
                                                        <button type="button" class="btn btn-success btn_appr"><i
                                                                class="fa fa-check"></i> Request Billing</button>
                                                    </div>
                                                @endif

                                            @endif


                                        @endif

                                    @endif
                                @endif


                            </td>
                        </tr>
                    </table>
                    <form action="{{ url('/kalibrasi/unduhOrderExcel') }}" method="POST" style="display : none;">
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
                <div class="card-body">

                    <table class="table table-reponsive">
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
                                        @if (Session::get('_WBAYAR') > 0 && $oto->bayar == 1)
                                            @if ($bukti_bayar)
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
                            <th style="vertical-align: middle; text-align:left">BUKTI BAYAR</th>
                        </tr>

                        <tr>
                            <td style='text-align:left;vertical-align:middle'>

                                <?php //.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
                                //$no_billing
                                if ($bukti_bayar) {
                                    if ($next_urutan < 5 && $next_urutan > 0) {
                                        echo '<p><button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">Update BUKTI BAYAR </button></p>';
                                
                                        echo '<br>';
                                        echo '<br>';
                                    }
                                    $download = '';
                                    $download = URL('BB/' . $bukti_bayar2);
                                    $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $bukti_bayar2 . ' </a>';
                                    //$no_billing
                                    echo '<p>Bukti Bayar :' . $link . '</p>';
                                } else {
                                    if ($type_bayar == '06') {
                                    } elseif ($type_bayar == '02') {
                                        if ($no_billing) {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPLOAD BUKTI BAYAR </button>';
                                        }
                                    } elseif ($type_bayar == '01') {
                                        if ($next_urutan == 5) {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPLOAD BUKTI BAYAR </button>';
                                        }
                                    } else {
                                        echo 'UPLOAD BUKTI BAYAR';
                                    }
                                } ?>
                            </td>
                        </tr>
                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left">E-BILLING</th>
                        </tr>

                        <tr>
                            <td style='text-align:left;vertical-align:middle'>
                                <?php
                                if ($file_billing) {
                                    if ($next_urutan == 4) {
                                        echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPDATE E-Billing </button>';
                                        echo '</br>';
                                        echo '</br>';
                                    }
                                    $download = '';
                                    $download = URL('BA/' . $file_billing);
                                    $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_billing . ' </a>';
                                    echo 'File :' . $link;
                                }
                                $LB = URL('cetak/barcode/' . $id_pengajuan);
                                $kode = base64_encode($id_pengajuan);
                                $url = URL('tracking/' . $kode);
                                ?>
                            </td>
                        </tr>
                        <tr class="header_kolom">
                            <th style="vertical-align: middle; text-align:left">QRCODE Tracking</th>
                        </tr>
                        <tr>
                            <td style='text-align:left;vertical-align:middle'>
                                <a href="{{ $LB }}" target="_blank"><i class="icon-download-alt"><img
                                            height="120" width="120"
                                            src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url, 'QRCODE') }}"
                                            alt="barcode" /></a>
                            </td>
                        </tr>
                        @if ($status == 4)
                            <tr class="header_kolom">
                                <th style="vertical-align: middle; text-align:left">DOWNLOAD HASIL KALIBRASI</th>
                            </tr>
                            <tr>
                                <td style='text-align:left;vertical-align:middle'>

                                    <?php
                                    //.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
                                    //$no_billing
                                    if ($file_lhu2) {
                                        // $download = '';
                                        // $download = URL('LHU/' . $file_lhu2.'.pdf');
                                        // if($file_lhu2 == 'TTE'){
                                        $data_sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $id_pengajuan)->get();
                                        if ($data_sample) {
                                            foreach ($data_sample as $rows) {
                                                if ($rows->status_tte_kanan > 0) {
                                                    $file = URL('/LHU/sign/' . $rows->lhu_tte);
                                                    $link = '<a href="' . $file . '" target="_blank" download><i class="icon-download-alt"> </i> ' . $rows->kode_sample . ' </a>';
                                                    //$no_billing
                                                    echo 'File LHU TTE :' . $link . '<br>';
                                                } else {
                                                    if ($file_lhu2 == 'TTE') {
                                                        echo '<i>File LHU sudah terkirim dan akan dilakukan TTE</i><br>';
                                                    } else {
                                                    }
                                                }
                                            }
                                        } else {
                                            // echo "File LHU : Belum Di Tanda Tangan";
                                        }
                                        // }else{
                                        // $download = '';
                                        // $download = URL('LHU/' . $file_lhu2.'.pdf');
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
                                            echo '<p class="text-break">File LHU :' . $link . '</p></br>';
                                        }
                                        // }
                                    }
                                    
                                    // if($file_lhu){
                                    // 	$download = '';
                                    // 	$download = URL('LHU/'.$file_lhu2);
                                    // 	$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_lhu2.' </a>' ;
                                    // 	//$no_billing
                                    // 	echo "File LHU :" .$link;
                                    // }
                                    if ($file_lhu_adendum) {
                                        $download_adendum = URL('LHU/' . $file_lhu_adendum);
                                        $link_adendum = '<br><a href="' . $download_adendum . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_lhu_adendum . ' </a>';
                                        echo 'File HASIL ADDENDUM :' . $link_adendum;
                                    }
                                    
                                    //if($no_billing){
                                    
                                    //echo "<br>No LHU : ".$no_billing;
                                    //}
                                    
                                    ?>

                                </td>
                            </tr>
                        @endif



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
                                        <!-- <div class="form-group">
              <label>NTPN </label>
              <input type="text" name="ntpn" id="gambar" class="form-control" required>
              </div> -->
                                        <div class="form-group">

                                            <input type="hidden" name="id_pengajuan" value ="{{ @$id_pengajuan }}"
                                                class="form-control">
                                            <label>File Bayar : (Max : 2 mb) (*Format File :
                                                jpeg,png,pdf,jpg,gif,svg)</label>
                                            <input type="file" name="gambar" id="gambar" class="form-control"
                                                accept=".jpeg, .png, .pdf, .jpg, .gif, .svg">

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
            <script>
                $("#unduh_order_excel").click(function() {
                    //alert('dev');
                    $("#tbn_unduh_order").click();
                    return false;
                });
                $('#btn_survey').click(function() {
                    ///alert('isi survey');
                    var id_pengajuan = "{{ @$id_pengajuan }}";
                    var url = "{{ URL('isisurvey') }}/3/" + id_pengajuan;
                    window.location.href = url;
                });
                $('#upload2').click(function() {
                    $('#upload_bayar').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#upload_bayar').modal('show');
                    $('#upload_form').on('submit', function(event) {
                        event.preventDefault();
                        $('.upload-image').text('Loading...');
                        var id_pengajuan = "{{ @$id_pengajuan }}";
                        var lk = "{{ URL('DataPengajuan3/view') }}/" + id_pengajuan;
                        var file = $('#gambar').val();
                        var ntpn = $('#ntpn').val();
                        //var dt = $("#upload_form").serialize();
                        var formData = new FormData();
                        formData.append('id_pengajuan', id_pengajuan);
                        formData.append('ntpn', ntpn);
                        formData.append('gambar', document.querySelector('#gambar').files[0]);
                        $.ajax({
                            url: "{{ route('Upload.store3') }}",
                            method: "POST",
                            data: new FormData(this),
                            dataType: 'JSON',
                            contentType: false,
                            cache: false,
                            processData: false,
                            success: function(data) {
                                // window.location = lk;
                                $('#upload_bayar').modal('hide');
                                $("#id_text").html(data.message);
                                $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                    $("#success-alert").alert('close');
                                    location.reload();
                                });
                            }
                        })
                    });
                });

                $('#upload').click(function() {
                    var id_pengajuan = "{{ @$id_pengajuan }}";
                    $('#no_berita_acara').val(id_pengajuan);
                    $('#uploadfrm').modal('show');
                });

                $('#print').click(function() {
                    var akses = "{{ $akses }}";
                    var id_pengajuan = "{{ @$id_pengajuan }}";
                    var form = '';
                    var url = "{{ URL('form5/penerimaan') }}/" + id_pengajuan;
                    //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                    window.open(url, '_blank');
                });


                $("#success-alert").hide();
                $('.btn_appr').click(function() {

                    var urutan = <?php echo $next_urutan; ?>;
                    var type_bayar = <?php echo $type_bayar; ?>;
                    var bukti_bayar = <?php echo $bukti_bayar; ?>;

                    if (type_bayar == '6' || type_bayar == '2') {
                        $('#confirm_appr').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                        $('.next_approver_error').text('');
                        $("#confirm_appr").modal('show');
                    } else {
                        if (urutan > 3 && urutan < 15 && bukti_bayar == 0) {
                            alert('Upload Bukti bayar dahulu');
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
                    }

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
            </script>
        @endsection
