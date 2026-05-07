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
            padding: 5px;
        }
    </style>
    <?php
    $jml_sample = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>
    <div class="modal fade" role="dialog" id="modalcetak">
        <div class="modal-dialog" style="width:300px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Cetak Barcode Kode Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="id_sample" name="id_sample">
                    <label>Pilih Jumlah</label>
                    <select name="jml" id="jml" class="form-control">

                        <option id="1" value="1">1</option>
                        <option id="2" value="2">2</option>
                        <option id="3" value="3">3</option>
                        <option id="4" value="4">4</option>
                        <option id="5" value="5">5</option>
                        <option id="6" value="6">6</option>
                        <option id="7" value="7">7</option>
                        <option id="8" value="8">8</option>
                        <option id="9" value="9">9</option>
                        <option id="10" value="10">10</option>
                        <option id="11" value="1">12</option>
                        <option id="12" value="12">12</option>
                        <option id="13" value="13">13</option>
                        <option id="14" value="14">14</option>
                        <option id="15" value="13">15</option>
                    </select>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning cetkkode2" id="cetakkode2">Cetak</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" role="dialog" id="modallab">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Laboratorium</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <label>Pilih Kode Alat</label>
                    <select name="id_sample" id="id_sample" class="form-control">
                        @if (!empty($sample2))
                            <option selected value="0">-- Pilih Alat --</option>
                            @foreach ($sample2 as $sp)
                                <option id="{{ $sp->id_sample }}" value="{{ $sp->id_sample }}">{{ $sp->nama_bahan }} |
                                    {{ $sp->ket_sample }}</option>
                            @endforeach
                        @endif
                    </select>

                    <label>Pilih Laboratorium</label>
                    <select name="id_lab" id="id_lab" class="form-control">
                        @if (!empty($lab))
                            <option selected value="0">-- Pilih Laboratorium --</option>
                            @foreach ($lab as $lab)
                                <option id="{{ $lab->id_lab }}" value="{{ $lab->id_lab }}">{{ $lab->nama_lab }}</option>
                            @endforeach
                        @endif
                    </select>

                    <label>Nomor Kalibrasi</label>
                    <input type="text" id="kl_nomor" name="kl_nomor" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_lab" id="tbh_lab">Submit</button>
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
    <div class="modal fade" role="dialog" id="modalspm">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Standar Pelayanan Minimal (SPM)</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <input type="number" name="jml_spm" id="jml_spm" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_spm" id="tbh_spm">Update</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

    <div class="modal fade" role="dialog" id="modalsert">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tentukan Biaya Sertifikat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <label>Biaya Sertifikat</label>
                    <input type="number" name="bsert" id="bsert" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_sert" id="tbh_sert">Update</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>

    <div class="modal fade" role="dialog" id="modalppc">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tentukan Jumlah Petugas</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">

                    <label>Jumlah Petugas</label>
                    <input type="number" name="qty_ppc" id="qty_ppc" class="form-control">
                    <label>Jumlah Hari</label>
                    <input type="number" name="jml_hari" id="jml_hari" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_ppc" id="tbh_ppc">Update</button>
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
                    <label>Jadwal Berangkat</label>
                    <input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
                    <label>Jadwal Pulang</label>
                    <input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" role="dialog" id="modalnamattd">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tentukan Nama Penandatangan Penawaran</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <label>Nama Penandatangan</label>
                    <input type="text" name="nama_ttd_penawaran" id="nama_ttd_penawaran" class="form-control"
                        value="{{ $pengajuan->nama_ttd_penawaran }}">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning save_nama_ttd_penawaran">Update</button>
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
                                                    //$info = $n->id.'Þ'.$n->id_pengajuan.'Þ'.$n->id_parameter_uji.'Þ'.$n->kriteria_uji.'Þ'.$n->tarif_kriteria_uji;
                                            
                                                    //if($h->total_bayar > 0){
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


    <div class="modal fade" role="dialog" id="gen_kode2">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Generate Kode dalam proses</h4>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class="modal fade" role="dialog" id="gen_kode">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Generate Kode Alat</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Generate Kode dengan Nomor Dibawah? (Mohon Dicek Jumlah Fisik Alat
                        yang Diterima!)</h4>

                    <input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;" value="">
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
                        <span aria-hidden="true">×</span></button>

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
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '"><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                }
                            } elseif ($next_approver->count() == 1) {
                                foreach ($next_approver as $key => $n) {
                                    $val = '' . ($val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker);
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
                                    // echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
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
    $no_track = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '0000';
    $jns_pengujian = !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
    $sample_pengujian = !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '-';
    $qty_pengujian = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : '-';
    $ket_pengujian = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '-';
    $uraian_pengujian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '-';
    $company_biaya = !empty($pengajuan->company_biaya) ? $pengajuan->company_biaya : '-';
    $jml_ppc = !empty($pengajuan->jml_ppc) ? $pengajuan->jml_ppc : '-';
    $alamat_company_biaya = !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
    $company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
    $alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
    $pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) $pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
    $pernyataan_setuju = !empty($pengajuan->pernyataan_setuju) && (int) $pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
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
    $file_ttd = !empty($pengajuan->file_ttd) ? $pengajuan->file_ttd : 0;
    $file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : '';
    $jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
    $bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
    $spm = !empty($pengajuan->spm) ? $pengajuan->spm : 0;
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
    $spm = !empty($pengajuan->spm) ? $pengajuan->spm : 0;
    
    //dd($spm);
    $LB = URL('cetak/barcode/' . $id_pengajuan);
    $kode_satker = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->first();
    $kode_uji = DB::table('tbl_jns_uji')->where('id_pengujian', $id_jenis_pengujian)->first();
    $kode_ba = DB::table('tbl_uji_kalibrasi')
        // ->select(DB::raw('max(substr(no_berita_acara,15,6)) as no_berita_acara'))
        ->select(
            DB::raw(
                "max(case when (
            							select LENGTH(max(substr(no_berita_acara,15)))  
            							from `tbl_uji_kalibrasi` 
            							where `id_satker` = 4 
            							and DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')
            							and `no_berita_acara` is not null limit 1) = 6 
            					then
            						substr(no_berita_acara,15) 
            					else 
            						case when 
            							(LENGTH(substr(no_berita_acara,17))) = 6
            						then
            							substr(no_berita_acara,17)
            						ELSE 
            							0
            						end
            					end) as no_berita_acara",
            ),
        )
        ->where('id_satker', $id_satker)
        ->whereRaw("DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')")
        ->whereNotNull('no_berita_acara')
        ->first();
    $kode_ba = !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;
    //dd($kode_ba);
    
    $kode_sample = DB::table('tbl_uji_sample')->where('sample_satker', $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
    $kode_lhu = DB::table('tbl_uji_sample')->where('sample_satker', $id_satker)->whereNotNull('kode_lhu')->latest('kode_lhu')->first();
    
    $kode_satker = $kode_satker->kode_satker;
    $kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;
    $kode_type = !empty($pengajuan->type) ? $pengajuan->type : 00;
    // if($kode_type == 'perusahaan'){
    // $kode_type = "02";
    // }else
    // {
    // $kode_type = "01";
    // }
    $kode_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
    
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
        if ((int) $cekurutan->urutan != $next_urutan) {
            DB::table('tbl_uji_kalibrasi')
                ->where('id_pengajuan', $id_pengajuan)
                ->update(['next_urutan' => (int) $cekurutan->urutan]);
        }
    }
    $jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
    $val_lab = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->where('id_lab', 0)->first();
    $jmlkode_samplek = $jmlkode_samplek->count;
    
    $val_sample_lab = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
    
    $cek_tte = DB::table('tbl_uji_sample')
        ->select(
            DB::raw("
            				case when
            					(select count(*) from tbl_uji_sample WHERE id_pengajuan = $id_pengajuan and lhu_tte_user_kanan is not null) = 0
            				then 
            					'0'
            				else
            					case when 
            						(select count(*) from tbl_uji_sample WHERE id_pengajuan = $id_pengajuan and lhu_tte_user_kanan is not null) = (select count(*) from tbl_uji_sample WHERE id_pengajuan = $id_pengajuan and status_tte_kanan > 0)
            					then 
            						'1'
            					ELSE 
            						'2'
            					end
            				end as cek
            			"),
        )
        ->where('id_pengajuan', $id_pengajuan)
        ->first();
    
        $tgl_order = date("Y-m-d",strtotime($pengajuan->created_at));	 
        $bln = date("m",strtotime($pengajuan->created_at));  
        $tgl = date("d",strtotime($pengajuan->created_at));  

        $inc_no_order = DB::table('tbl_uji_kalibrasi')
                ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
                ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                ->orderBy("id_pengajuan", "asc")
                ->get();
                
        $ids = array_column(json_decode(json_encode($inc_no_order)), 'id_pengajuan');
        $index = array_search($pengajuan->id_pengajuan, $ids);

        $inc_no_order_parse = $index + 1;
        $pjg = strlen($inc_no_order_parse);

        if ($pjg == 1) {
            $inc = "000" . $inc_no_order_parse;
        } else if ($pjg == 2) {
            $inc = "00" . $inc_no_order_parse;
        } else if ($pjg == 3) {
            $inc = "0" . $inc_no_order_parse;
        } else {
            $inc = $inc_no_order_parse;
        }

        $tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		   
        $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

        if($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != "") {
            $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
        }else{
            $nomor_final_internal = '';
        }	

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

        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-reponsive table-putih-parent">
                            <form id="form_usere" enctype="multipart/form-data">
                                <tr class="header_kolom">

                                    <th colspan="3" style="vertical-align: middle; text-align:center"> RINGKASAN ORDER
                                    </th>
                                </tr>
                                <tr>
                                    <td width="25%" align="right" class="form-control-label"><label>Nomor
                                            Order</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="25%" align="right" class="form-control-label"><label>Nomor
                                            Internal</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <label style="color:#3A3838; font-weight:500;"><?php echo $nomor_final_internal; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="25%" align="right" class="form-control-label"><label>Tipe
                                            Order</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <label
                                            style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="25%" align="right" class="form-control-label"><label>Nama Kontak
                                            (*)</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="text" name="nama_kontak_pengusul" id="nama_kontak_pengusul"
                                            class="form-control" value="<?php echo $pengajuan->nama_kontak_pengusul; ?>"readonly>
                                    </td>

                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Alamat Kontak
                                            (*)</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="text" name="alamat_kontak_pengusul" id="alamat_kontak_pengusul"
                                            class="form-control" value="<?php echo $pengajuan->alamat_kontak_pengusul; ?>"readonly>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>No Telepon / HP
                                            (*)</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Email (*)</label>
                                    </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
                                    </td>
                                </tr>
                                @if ($type == 'perusahaan')
                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Nama
                                                Perusahaan</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td class="form-control-label">
                                            <input type="text" name="company_pengusul" id="company_pengusul"
                                                class="form-control" value="<?php echo $pengajuan->company_pengusul; ?>" readonly>

                                        </td>
                                    </tr>
                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Alamat
                                                Perusahaan</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td class="form-control-label">
                                            <input type="text" name="alamat_company_pengusul"
                                                id="alamat_company_pengusul" class="form-control"
                                                value="<?php echo $pengajuan->alamat_company_pengusul; ?>" readonly>

                                        </td>
                                    </tr>
                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>No
                                                Telepon</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td class="form-control-label">
                                            <label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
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
                                            Pembayaran</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <select class="form-control jns_pembayaran" name="type_bayar" id="type_bayar">
                                            <option value="" disabled selected>--Pilih Tipe Bayar--</option>
                                            @if (!empty($list_bayar))
                                                @foreach ($list_bayar as $s)
                                                    <?php if($pengajuan->type_bayar == $s->kode_bayar){ ?>
                                                    <option value="{{ $s->kode_bayar }}" selected>{{ $s->kode_bayar }} -
                                                        {{ $s->nama_bayar }}</option>
                                                    <?php }else{ ?>
                                                    <option value="{{ $s->kode_bayar }}">{{ $s->kode_bayar }} -
                                                        {{ $s->nama_bayar }}</option>
                                                    <?php } ?>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Jenis
                                            Pelanggan</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="text" name="nama_jp" id="nama_jp" class="form-control"
                                            value="<?php echo $pengajuan->nama_jp; ?>" readonly>

                                    </td>
                                </tr>

                                <!-- <tr style="vertical-align:middle;">
                  <td width="25%" align="right" class="form-control-label"><label>Merek Contoh</label> </td>
                  <td width="2%" class="form-control-label"><label> :</label></td>
                  <td class="form-control-label">
                   <input type="text" name="merek_sample2" id="merek_sample2" class="form-control" value="<?php echo $pengajuan->merek_sample; ?>" >
                  </td>
                 </tr> -->

                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Penerima
                                            Contoh</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="text" name="penerima_contoh" id="penerima_contoh"
                                            class="form-control" value="<?php echo $pengajuan->penerima_contoh; ?>">
                                    </td>
                                </tr>
                                @if (!empty($pengajuan->tempat_kalibrasi))
                                    <!-- <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label">
                                            <label>
                                                Tempat Kalibrasi
                                            </label>
                                        </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td class="form-control-label">
                                            <input type="text" name="tempat_kalibrasi" id="tempat_kalibrasi"
                                                class="form-control" value="{{ $pengajuan->tempat_kalibrasi }}">
                                        </td>
                                    </tr> -->
                                @endif
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Keterangan
                                            Order</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <textarea name="ket_pen" id="ket_pen" class="form-control" cols="30" rows="10"><?php echo $pengajuan->ket_pengujian; ?></textarea>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Biaya Pengujian
                                            di Tanggung Oleh</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="company_biaya" id="company_biaya"
                                                    class="form-control" value="<?php echo $pengajuan->company_biaya; ?>" placeholder="Nama">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="alamat_company_biaya"
                                                    id="alamat_company_biaya" class="form-control"
                                                    value="<?php echo $pengajuan->alamat_company_biaya; ?>" placeholder="Alamat">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Laporan dibuat
                                            untuk</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="company_laporan" id="company_laporan"
                                                    class="form-control" value="<?php echo $pengajuan->company_laporan; ?>" placeholder="Nama">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="alamat_company_laporan"
                                                    id="alamat_company_laporan" class="form-control"
                                                    value="<?php echo $pengajuan->alamat_company_laporan; ?>" placeholder="Alamat">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Uraian
                                            Pengujian</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="text" name="uraian_pengujian" id="uraian_pengujian"
                                            class="form-control" value="<?php echo $pengajuan->uraian_pengujian; ?>">
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"><label>Berita Acara
                                            Pengambilan Contoh Uji</label> </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="file" name="file_ba" id="file_ba" class="form-control">
                                        @if ($pengajuan->file_ba != null)
                                            <a href="{{ asset('BA/' . $pengajuan->file_ba) }}" target="_blank"
                                                rel="noopener noreferrer">File BA</a>
                                        @endif
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label">
                                        <label style="margin-bottom: 0px;">Kaji Ulang</label><br>
                                        <small>
                                            <label for="">
                                                <a href="#" id="modal-kaji-ulang" data-toggle="modal"
                                                    data-target="#unduh-kaji"
                                                    style="margin-left:10px; margin-bottom: 3px; width: 200px;">
                                                    Unduh Kaji Ulang
                                                </a>

                                                <div class="modal fade" id="unduh-kaji" data-backdrop="static"
                                                    data-keyboard="false" tabindex="-1"
                                                    aria-labelledby="unduh-kaji-label" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="unduh-kaji-modal">
                                                                    Unduh Kaji Ulang
                                                                </h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <select name="footnote_id"
                                                                            class="form-control select2 footnote" id="footnote-kaji">
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Kembali</button>
                                                                <button type="button" class="btn btn-primary"
                                                                    id="unduh-kaji-ulang">Unduh</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <a href="{{ URL('form/kaji/' . $id_pengajuan) }}" target="_blank"
                                                    rel="noopener noreferrer">Unduh Kaji Ulang</a> --}}
                                            </label>
                                        </small>
                                    </td>
                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                    <td class="form-control-label">
                                        <input type="file" name="file_kaji_ulang" id="file_kaji_ulang"
                                            class="form-control">
                                        @if ($pengajuan->file_kaji_ulang != null)
                                            <a href="{{ asset('kaji_ulang/' . $pengajuan->file_kaji_ulang) }}"
                                                target="_blank" rel="noopener noreferrer">File Kaji Ulang</a>
                                        @endif
                                    </td>
                                </tr>
                                <tr style="vertical-align:middle;">
                                    <td width="25%" align="right" class="form-control-label"></td>
                                    <td width="2%" class="form-control-label"><label></label></td>
                                    <td class="form-control-label">
                                        <?php //if($next_urutan == 1){
                                        ?>
                                        <a href="#" title="Edit" id="{{ @$id_pengajuan }}"
                                            class="edit_param2"><button class="btn btn-xs btn-danger"><i
                                                    class="fa fa-trash-o"></i> Ubah data</button></a>
                                        <?php //}else{
                                        ?>

                                        <?php //}
                                        ?>
                                    </td>
                                </tr>
                            </form>
                            <tr style="vertical-align:middle;">
                                <td width="100%" align="right" colspan="3" class="form-control-label">
                                    <div class="table-responsive">
                                        <table id="example88" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center; width:4%">No.</th>
                                                    <th style="text-align:center; width:4%">Nomor Kalibrasi</th>
                                                    <th style="text-align:center; width:10%">Jenis Kalibrasi</th>
                                                    <th style="text-align:center; width:10%">Nama Alat</th>
                                                    <th style="text-align:center; width:10%">Kapasitas</th>
                                                    <th style="text-align:center; width:10%">Titik Kalibrasi</th>
                                                    <th style="text-align:center; width:10%">Metode Kalibrasi</th>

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
                                                
                                                        if ($next_urutan < 14 && $next_urutan > 0) {
                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                                                                                                														<a href="#" title="Delete" id="' .
                                                                $info .
                                                                '" class="edit_param"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Edit</button></a></td>';
                                                        } else {
                                                            echo '<td></td>';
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

                            <tr style="vertical-align:left;">
                                <td colspan="3" align="left" class="form-control-label">
                                    @if ($oto->param == 1)
                                        <button type="button" class="btn btn-danger tambahparam"
                                            style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i
                                                class="fa fa-money"></i> Tambah Parameter Uji</button>
                                    @endif
                                    <div class="table-responsive">
                                        <table id="example88" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center; width:4%">No.</th>
                                                    <th style="text-align:center; width:20%">Ket. Alat</th>
                                                    <th style="text-align:center; width:20%">Parameter Uji/Kategori</th>
                                                    <th style="text-align:center; width:30%">Catatan CS</th>
                                                    <th style="text-align:center; width:20%">Tarif Parameter Uji</th>
                                                    <th style="text-align:center; width:10%">Sub Total</th>
                                                    <th style="text-align:center; width:10%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                $total = 0;
                                                if (!empty($parameter_uji)) {
                                                    foreach ($parameter_uji as $n) {
                                                        $info = '';
                                                        $info = $n->id . 'Þ' . $n->jenis;
                                                
                                                        if ($n->jenis == 0) {
                                                            echo '<tr>';
                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '<br><button type="button" id=' . $info . ' class="btn btn-primary pull-left btn_edit_param2">Parameter Uji </i></button></td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->catatan_cs . '</td>';
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';
                                                
                                                            $total = $n->tarif_kriteria_uji;
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
                                                            if ($oto->param == 1 && $next_urutan < 8) {
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' .$n->id .' class="btn btn-success pull-left btn_delete_param2"><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            } else if($oto->param == 0 && $next_urutan < 8){
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            }else {
                                                                echo '<td style="vertical-align: middle;"><button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button></td>';
                                                            }
                                                            echo '</tr>';
                                                        } elseif ($n->jenis == 1) {
                                                            echo '<tr>';
                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '<br><br><button type="button" id=' . $info . ' class="btn btn-success pull-left btn_edit_param2">Alat</i></button></td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->catatan_cs . '</td>';
                                                
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';
                                                
                                                            $total = $n->tarif_kriteria_uji;
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
                                                            if ($oto->param == 1 && $next_urutan < 8) {
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' .$n->id .' class="btn btn-success pull-left btn_delete_param2"><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            } else if($oto->param == 0 && $next_urutan < 8){
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            }else {
                                                                echo '<td style="vertical-align: middle;"><button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button></td>';
                                                            }
                                                            echo '</tr>';
                                                        } else {
                                                            echo '<tr>';
                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '<br><button type="button" id=' . $info . ' class="btn btn-warning pull-left btn_edit_param2">Orang</i></button></td>';
                                                            echo '<td style="vertical-align: middle;">' . $n->catatan_cs . '</td>';
                                                
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';
                                                
                                                            $total = $n->tarif_kriteria_uji;
                                                            echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
                                                            if ($oto->param == 1 && $next_urutan < 8) {
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' .$n->id .' class="btn btn-success pull-left btn_delete_param2"><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            } else if($oto->param == 0 && $next_urutan < 8){
                                                                echo '<td style="vertical-align: middle;">
                                                                    <button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="' .$n->id .'" data-catatan_cs="' .$n->catatan_cs .'">
                                                                    	<i class="fa fa-edit"></i>
                                                                    </button>
                                                                        </td>';
                                                            }else {
                                                                echo '<td style="vertical-align: middle;"><button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button></td>';
                                                            }
                                                            echo '</tr>';
                                                        }
                                                
                                                        $subtotal = $total + $subtotal;
                                                    }
                                                }
                                                if ($type == 04) {
                                                    // $diskon = 25;
                                                    $diskon = 0;
                                                } else {
                                                    $diskon = 0;
                                                }
                                                $total = $subtotal - ($diskon / 100) * $subtotal;
                                                
                                                $rupiah = 'Rp ' . number_format($total, 0, ',', '.');
                                                
                                                ?>
                                                <tr style="display:none">
                                                    <td colspan="4"><b>DISKON</b></td>
                                                    <td colspan="2">
                                                        {{ $diskon }} %
                                                    </td>
                                                </tr>
                                                <tr style="display:none;">
                                                    <td colspan="4">
                                                        <b>1. BIAYA PENGUJIAN</b>
                                                    </td>
                                                    <td colspan="2">
                                                        {{ $rupiah }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>




                                    {{-- original hide --}}
                                    <div class="row" style="display: none;">
                                        <div class="col-md-4">
                                            <table id="example88" class="table table-bordered">
                                                <tr>
                                                    <td class="table-success">1.BIAYA KALIBRASI:</td>
                                                </tr>
                                            </table>
                                        </div>

                                        <div class="col-md-8">
                                            <input type="text" id="total" name="total" disabled
                                                class="form-control" value="{{ $rupiah }}">

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                @if ($oto->jadwal == 1)
                                                    <button type="button" class="btn btn-danger tambahsert"
                                                        style="margin-left:10px; margin-bottom: 3px; width: 200px;display:none;"><i
                                                            class="fa fa-plus"></i> Biaya Sertifikat</button>
                                                @endif
                                                @if ($oto->spm == 1)
                                                    <button type="button" class="btn btn-danger tambahspm"
                                                        style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i
                                                            class="fa  	far fa-calendar-alt"></i> Input SPM</button>
                                                @endif
                                            </div>
                                            <div class="row" style="display:none;">
                                                <div class="col-md-12">
                                                    <table id="example88" class="table table-bordered">
                                                        <tr>
                                                            <td><b>2. SERTIFIKAT</b></td>
                                                            <td style="text-align: right;"><?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php
                                            $ppc = $pengajuan->qty_ppc * 530000 * $pengajuan->jml_hari;
                                            $totalall = $total + $bsert;
                                            ?>
                                            <div class="row" style="display: none;">
                                                <div class="col-md-12">
                                                    <table id="example88" class="table table-bordered">
                                                        <tr>
                                                            <td><b>3.JUMLAH PETUGAS</b></td>
                                                            <td style="text-align: right;"><?php echo $pengajuan->qty_ppc; ?> *
                                                                <?php echo $pengajuan->jml_hari; ?> OH * Rp.530.000 =<?php echo 'Rp ' . number_format($ppc, 0, ',', '.'); ?>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                            <hr>


                                            <div class="row">
                                                <div class="col">

                                                    <table id="example88" class="table table-bordered">
                                                        <tr>
                                                            <td><b>TOTAL BIAYA </b></td>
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


                                            {{-- original hide --}}
                                            <div class="row" style="display: none;">
                                                <div class="col-md-8">
                                                    <table id="example88" class="table table-bordered">
                                                        <tr>
                                                            <td class="table-success"> TOTAL BIAYA:</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <?php
                                                //$totalall =  $totalsampling + $total + $bsert ;
                                                ?>
                                                <div class="col-md-4">

                                                    <input type="text" id="totalsert" name="totalsert" disabled
                                                        class="form-control" value="<?php echo 'Rp ' . number_format($totalall, 0, ',', '.'); ?>">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr style="vertical-align:middle;">
                                <td width="100%" align="right" colspan="3" class="form-control-label">
                                    @if ($jmlkode_samplek > 0 && $samplee == 1 && $val_lab->count == 0)
                                        <button type="button" id='<?= $id_pengajuan ?>'
                                            class="btn btn-primary pull-left x_sample_all"><i class="fa fa-barcode"></i>
                                            Generate Kode Alat ALL</button>
                                    @endif
                                    <div class="table-responsive">
                                        <table id="example88" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center; width:4%">No.</th>
                                                    <th style="text-align:center; width:20%">Kode Alat</th>
                                                    <th style="text-align:center; width:20%">Nomor Kalibrasi</th>
                                                    <th style="text-align:center; width:27%">Keterangan Alat</th>
                                                    <th style="text-align:center; width:27%">Nama Laboratorium</th>
                                                    <th style="text-align:center; width:27%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                
                                                if (!empty($sample2)) {
                                                    $i = 1;
                                                    foreach ($sample2 as $lab) {
                                                        $info = $lab->id_sample . 'Þ' . $lab->kode_lab;
                                                        echo '<tr>';
                                                        echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                
                                                        if (is_null($lab->kode_sample) && $samplee == 1) {
                                                            echo '<td align="center" style="vertical-align: middle;">
                                                                                                                                                														<button type="button" id=' .
                                                                $info .
                                                                ' class="btn btn-success pull-left x_sample"><i class="fa fa-barcode"></i> Generate Kode Alat</button>
                                                                                                                                                														</td>';
                                                        } else {
                                                            echo '<td align="center" style="vertical-align: middle;">';
                                                            if (is_null($lab->kode_sample)) {
                                                                echo 'Kode belum tergenerate';
                                                            } else {
                                                                echo '<button type="button" id=' . $lab->id_sample . ' class="btn btn-success pull-left cetakkode"></i>' . $lab->kode_sample . '</button>';
                                                            }
                                                
                                                            echo '</td>';
                                                        }
                                                        echo '<td style="vertical-align: middle;">' . $lab->kl_nomor . '</td>';
                                                        echo '<td style="vertical-align: middle;">' . $lab->ket_sample . '</td>';
                                                        echo '<td style="vertical-align: middle;">';
                                                
                                                        if ($lab->id_lab == 0 && $samplee == 1) {
                                                            echo '<button type="button" class="btn btn-success pull-left tambahlab" style="width : 200px;"><i class="fa fa-plus"></i> Tambah Laboratorium </button>';
                                                            echo '</td>';
                                                        } else {
                                                            echo $lab->nama_lab;
                                                            echo '</td>';
                                                        }
                                                
                                                        echo '<td style="vertical-align: middle;">';
                                                        if ($lab->id_lab == 0) {
                                                            echo '</td>';
                                                        } else {
                                                            if ($status == 4) {
                                                            } else {
                                                                
                                                                if ($next_urutan == 7 && $samplee == 1) {
                                                                    echo '<button type="button" class="btn btn-success pull-left tambahlab" style="width : 200px;"><i class="fa fa-pencil"></i> Edit Laboratorium </button>';
                                                                } else {
                                                                }
                                                            }
                                                            echo '</td>';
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
                                <td width="100%" align="right" colspan="3" class="form-control-label">
                                    @if ($oto->huji == 1)
                                        <p class="card-text">
                                        <div class="table-responsive">
                                            <table id="example88" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align:left; width:15%">Kode Alat</th>
                                                        <th style="text-align:left; width:15%">Nama Alat</th>
                                                        <th style="text-align:left; width:15%">Parameter</th>
                                                        <th style="text-align:left; width:15%">Acuan</th>
                                                        <th style="text-align:left; width:10%">Nilai Alat</th>
                                                        <th style="text-align:left; width:10%">Resolusi</th>
                                                        <th style="text-align:left; width:10%">Nilai Acuan</th>
                                                        <th style="text-align:left; width:10%">Nilai Koreksi</th>
                                                        <th style="text-align:left; width:10%">Nilai KetidakPastian</th>
                                                        <th style="text-align:left; width:10%">CMC</th>
                                                        <th style="text-align:left; width:15%">Lampiran Laporan</th>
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
                                                            echo '<tr>';
                                                            echo '<td align="center" style="vertical-align: middle;">' . $kodesamp . '.</td>';
                                                            echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->ket_sample . '</div></td>';
                                                            echo '<td style="vertical-align: middle;">' . $param . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_acuan . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_nilai_alat . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $stu->kl_resolusi . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_nilai_acuan . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_nilai_koreksi . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_nilai_tidak_pasti . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kl_cmc . '</td>';
                                                            echo '<td style="vertical-align: middle;"><button type="button" id="' . $h->id_tr . '" class="btn btn-danger pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button></td>';
                                                    
                                                            echo '</tr>';
                                                        }
                                                    }
                                                    
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        </p>
                                    @endif

                                </td>
                            </tr>

                            <tr style="vertical-align:middle;">
                                <td width="100%" align="right" colspan="3" class="form-control-label">


                                    @if ($oto->lhu == 1)
                                        <div class="table-responsive">
                                            <table id="example88" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align:center; width:4%">No</th>
                                                        <th style="text-align:center; width:33%">Kode LHU</th>
                                                        <th style="text-align:center; width:17%">Jenis Sample</th>
                                                        <th style="text-align:center; width:17%">Keterangan Sample</th>
                                                        <th style="text-align:center; width:17%">Lampiran</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    if (!empty($pic_ppc)) {
                                                        foreach ($pic_ppc as $h) {
                                                            $tgl = date('d-M-y H:i', strtotime($h->created_at));
                                                            $info = $h->id_tr;
                                                    
                                                            echo '<tr>';
                                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                            echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
                                                            echo '<td style="vertical-align: middle;"><button type="button" id="' . $info . '" class="btn btn-primary pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button></td>';
                                                            echo '</tr>';
                                                        }
                                                    }
                                                    
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif

                                    @if ($oto->ik == 1)
                                        <button type="button" class="btn btn-success" id="modal-lihat-penawaran"
                                            style="margin-left:10px; width: 200px;" data-toggle="modal"
                                            data-target="#unduh-penawaran-modal">
                                            <i class="fa fa-file-o"></i>
                                            Lihat Penawaran
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="right" colspan="3" class="form-control-label">
                                    <?php
                                    // echo $next_urutan;
                                    // echo $role_urutan->urutan;
                                    // 	echo $oto->spm;
                                    // 	echo $val_lab->count;
                                    //	 echo $pengajuan->spm;
                                    //	 echo $jmlkode_samplek;
                                    //   echo "-";
                                    //	 echo $samplee;
                                    // echo $val_lab->count;
                                    // echo $jmlkode_samplek ;
                                    $jmlkode_samplek = 0;
                                    ?>
                                    @if ($samplee == 1)
                                        @if ($jmlkode_samplek == 0)
                                            @if ($oto->spm == 1)
                                                @if ($pengajuan->spm > 0 && $val_lab->count == 0)
                                                    @if (!empty($role_urutan))
                                                        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                            <div class="box-footer"
                                                                style="height:30px; float:right; margin-top: 5px;">
                                                                <button type="button" class="btn btn-danger btn_rej"
                                                                    style="margin-left:390px; width: 90px;"><i
                                                                        class="glyphicon glyphicon-remove fa fa-times"></i>
                                                                    Reject</button>
                                                                <button type="button" class="btn btn-success btn_appr"
                                                                    style="width: 110px;"><i class="fa fa-check"></i>
                                                                    Approve</button>
                                                            </div>
                                                        @endif
                                                    @endif
                                                @endif
                                            @else
                                                @if (!empty($role_urutan))
                                                    @if (
                                                        $next_urutan == $role_urutan->urutan &&
                                                            $inbox->status < 3 &&
                                                            $no_berita_acara != '' &&
                                                            $val_lab->count == 0 &&
                                                            $val_sample_lab->count == 0)
                                                        <div class="box-footer"
                                                            style="height:30px; float:right; margin-top: 5px;">
                                                            <button type="button" class="btn btn-danger btn_rej"
                                                                style="margin-left:390px; width: 90px;"><i
                                                                    class="glyphicon glyphicon-remove fa fa-times"></i>
                                                                Reject</button>
                                                            <button type="button" class="btn btn-success btn_appr"
                                                                style="width: 110px;"><i class="fa fa-check"></i>
                                                                Approve</button>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif

                                        @endif
                                    @else
                                        @if ($oto->spm == 1)
                                            <div class="box-footer"
                                                style="height:30px; float:right; margin-top: 5px;">
                                                <button type="button" class="btn btn-danger btn_rej"
                                                    style="margin-left:390px; width: 90px;"><i
                                                        class="glyphicon glyphicon-remove fa fa-times"></i>
                                                    Reject</button>
                                                @if ($pengajuan->spm > 0)
                                                    @if (!empty($role_urutan))
                                                        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                            <button type="button" class="btn btn-success btn_appr"
                                                                style="width: 110px;"><i class="fa fa-check"></i>
                                                                Approve</button>
                                                        @endif
                                                    @endif
                                                @endif
                                            </div>
                                        @else
                                            @if (!empty($role_urutan))

                                                @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')
                                                    <div class="box-footer"
                                                        style="height:30px; float:right; margin-top: 5px;">
                                                        <button type="button" class="btn btn-danger btn_rej"
                                                            style="margin-left:390px; width: 90px;"><i
                                                                class="glyphicon glyphicon-remove fa fa-times"></i>
                                                            Reject</button>
                                                        <button type="button" class="btn btn-success btn_appr"
                                                            style="width: 110px;"><i class="fa fa-check"></i>
                                                            Approve</button>
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td colspan= "3">
                                    <button type="button" class="btn btn-success" id="modal-lihat-penawaran"
                                        style="margin-left:10px; width: 200px;" data-toggle="modal"
                                        data-target="#unduh-penawaran-modal">
                                        <i class="fa fa-download"></i>
                                        Lihat Penawaran
                                    </button>
                                    
                                    <button type="button" class="btn btn-success" id="modal-lihat-surat-penawaran"
                                        style="margin-left:10px; width: 200px;" data-toggle="modal"
                                        data-target="#unduh-surat-penawaran-modal">
                                        <i class="fa fa-download"></i>
                                        Surat Penawaran
                                    </button>

                                    <button type="button" class="btn btn-success" id="modal-lihat-spk"
                                        style="margin-left:10px; width: 200px;" data-toggle="modal"
                                        data-target="#unduh-spk-modal">
                                        <i class="fa fa-download"></i>
                                        Unduh SPK
                                    </button>

                                    <button class="btn btn-success" id="unduh_order_excel" style="margin-left: 10px;">
                                        <i class="fa fa-download"></i> Unduh Order</button>
                                </td>

                                {{-- modal surat penawaran --}}
                                <div class="modal fade" id="unduh-surat-penawaran-modal" data-backdrop="static"
                                    data-keyboard="false" tabindex="-1" aria-labelledby="unduh-penawaran-label"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Lihat Surat Penawaran
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                </button>
                                            </div>
                                            <form action="{{ url('cetak/surat_penawaran') }}" method="POST" target="_blank">
                                                @csrf
                                                <input type="hidden" name="id_pengajuan" value="{{ $id_pengajuan }}">
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="kop_penawaran">Pilih Kop Surat</label>
                                                            <select name="kop_penawaran"
                                                                class="form-control select2" id="kop_penawaran">
                                                                <option value="0" selected>
                                                                    -Pilih Kop-
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="nomor_surat_penawaran">Nomor Surat</label>
                                                            <input type="text" name="nomor_surat_penawaran" class="form-control"
                                                                id="nomor_surat_penawaran" placeholder="Nomor Surat" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="hal_penawaran">Hal</label>
                                                            <input type="text" name="hal_penawaran" class="form-control"
                                                                id="hal_penawaran" placeholder="Hal" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="isi_penawaran">Pilih Isi</label>
                                                            <select name="isi_penawaran"
                                                                class="form-control select2" id="isi_penawaran">
                                                                <option value="0" selected>
                                                                    -Pilih Isi-
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="tembusan_penawaran">Pilih Tembusan</label>
                                                            <select name="tembusan_penawaran"
                                                                class="form-control select2" id="tembusan_penawaran">
                                                                <option value="0">Kosong</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="keterangan_penawaran">Pilih Keterangan</label>
                                                            <select name="keterangan_penawaran"
                                                                class="form-control select2" id="keterangan_penawaran">
                                                                <option value="0" selected>
                                                                    -Pilih Keterangan-
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <label for="tte_penawaran">Pilih TTE</label>
                                                            <select name="tte_penawaran"
                                                                class="form-control select2" id="tte_penawaran">
                                                                <option value="0" selected>
                                                                    -Pilih TTE-
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Kembali</button>
                                                    <button type="submit" class="btn btn-primary">Lihat
                                                        Penawaran</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- modal penawaran --}}
                                <div class="modal fade" id="unduh-penawaran-modal" data-backdrop="static"
                                    data-keyboard="false" tabindex="-1" aria-labelledby="unduh-penawaran-label"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Lihat Penawaran
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <select name="footnote_id" class="form-control select2 footnote" id="footnote-p">
                                                            <option value="0" selected>
                                                                -Pilih Footnote-
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label><br>Yang Menyerahkan</label><span
                                                        class="label label-danger pull-right sample_uji_error"></span>
                                                    <input type="text" name="menyerahkan-p" class="form-control"
                                                        id="menyerahkan-p" placeholder="Yang Menyerahkan" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Kembali</button>
                                                <button type="button" class="btn btn-primary" id="printP">Lihat
                                                    Penawaran</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">HISTORY</h5>
                </div>
                <div class="card-body">
                    <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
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

                                    @if (Session::get('_WBAYAR') > 0)
                                        @if ($lunas == 0)
                                            <button type="button" class="btn btn-success" id="bayar"
                                                style="margin-left:10px;">Terima Bayar</button>
                                        @endif

                                    @endif
                                    @if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '')
                                        <button type="button" class="btn btn-success" id="updateBA"
                                            style="margin-left:10px;"><i class="fa fa-list-ol"></i> Generate No.
                                            Order</button>
                                    @endif


                                </td>
                            </tr>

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
                            <?
                 $LB = URL('cetak/barcode/'.$id_pengajuan);
              ?>
                            <tr class="header_kolom">
                                <th style="vertical-align: middle; text-align:left">QRCODE Tracking</th>
                            </tr>
                            <tr>
                                <td style='text-align:left;vertical-align:middle'>
                                    <?php
                                    $kode = base64_encode($id_pengajuan);
                                    $url = URL('tracking/' . $kode);
                                    ?>
                                    <img height="120" width="120"
                                        src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url, 'QRCODE') }}"
                                        alt="barcode" />
                                </td>
                            </tr>
                            @if (($status != 4 && $next_urutan > 13) || ($status != 2 && $next_urutan > 13))
                                <tr class="header_kolom">
                                    <th style="vertical-align: middle; text-align:left">PRINT LHU </th>
                                </tr>
                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>
                                        <button type="button" class="btn btn-success" id="printlhu"
                                            style="margin-left:10px;">PRINT LHU</button>

                                    </td>
                                </tr>
                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>
                                        <button type="button" class="btn btn-success" id="previewlhu"
                                            style="margin-left:10px;">PREVIEW LHU</button>

                                    </td>
                                </tr>

                                <tr>
                                    <td style='text-align:left;vertical-align:middle'>
                                        <button type="button" class="btn btn-success" id="printk2"
                                            style="margin-left:10px; width: 200px;"> <i class="fa fa-download"> </i>
                                            CETAK
                                            TANDA TERIMA</button>
                                        <label
                                            for=""><?= 'Sudah Cetak ' . $pengajuan->cetak_tanda_terima . ' Kali' ?></label>
                                    </td>
                                </tr>
                            @endif
                            <tr class="header_kolom">
                                <th style="vertical-align: middle; text-align:left"> LHU</th>
                            </tr>

                            <tr>
                                <td style='text-align:left;vertical-align:middle'>

                                    <?php
                                        $data_sample_asli = DB::table('tbl_uji_sample')
                                                                    ->select('tbl_uji_sample.*', 'users.name as nama_user')
                                                                    ->join('users', 'tbl_uji_sample.cetak_asli_by', '=', 'users.id')
                                                                    ->where('id_pengajuan', $id_pengajuan)->get();
                                        
                                        if ($data_sample_asli) {
                                            foreach ($data_sample_asli as $rows_asli) {
                                                if ($rows_asli->cetak_asli_by != null && $rows_asli->jml_print > 0) {
                                                    echo '<i>File LHU dengan nomer sample ' . $rows_asli->kode_sample . ' sudah di <b> Print cap basah </b> oleh ' . $rows_asli->nama_user . ' pada tanggal ' . date('d-m-Y H:i:s', strtotime($rows_asli->tgl_cetak_asli)) . '</i><br>';
                                                } else {
                                                }
                                            }
                                        }
                                    ?>
                                    <br>
                                    <?php
                                    //$no_billing
                                    if ($file_lhu2) {
                                        // if($file_lhu2 == 'TTE'){
                                        $data_sample = DB::table('tbl_uji_sample')->select('tbl_uji_sample.*', 'users.name as nama_user')->join('users', 'tbl_uji_sample.lhu_tte_user_kanan', '=', 'users.id')->where('id_pengajuan', $id_pengajuan)->get();
                                        if ($data_sample) {
                                            foreach ($data_sample as $rows) {
                                                if ($rows->lhu_tte_user_kanan != null) {
                                                    if ($rows->status_tte_kanan == 0) {
                                                        echo '<i>File LHU dengan nomer sample ' . $rows->kode_sample . ' sudah terkirim dan akan dilakukan TTE oleh ' . $rows->nama_user . '</i><br>';
                                                    } else {
                                                        $file = URL('/LHU/sign/' . $rows->lhu_tte);
                                                        $link = '<a href="' . $file . '" target="_blank" download><i class="icon-download-alt"> </i> ' . $rows->kode_sample . ' </a>';
                                                        //$no_billing
                                                        echo 'File LHU TTE :' . $link . '<br>';
                                                    }
                                                }
                                                // }else{
                                                // 	if($file_lhu2 == 'TTE'){
                                                // 		echo "<i>File LHU sudah terkirim dan akan dilakukan TTE</i><br>";
                                                // 	}else{
                                    
                                                // 	}
                                                // }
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
                                            echo '<p class="text-break">File LHU :' . $link . '</p></br>';
                                        }
                                        if ($oto->upload == 1) {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPDATE LHU </button>';
                                        } else {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;" disabled>UPDATE LHU </button>';
                                        }
                                        // }
                                        // $download = '';
                                        // $download = URL('LHU/' . $file_lhu2);
                                        // $link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_lhu2 . ' </a>';
                                        // //$no_billing
                                        // echo '<p class="text-break">File LHU :' . $link . '</p></br>';
                                    } else {
                                        if ($oto->upload == 1) {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPLOAD LHU </button>';
                                        } else {
                                            echo '<button type="button" class="btn btn-danger pull-left" disabled style="width: 100%;"><i class="fa fa-upload"></i> UPLOAD LHU </button>';
                                        }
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
                                        if ($oto->upload == 1) {
                                            echo '<button type="button" class="btn btn-danger pull-left" id="uploadttd" name="uploadttd" style="margin-left:10px;">UPLOAD TANDA TERIMA </button>';
                                        } else {
                                            echo '<button type="button" class="btn btn-danger pull-left" disabled style="width: 100%;"><i class="fa fa-upload"></i> UPLOAD TANDA TERIMA </button>';
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </form>

                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" role="dialog" id="confirm_printlhu">
        <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Print LHU</strong></h4>
                    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button> -->

                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label>Jenis Tampilan :</label><span
                                class="label label-danger pull-right layanan_uji_error"></span><br>
                            <div class="radio-inline" id="jenis_tampilan_asli" style="display: none;">
                                <label>
                                    <input type="radio" name="opsiLayanan" id="opsi1" value="1"
                                        checked="checked">
                                    Asli
                                </label>
                            </div>
                            <div class="radio-inline" id="jenis_tampilan_salinan" style="display: none;">
                                <label>
                                    <input type="radio" name="opsiLayanan" id="opsi2" value="2">
                                    Salinan<br>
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
                            <div class="form-group">
                                <label><br>Pilih Template</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="template" id="template" class="form-control">
                                    <option id="t1" value="t1">Elektronik</option>
                                    <option id="t2" value="t2">Cap Basah</option>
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
                            <button type="button" class="btn btn-danger cancellhu" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-warning printlhu3">Proses Print</button>
                            <button type="button" class="btn btn-primary loadlhu">Terapkan</button>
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
                    <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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

    <div class="modal fade" role="dialog" id="modal_vlamp">
        <div class="modal-dialog">
            <div class="modal-content" style="width:110%">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>View Lampiran</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="id_pengajuan" value ="{{ @$id_pengajuan }}"
                                class="form-control">
                            <input type="hidden" class="form-control" id="id_prm4" name="id_prm4"
                                value="">
                            <?php
                            $file = DB::table('tbl_file_hasilkalibrasi')->where('id_pengajuan', $id_pengajuan)->get();
                            ?>
                            <table id="example88" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:4%">No.</th>
                                        <th style="text-align:center; width:20%">Parameter</th>
                                        <th style="text-align:center; width:20%">Nama File</th>
                                        <th style="text-align:center; width:10%">Action </th>
                                    </tr>
                                </thead>
                                <tbody id="lampiran">
                                    <?php
                                    //    $i =1;
                                    //     foreach($file as $n){
                                    // 	echo '<tr>
                                    //             <td>'.$i++.'</td>
                                    //             <td>'.$n->file_name.'</td>
                                    // 			<td>';
                                    // 			$download = '';
                                    // 			$file = URL('UJI/'.$n->file_name.'');
                                    // 			echo $link = '<a href="'.$file.'" target="_blank" >
                                    // 			<button type="button" class="btn btn-danger pull-left"><i class="fa fa-download fa-md-3" aria-hidden="true"></i></i></button>
                                    //              </a>' ;
                                    // 			// echo '
                                    // 			//<button type="button" class="btn btn-danger pull-left"><i class="fa fa-trash fa-md-3" aria-hidden="true"></i></i></button>
                                    //             // ' ;
                                    
                                    // 	echo '</td></tr>';
                                    //       }
                                    ?>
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

                    <form role="form" id="form_useres">
                        {{ csrf_field() }}
                        <!-- text input -->
                        <input type="hidden" class="form-control" id="id_sample2" name="id_sample"
                            value="">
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
                                <input type="text" id="kl_name_metode" name="kl_name_metode"
                                    class="form-control">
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
    <div class="modal fade" role="dialog" id="modal_param2">

        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Edit Parameter</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>
                <input type="hidden" name="id_param2" id="id_param2" value="">
                <div class="modal-body">
                    <select id="jenis2" name="jenis2" class="form-control">
                        <option value="" disabled>Jenis Parameter</option>
                        <option value="0">Parameter Awal</option>
                        <option value="1">Alat</option>
                        <option value="2">Orang</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning yes_param2" id="yes_param2">Update</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- Modal -->
    <div class="modal fade" id="ModalEdit" role="dialog" aria-labelledby="ModalEditLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalEditLabel">Catatan CS</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_edit" action="{{ url('parameteruji/cs') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Catatan</label>
                            <input type="text" name="catatan_cs" id="catatan_cs" class="form-control"
                                autocomplete="on">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" data-toggle="modal"
                                    data-target="#simbol" data-id="catatan_cs">Simbol</button>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id" id="id">
                        <input type="hidden" name="id_uji" id="id_uji" value="{{ $pengajuan->id_pengajuan }}">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /.modal-dialog -->
    <form action="{{ url('/pengajuan/unduhOrderExcel') }}" method="POST" style="display : none;">
        {{ csrf_field() }}
        <input name="id_pengajuan" value="{{ @$id_pengajuan }}" />
        <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order" class="tbn_unduh_order">
    </form>
    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        $("#unduh_order_excel").click(function() {
            $("#tbn_unduh_order").click();
            return false;
        });
        $(document).ready(function() {
            $('#ModalEdit').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget) // Button that triggered the modal
                var id = button.data('id') // Extract info from data-* attributes
                var catatan_cs = button.data('catatan_cs') // Extract info from data-* attributes
                // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                var modal = $(this)
                modal.find('#id').val(id)
                modal.find('#catatan_cs').val(catatan_cs)
            })
            
            var date_now = '<?php echo date('d/m/Y'); ?>';
            $('#tgl_mulai').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                //format:'y-m-d',
                //format:'Y/m/d',
                lang: 'en',
                minDate: date_now
            });

            $('#tgl_berakhir').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                //format:'d-m-Y',
                //format:'Y/m/d',
                lang: 'en',
                minDate: date_now
            });

            $('.tambahlab').click(function() {
                $('#modallab').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modallab').modal('show');
            });

            $('.cetakkode').click(function() {

                var val = $(this).get(0).id;
                $('#id_sample').val(val);
                //alert(val);

                $('#modalcetak').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalcetak').modal('show');
            });

            $('.tambahppc').click(function() {
                $('#modalppc').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                $('#modalppc').modal('show');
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
                $('#kl_resolusi').val(dt[7]);
                $('#kl_kapasitas').val(dt[7]);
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

            $('.btn_edit_param2').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                $('#id_param2').val(dt[0]);
                $('#jenis2').val(dt[1]);
                //alert(dt[1]);			
                $('#modal_param2').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modal_param2').modal('show');
            });

            $('.tambahsert').click(function() {
                $('#modalsert').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalsert').modal('show');
            });

            $('.tambahppc').click(function() {
                $('#modalppc').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalppc').modal('show');
            });

            $('.tambahspm').click(function() {
                $('#modalspm').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalspm').modal('show');
            });
            $('.tambahparam').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var url = "{{ URL('parameteruji3edit') }}/" + id_pengajuan;
                $("#submit").attr("disabled", false);
                window.open(url, '_self');
            });

            $('.tambahjdw').click(function() {

                $('#modaljdw').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modaljdw').modal('show');

            });

            $('.btn_delete_param2').click(function() {
                var id = $(this).attr('id');
                var url = "{{ URL('DataPengajuan/deleteParamByIdParam') }}";
                $.ajax({
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        location.reload();
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
                //});
            });
            $('.x_sample').click(function() {
                var val = $(this).get(0).id;
                var dt = val.split('Þ');
                var id_sample = dt[0];
                var kode_lab = dt[1];
                var kode_sampe = "{{ $kode_samp }}";
                // alert(kode_lab);
                if (kode_lab == '') {
                    alert('Kode Laboratorium yg dipilih pada pengajuan ini masih kosong');
                    return false;
                }
                $('#gen_kode').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#gen_kode').modal('show');
                //	$('.update_sample').click(function(){
                var url = "{{ URL('pengajuan/gen_sample') }}";
                $("#update_sample").attr("disabled", true);
                $.ajax({
                    data: {
                        id_sample: id_sample,
                        kode_lab: kode_lab,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#sample_kode').modal('hide');
                        var status = 'telah update';

                        //$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#update_sample").attr("disabled", false);
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
                //});
            });
            $('.x_sample_all').click(function() {
                $('#gen_kode').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#gen_kode').modal('show');
                var id = $(this).get(0).id;
                //	$('.update_sample').click(function(){
                var url = "{{ URL('pengajuan/gen_sample_all') }}";
                $("#update_sample").attr("disabled", true);
                $.ajax({
                    data: {
                        id_pengajuan: id,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {
                        $('#sample_kode').modal('hide');
                        var status = 'telah update';

                        //$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
                        $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                            $("#success-alert").alert('close');
                            location.reload();
                            $("#update_sample").attr("disabled", false);
                        });
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
                //});
            });

            $('.edit_param2').click(function() {
                var id = $(this).get(0).id;
                var sample = $('#merek_sample2').val();
                var data_contoh = $('#penerima_contoh').val();

                var nama_kontak_pengusul = $('#nama_kontak_pengusul').val();
                var alamat_kontak_pengusul = $('#alamat_kontak_pengusul').val();
                var company_pengusul = $('#company_pengusul').val();
                var alamat_company_pengusul = $('#alamat_company_pengusul').val();
                var nama_jp = $('#nama_jp').val();
                var type_bayar = $('#type_bayar').val();
                var ket_pen = $('#ket_pen').val();
                var penerima_contoh = $('#penerima_contoh').val();

                var company_biaya = $('#company_biaya').val();
                var alamat_company_biaya = $('#alamat_company_biaya').val();
                var company_laporan = $('#company_laporan').val();
                var alamat_company_laporan = $('#alamat_company_laporan').val();

                var uraian_pengujian = $('#uraian_pengujian').val();

                var formData = new FormData();
                formData.append('file_ba', $('#file_ba')[0].files[0]);
                formData.append('file_kaji_ulang', $('#file_kaji_ulang')[0].files[0]);

                formData.append('id', id, );
                formData.append('type_bayar', type_bayar, );
                formData.append('ket_pen', ket_pen, );
                formData.append('nama_jp', nama_jp, );
                formData.append('sample', sample, );
                formData.append('contoh', data_contoh, );
                formData.append('nama_kontak_pengusul', nama_kontak_pengusul, );
                formData.append('alamat_kontak_pengusul', alamat_kontak_pengusul, );
                formData.append('company_pengusul', company_pengusul, );
                formData.append('alamat_company_pengusul', alamat_company_pengusul, );
                formData.append('penerima_contoh', penerima_contoh, );
                formData.append('company_biaya', company_biaya, );
                formData.append('alamat_company_biaya', alamat_company_biaya, );
                formData.append('company_laporan', company_laporan, );
                formData.append('alamat_company_laporan', alamat_company_laporan, );
                formData.append('uraian_pengujian', uraian_pengujian, );
                formData.append('_token', "{{ csrf_token() }}");

                $("#edit_param2").attr("disabled", true);
                var url = "{{ URL('pengujian/updatedata') }}";
                //alert(sample);
                $.ajax({
                    data: formData,
                    url: url,
                    type: 'POST',
                    url: url,
                    method: 'post',
                    processData: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest)
                    },
                    success: function(response) {
                        location.reload();

                    }
                })
            });

            $('#printlhu').click(function() {
                //alert('dev');
                $('#confirm_printlhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#confirm_printlhu').modal('show');
                $('#jenis_tampilan_asli').show();
                
                $('#opsi1').attr('checked', true);
                $('#opsi2').attr('checked', false);
            });
            $('#previewlhu').click(function() {
                //alert('dev');
                $('#confirm_printlhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#confirm_printlhu').modal('show');
                $('#jenis_tampilan_salinan').show();
                
                $('#opsi1').attr('checked', false);
                $('#opsi2').attr('checked', true);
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

                //alert(opsi);

                if (opsi == 2) {
                    if (template == 't1') {
                        var url = "{{ URL('gabunganform51/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                        $('#confirm_printlhu').modal('hide');
                    } else {
                        var url = "{{ URL('gabunganform51/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');
                        $('#confirm_printlhu').modal('hide');
                    }
                } else {
                    // alert(template);
                    if (template == 't1') {
                        var url = "{{ URL('gabunganform52/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');

                        $('.cancellhu').attr('disabled', true);
                        $('.printlhu3').attr('disabled', true);

                        alert('Tunggu proses generate lhu selesai...');

                        setTimeout(function() {
                            $('#confirm_printlhu').modal('hide');
                        }, 75000);
                    } else {
                        var url = "{{ URL('gabunganform52/hasil_uji') }}/" + kodesample + "/" + template +
                            "&" + kop + "&" + footer + "&" + footnote + "&" + ttd_kiri + "&" + ttd_kanan +
                            "&" + watermark + "&" + judul + "&" + tembusan + "&" + kop_lampiran + "&" + logo_kiri;
                        window.open(url, '_blank');

                        $('.cancellhu').attr('disabled', true);
                        $('.printlhu3').attr('disabled', true);

                        alert('Tunggu proses generate lhu selesai...');

                        setTimeout(function() {
                            $('#confirm_printlhu').modal('hide');
                        }, 75000);
                    }
                }

            });



            $('.loadlhu').click(function() {
                var template = '{{ $template_lhu }}';
                const pisa_template = template.split('|');

                $('#kop').val(pisa_template[0]).trigger('change');
                $('#footer').val(pisa_template[1]).trigger('change');
                $('#footnote').val(pisa_template[2]).trigger('change');
                $('#ttd_kiri').val(pisa_template[3]).trigger('change');
                $('#ttd_kanan').val(pisa_template[4]).trigger('change');
                $('#watermark').val(pisa_template[5]).trigger('change');
                $('#judul').val(pisa_template[6]).trigger('change');
                $('#tembusan').val(pisa_template[7]).trigger('change');
            });

            $('#confirm_printlhu').on('hidden.bs.modal', function() {
                window.location.reload();
                $('#opsi1').attr('checked', false);
                $('#opsi2').attr('checked', false);
            })
            $('#upload2').click(function() {
                var id_pengajuan = "{{ @$id_pengajuan }}";
                $('#no_berita_acara').val(id_pengajuan);
                var url = "{{ URL('Upload3') }}/lhu" + "/" + id_pengajuan;
                $(location).attr('href', url);

            });

            $('#uploadttd').click(function() {
                var id_pengajuan = "{{ @$id_pengajuan }}";
                $('#no_berita_acara').val(id_pengajuan);
                var url = "{{ URL('Upload') }}/ttd" + "/" + id_pengajuan;
                $(location).attr('href', url);

            });
            $('#upload').click(function() {
                var id_pengajuan = "{{ @$id_pengajuan }}";
                $('#no_berita_acara').val(id_pengajuan);
                $('#uploadfrm').modal('show');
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
                        id_sample: id_sample,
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
            $('.viewlamp').click(function() {
                var id = $(this).get(0).id;
                //alert(val);
                $.ajax({
                    data: {
                        id: id,
                        role: 'cs',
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

                var no_berita_acara = kode_satker;
                var currentTime = new Date()
                var year = currentTime.getFullYear();
                year = year.toString().substr(-2);

                //kode_ba = kode_ba.toString();
                kode_ba = parseInt(kode_ba) + 1;
                //alert(kode_ba);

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

                var kode = "O" + kode_satker + "" + kode_uji + kode_bayar + kode_type + "" + year + kode_ba;

                $("#no_berita_acar").text(kode);
                $('#no_berita_acara').val(kode);

                $('.updateBA').click(function() {
                    var url = "{{ URL('pengajuan/updateBA') }}";
                    var id_pengajuan = "{{ @$id_pengajuan }}";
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
                    } else {
                        alert('Data Tidak Boleh Kosong');

                    }
                });
            });

            $('.del_sample').click(function() {
                alert('Delete kode Sample');
                return false;
            });
            $('.cetkkode2').click(function() {
                //alert('cetakkode');
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var id_sample = $('#id_sample').val();
                var jml = $("[name='jml'] option:selected").val();
                var form = '';
                var url = "{{ URL('form2/') }}/" + id_sample + "/" + jml;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('#print').click(function() {
                //alert('01');
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });
            $('#printk2').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan2') }}/" + id_pengajuan;
                window.open(url, '_blank');
                window.setTimeout(function() {
                    window.location.reload(1);
                }, 1000);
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

            $('#printP').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";
                var menyerahkan = $('#menyerahkan-p').val();
                var footnote_id = $('#footnote-p').val();
                var form = '';
                var url = `{{ URL('form5/penerimaan') }}/${id_pengajuan}?footnoteId=${footnote_id}&menyerahkan=${menyerahkan}`;
                window.open(url, '_blank');
            });

            $('#printlhu2').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ @$id_pengajuan }}";

                var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('.btn_appr').click(function() {
                var urutan = <?php echo $next_urutan; ?>;
                var file_lhu = '<?php echo $file_lhu2; ?>';
                var cek_tte = '<?php echo $cek_tte->cek; ?>';

                if (urutan == 14 && (file_lhu == null || file_lhu == '')) {
                    alert('Upload LHU yang sudah di tanda tangan');
                    return false;
                } else {
                    if (file_lhu == 'TTE') {
                        if (cek_tte == 2) {
                            alert('Silakan Tunggu TTE selesai');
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

            $('.yes_param').click(function() {
                var dt = $('#form_useres').serialize();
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
                var kl_nomor = $('#kl_nomor').val();

                //	alert(dt);

                var url = "{{ URL('sample/edit3') }}";
                $(".yes_param").text("Loading...");
                $(".yes_param").attr("disabled", true);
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

            $('.yes_param2').click(function() {
                //   alert('01');
                var jenis = $('#jenis2').val();
                var id_param = $('#id_param2').val();
                var id = <?php echo $id_pengajuan; ?>;
                $("#yes_param2").attr("disabled", true);

                var url = "{{ URL('kalibrasi/editstore3') }}";
                $.ajax({
                    data: {
                        id_param: id_param,
                        jenis: jenis,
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
                            $("#id_text").html('<b>Success,</b> INPUT SPM');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                        }
                    }
                })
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
                var ada = <?php echo $jml_next; ?>;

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
            $('.tbh_spm').click(function() {
                //alert('01'); 
                var spm = $('#jml_spm').val();
                var id = <?php echo $id_pengajuan; ?>;
                $("#tbh_spm").attr("disabled", true);
                var url = "{{ URL('pengajuan/updateSPM') }}";
                $.ajax({
                    data: {
                        id_pengajuan: id,
                        spm: spm,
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
                            $("#id_text").html('<b>Success,</b> INPUT SPM');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                        }
                    }
                })
            });

            $('.tbh_lab').click(function() {
                var id_sample = $("[name='id_sample'] option:selected").val();
                var id_lab = $("[name='id_lab'] option:selected").val();
                var kl_nomor = $('#kl_nomor').val();
                var id = <?php echo $id_pengajuan; ?>;
                var url = "{{ URL('pengajuan/updateLAB2') }}";
                // if (kl_nomor == '') {
                //     alert('Isi nomor ');
                //     return false
                // }
                $("#tbh_lab").attr("disabled", true);
                $.ajax({
                    data: {
                        id_pengajuan: id,
                        id_sample: id_sample,
                        kl_nomor: kl_nomor,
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
                //alert('01');
                var qty_ppc = $('#qty_ppc').val();
                var jml_hari = $('#jml_hari').val();
                var id = <?php echo $id_pengajuan; ?>;
                var url = "{{ URL('pengajuan/updatePPC2') }}";
                $("#tbh_ppc").attr("disabled", true);
                $.ajax({
                    data: {
                        id_pengajuan: id,
                        qty_ppc: qty_ppc,
                        jml_hari: jml_hari,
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
                            $("#id_text").html('<b>Success,</b> Tambah Petugas');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                                $("#tbh_ppc").attr("disabled", false);
                            });
                        }
                    }
                })
            });

            $('.tbh_sert').click(function() {
                var bsert = $('#bsert').val();
                var id = <?php echo $id_pengajuan; ?>;
                var url = "{{ URL('pengajuan/updateSERT') }}";
                $("#tbh_ppc").attr("disabled", true);
                $.ajax({
                    data: {
                        id_pengajuan: id,
                        bsert: bsert,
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
                                $("#bsert").attr("disabled", false);
                            });
                        }
                    }
                })
            });


            $('.tbh_jdw').click(function() {
                //alert('demo');
                var id = <?php echo $id_pengajuan; ?>;
                var url = "{{ URL('pengajuan/insertJDW') }}";
                var tgl_mulai = $('#tgl_mulai').val();
                var jml_hari = $('#jml_hari').val();
                var tgl_berakhir = $('#tgl_berakhir').val();

                var startDay = new Date(tgl_mulai);
                var endDay = new Date(tgl_berakhir);
                var millisecondsPerDay = 1000 * 60 * 60 * 24;
                var millisBetween = endDay.getTime() - startDay.getTime();
                var days = Math.round(millisBetween / millisecondsPerDay);
                days = days + 1;

                if (tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
                    $("#err_text").html('<b>Jadwal Pulang,</b> Harap di isi dengan benar.');
                    $("#danger-alert").fadeTo(2000, 500).slideUp(500, function() {
                        $("#danger-alert").alert('close');
                    });
                } else {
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
                                    $("#tbh_jdw").attr("disabled", false);
                                });
                            }
                        }
                    })
                }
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

        $(".show_input_nama_ttd").click(function() {
            $("#modalnamattd").modal('show');
        });

        $(".save_nama_ttd_penawaran").click(function() {

            var idPengajuan = <?php echo $id_pengajuan; ?>;
            var namaTttPenawaran = $("#nama_ttd_penawaran").val();

            var data = {
                id_pengajuan: idPengajuan,
                nama_ttd_penawaran: namaTttPenawaran,
                _token: "{{ csrf_token() }}"
            };

            var url = "{{ url('pengajuan/updatenamattdpenawarang') }}"

            console.log(data);

            $.ajax({
                data: data,
                url: url,
                type: "POST",
                success: function(response) {
                    console.log(response);
                    window.location.reload();
                }
            });

            return false;
        });

        $(".unduh_order_excel").click(function() {
            $("#tbn_unduh_order").click();
            return false;
        });
        $('#ttd_kiri').attr('disabled', true);
        // $('#watermark').attr('disabled',true);
        // $('#watermark').val('0').change();
        $("#template").on("change", function() {
            var layanan = $("input[name=opsiLayanan]").val();
            if (this.value == 't1' && layanan == '1') {
                $('#ttd_kiri').attr('disabled', true);
                $('#ttd_kiri').val('0').change();
            } else {
                $('#ttd_kiri').attr('disabled', false);
                // $('#watermark').attr('disabled',false);
            }
        });
        $("#ttd_kiri").on("change", function() {
            var layanan = $("input[name=opsiLayanan]").val();
            if (this.value != '0' ) {
                $('#logo_kiri').attr('disabled', true);
                $('#logo_kiri').val('0').change();
            } else {
                $('#logo_kiri').attr('disabled', false);
                // $('#watermark').attr('disabled',false);
            }
        });


        // $('#watermark').attr('disabled',false);
        // $("input[name=opsiLayanan]").on("change",function(){
        // 	if(this.value == '1'){
        // 		$('#watermark').attr('disabled',false);
        // 	}else{
        // 		$('#watermark').attr('disabled',true);
        // 		$('#watermark').val('0').change();
        // 	}
        // });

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
            $.ajax({
                url: '/kop_surat/list',
                method: 'GET',
                success: function(response) {
                    $('#kop_penawaran').empty();
                    $('#kop_penawaran').append('<option value="0" selected>-Pilih KOP-</option>');
                    $.each(response.data, function(key, value) {
                        $('#kop_penawaran').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/isi_surat/list',
                method: 'GET',
                success: function(response) {
                    $('#isi_penawaran').empty();
                    $('#isi_penawaran').append('<option value="0" selected>-Pilih Isi-</option>');
                    $.each(response.data, function(key, value) {
                        $('#isi_penawaran').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/tembusan/list',
                method: 'GET',
                success: function(response) {
                    $('#tembusan_penawaran').empty();
                    $('#tembusan_penawaran').append('<option value="0">Kosong</option>');
                    $.each(response.data, function(key, value) {
                        $('#tembusan_penawaran').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/keterangan_surat/list',
                method: 'GET',
                success: function(response) {
                    $('#keterangan_penawaran').empty();
                    $('#keterangan_penawaran').append('<option value="0" selected>-Pilih Keterangan-</option>');
                    $.each(response.data, function(key, value) {
                        $('#keterangan_penawaran').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/ttd/list',
                method: 'GET',
                success: function(response) {
                    $('#tte_penawaran').empty();
                    $('#tte_penawaran').append('<option value="0" selected>-Pilih TTE-</option>');
                    $.each(response.data, function(key, value) {
                        $('#tte_penawaran').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/kop_surat/list',
                method: 'GET',
                success: function(response) {
                    $('#kop_kwitansi').empty();
                    $('#kop_kwitansi').append('<option value="0" selected>-Pilih KOP-</option>');
                    $.each(response.data, function(key, value) {
                        $('#kop_kwitansi').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
            $.ajax({
                url: '/ttd/list',
                method: 'GET',
                success: function(response) {
                    $('#tte_kwitansi').empty();
                    $('#tte_kwitansi').append('<option value="0" selected>-Pilih TTE-</option>');
                    $.each(response.data, function(key, value) {
                        $('#tte_kwitansi').append('<option value="' + value.id + '">' + value
                            .nama + '</option>');
                    });
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
        });

		$("#unduh-kaji-ulang").click(function() {
            var id_pengajuan = "{{ $id_pengajuan }}";
            let footnote_id = $('#footnote-kaji').val();
            var url = `{{ URL('form/kaji') }}/${id_pengajuan}?footnoteId=${footnote_id}`;
            window.open(url, '_blank');
        })
    </script>
@endsection
