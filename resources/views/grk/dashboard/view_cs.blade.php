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
            padding: 5px;
        }
    </style>

    <?php
    $jml_sample = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : 0;
    $rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
    ?>

    <div class="modal fade" role="dialog" id="modalana">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tambah Team Jasa Lainnya</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="control-label col-sm-12">Konsultan</label>
                        <div class="col-sm-12">
                            <select name="id_analis" id="id_analis" class="form-control">
                                <option selected value="0" disabled>-- Pilih --</option>
                                @if (!empty($analis))
                                    @foreach ($analis as $analis)
                                        <option value="{{ $analis->id }}"> {{ $analis->id }} - {{ $analis->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-sm-12">Surat Tugas</label>
                        <div class="col-sm-12">
                            <input type="file" name="file_surat_tugas" id="file_surat_tugas" class="form-control" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" role="dialog" id="modalcetak">
        <div class="modal-dialog" style="width:300px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Cetak Barcode Kode Produk</strong></h4>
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
                    <h4 class="modal-title"><strong>Tambah Laboratorium</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <label>Pilih Kode Produk</label>
                    <select name="id_sample" id="id_sample" class="form-control">
                        @if (!empty($sample2))
                            <option selected value="0">-- Pilih Sample --</option>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning tbh_lab" id="tbh_lab">Tambah</button>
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

    <div class="modal fade" role="dialog" id="modaljdw">
        <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Tambah Jadwal Pengambilan Sample</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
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
                    <h4 class="modal-title"><strong>Generate Kode Produk</strong></h4>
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
                    <h4 class="modal-title"><strong>Generate Kode Produk</strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span></button>

                </div>

                <div class="modal-body">
                    <h4 class="text-center text_warning">Generate Kode dengan Nomor Dibawah? (Mohon Dicek Jumlah Fisik
                        Sample yang Diterima!)</h4>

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
                                    echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '"><label >' . $n->name . '</label><br>';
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
    $file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
    $jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
    $bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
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
    //dd($kode_type);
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
    <div class="row">

        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal"
                        enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
                        <div class="table-responsive">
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
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Jenis Layanan VV GRK</label>
                                                    </td>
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
                                                                            data-target="#collapseOne"
                                                                            aria-expanded="true"
                                                                            aria-controls="collapseOne">
                                                                            Informasi Organisasi
                                                                        </button>
                                                                    </h2>
                                                                </div>

                                                                <div id="collapseOne" class="collapse show"
                                                                    aria-labelledby="headingOne"
                                                                    data-parent="#informasi-organisasi">
                                                                    <table
                                                                        class="table table-reponsive table-putih-parent">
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
                                                                            data-target="#collapseTwo"
                                                                            aria-expanded="false"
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
                                                                                    class="form-control-label">
                                                                                    <label>Batasan
                                                                                        Organisasi (organizational
                                                                                        boundary)</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                    class="form-control-label">
                                                                                    <label>Batasan
                                                                                        Pelaporan (reporting
                                                                                        boundary)</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                    class="form-control-label">
                                                                                    <label>Tingkat
                                                                                        Transfer Data</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                    class="form-control-label">
                                                                                    <label>Tingkat
                                                                                        Jaminan (level of assurance)</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                                                    <th
                                                                                                        style="text-align:center;">
                                                                                                        Kategori dan Sub
                                                                                                        kategori
                                                                                                    </th>
                                                                                                    <th
                                                                                                        style="text-align:center;">
                                                                                                        Sumber Emisi/Serapan
                                                                                                    </th>
                                                                                                    <th
                                                                                                        style="text-align:center;">
                                                                                                        Jumlah
                                                                                                        Emisi/Serapan*
                                                                                                        (ton
                                                                                                        CO<small>2</small>e)
                                                                                                    </th>
                                                                                                    <th
                                                                                                        style="text-align:center;">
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
                                                                        <button
                                                                            class="btn btn-link btn-block text-left collapsed"
                                                                            type="button" data-toggle="collapse"
                                                                            data-target="#collapseThree"
                                                                            aria-expanded="false"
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
                                                                                <td width="50%"
                                                                                    class="form-control-label">
                                                                                    <label>Apakah
                                                                                        perusahaan telah mempekerjakan
                                                                                        konsultan
                                                                                        dalam membantu mempersiapkan
                                                                                        inventarisasi dan pelaporan emisi
                                                                                        GRK
                                                                                        perusahaan?</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
                                                                                    <label>
                                                                                        :</label>
                                                                                </td>
                                                                                <td class="form-control-label">
                                                                                    @if (!empty($pengajuan->grk->konsultan_nama) || !empty($pengajuan->grk->konsultan_institusi))
                                                                                        <div class="row">
                                                                                            <div class="col-3">Konsultan
                                                                                            </div>
                                                                                            <div class="col-1">:</div>
                                                                                            <div class="col">
                                                                                                {{ $pengajuan->grk->konsultan_nama }}
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-3">Institusi
                                                                                            </div>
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
                                                                                <td width="50%"
                                                                                    class="form-control-label">
                                                                                    <label>Apakah
                                                                                        perusahaan menyampaikan informasi
                                                                                        terkait
                                                                                        GRK kepada pihak eksternal?</label>
                                                                                </td>
                                                                                <td width="2%"
                                                                                    class="form-control-label">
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
                                                                            data-target="#collapseFour"
                                                                            aria-expanded="false"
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

                                                <tr>
                                                    <td colspan="3" align="left" class="form-control-label">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">Dokumen</th>
                                                                    <th scope="col"></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="needs-validation">
                                                                @if (isset($pengajuan->grk_document['dokumen_sph_spk']))
                                                                    @foreach ($pengajuan->grk_document['dokumen_sph_spk'] as $dokumen_spk_sph)
                                                                        <tr>
                                                                            <td width="40%"
                                                                                id="{{ $dokumen_spk_sph->document_name }}">
                                                                                {{ $dokumen_spk_sph->document_name == 'dokumen_sph' ? 'SPH' : 'SPK' }}
                                                                            </td>
                                                                            <td width="20%">
                                                                                <a href="{{ URL::to('/files/' . $dokumen_spk_sph->filename) }}"
                                                                                    target="_blank">
                                                                                    <i class="fa fa-download"></i>
                                                                                    {{ $dokumen_spk_sph->filename }}
                                                                                </a>
                                                                                @if ($pengajuan->next_urutan == 4 && $dokumen_spk_sph->document_name == 'dokumen_sph')
                                                                                    <input type="file"
                                                                                        accept="application/pdf,image/*"
                                                                                        name="dokumenSPH"
                                                                                        class="form-control-file file-input dokumen-sph"
                                                                                        id="dokumen-sph" required>
                                                                                    <div class="invalid-feedback"
                                                                                        style="color: red;">Harap isi
                                                                                        file
                                                                                        SPH
                                                                                    </div>
                                                                                @elseif ($pengajuan->next_urutan == 9 && $dokumen_spk_sph->document_name == 'dokumen_spk')
                                                                                    <input type="file"
                                                                                        accept="application/pdf,image/*"
                                                                                        name="dokumenSPK"
                                                                                        class="form-control-file file-input dokumen-spk"
                                                                                        id="dokumen-spk" required>
                                                                                    <div class="invalid-feedback"
                                                                                        style="color: red;">
                                                                                        Harap isi file SPK
                                                                                    </div>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif
                                                                @if ($pengajuan->next_urutan == 4 || $pengajuan->next_urutan == 9)
                                                                    <form method="POST" id="form-upload-sph">
                                                                        @csrf
                                                                        @if ($pengajuan->next_urutan == 4 && !isset($pengajuan->grk_document['dokumen_sph_spk']))
                                                                            <tr>
                                                                                <td width="40%">SPH</td>
                                                                                <td width="20%">
                                                                                    <input type="file"
                                                                                        accept="application/pdf,image/*"
                                                                                        name="dokumenSPH"
                                                                                        class="form-control-file file-input dokumen-sph"
                                                                                        id="dokumen-sph" required>
                                                                                    <div class="invalid-feedback"
                                                                                        style="color: red;">Harap isi
                                                                                        file
                                                                                        SPH
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        <?php
                                                                        $spk = [];
                                                                        if (isset($pengajuan->grk_document['dokumen_sph_spk'])) {
                                                                            $spk = collect($pengajuan->grk_document['dokumen_sph_spk'])->where('document_name', 'dokumen_spk')->first();
                                                                        }
                                                                        ?>
                                                                        @if ($pengajuan->next_urutan == 9 && empty($spk))
                                                                            <tr>
                                                                                <td width="40%">SPK</td>
                                                                                <td width="20%">
                                                                                    <input type="file"
                                                                                        accept="application/pdf,image/*"
                                                                                        name="dokumenSPK"
                                                                                        class="form-control-file file-input dokumen-spk"
                                                                                        id="dokumen-spk" required>
                                                                                    <div class="invalid-feedback"
                                                                                        style="color: red;">
                                                                                        Harap isi file SPK
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        <tr>
                                                                            <td colspan="2">
                                                                                <button type="button"
                                                                                    class="btn btn-primary upload-sph float-right">
                                                                                    Upload
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    </form>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <!-- Tim Jasa Lainnya -->
                                                @if ($pengajuan->next_urutan >= 9)
                                                    <tr style="background-color:#ddd!important">
                                                        <td colspan="3" align="left" class="form-control-label">
                                                            Team Jasa Lainnya
                                                        </td>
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
                                                                                    Keterangan
                                                                                    Jasa Lainnya</th>
                                                                                <th style="text-align:center; width:15%">
                                                                                    Parameter
                                                                                </th>
                                                                                @if (
                                                                                    (in_array($pengajuan->next_urutan, [9]) && Session::get('_AKSES') == 'cs') ||
                                                                                        (in_array($pengajuan->next_urutan, [10]) && Session::get('_AKSES') == 'koorlab'))
                                                                                    <th
                                                                                        style="text-align:center; width:3%">
                                                                                        Team
                                                                                        Jasa Lainnya</th>
                                                                                @endif
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            $i = 1;
                                                                            if (!empty($parameter_uji)) {
                                                                                foreach ($parameter_uji as $h) {
                                                                                    $info2 = $h->id;
                                                                            
                                                                                    if ($h->st == 2 || $h->st == 4) {
                                                                                        $stat = 'Approve';
                                                                                    } elseif ($h->st == 3 || $h->st == 5) {
                                                                                        $stat = 'Reject';
                                                                                    } else {
                                                                                        $stat = 'Sedang Proses';
                                                                                    }
                                                                            
                                                                                    echo '<tr>';
                                                                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                                                                    echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
                                                                                    echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
                                                                            
                                                                                    if ((in_array($pengajuan->next_urutan, [9]) && Session::get('_AKSES') == 'cs') || (in_array($pengajuan->next_urutan, [10]) && Session::get('_AKSES') == 'koorlab')) {
                                                                                        echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn-block btn_analis"><i class="fa fa-check"></i> Pilih Team</button></td>';
                                                                                    }
                                                                            
                                                                                    echo '</tr>';
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <!-- Tabel 2 -->
                                                            <div class="card-text">
                                                                <div class="table-responsive">
                                                                    <table id="example88" class="table table-bordered">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center; width:1%">No.
                                                                                </th>
                                                                                <th style="text-align:center; width:10%">
                                                                                    Parameter
                                                                                </th>
                                                                                <th style="text-align:center; width:15%">
                                                                                    Tim Jasa
                                                                                    Lainnya</th>
                                                                                @if (
                                                                                    (in_array($pengajuan->next_urutan, [9]) && Session::get('_AKSES') == 'cs') ||
                                                                                        (in_array($pengajuan->next_urutan, [10]) && Session::get('_AKSES') == 'koorlab'))
                                                                                    <th
                                                                                        style="text-align:center; width:2%">
                                                                                        Action
                                                                                    </th>
                                                                                @endif
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            $i = 0;
                                                                            if (!empty($pic_ppc)) {
                                                                                // Set rowspan group no
                                                                                $paramGrop = null;
                                                                                $paramGrop2 = null;
                                                                                $rowspanGroup = [];
                                                                                $rowspanGroupNo = 0;
                                                                            
                                                                                foreach ($pic_ppc as $index => $item) {
                                                                                    $rowspanGroupNo = $item->id_param != $paramGrop2 ? 1 : $rowspanGroupNo + 1;
                                                                                    $rowspanGroup[$item->id_param] = $rowspanGroupNo;
                                                                                    $paramGrop2 = $item->id_param;
                                                                                }
                                                                                // END ## Set rowspan group no
                                                                            
                                                                                foreach ($pic_ppc as $h) {
                                                                                    $info1 = $h->id_tr;
                                                                                    $suratTugas = '';
                                                                                    $i = $h->id_param != $paramGrop ? $i + 1 : $i;
                                                                                    $kriteriaUji = $h->id_param != $paramGrop ? $h->kriteria_uji : '';
                                                                                    $kriteriaNo = $h->id_param != $paramGrop ? $i : '';
                                                                            
                                                                                    if (!is_null($h->file_surat_tugas)) {
                                                                                        $suratTugas_path = URL::to('/') . '/surat_tugas/' . $h->file_surat_tugas;
                                                                                        $suratTugas = '<div class="mt-1"><a href="' . $suratTugas_path . '" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-download"></i> Surat Tugas</a></div>';
                                                                                    }
                                                                            
                                                                                    echo '<tr>';
                                                                                    if ($h->id_param != $paramGrop) {
                                                                                        echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
                                                                                        echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
                                                                                    }
                                                                                    echo '<td style="vertical-align: top;">' . $h->name . '<div class="mb-1"></div>' . $suratTugas . $tipe . '</td>';
                                                                            
                                                                                    if ((in_array($pengajuan->next_urutan, [9]) && Session::get('_AKSES') == 'cs') || (in_array($pengajuan->next_urutan, [10]) && Session::get('_AKSES') == 'koorlab')) {
                                                                                        echo '<td style="vertical-align: top;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn-block btn_delete_param"><i class="fa fa-trash"></i> Delete</button></td>';
                                                                                    }
                                                                            
                                                                                    echo '</tr>';
                                                                                    $paramGrop = $h->id_param;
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
                                                @if ($pengajuan->next_urutan >= 12)
                                                    <tr style="background-color:#ddd!important">
                                                        <td colspan="3" align="left" class="form-control-label">
                                                            Hasil Jasa Lainnya
                                                        </td>
                                                    </tr>
                                                    <tr style="vertical-align:middle;">
                                                        <td width="100%" colspan="3">
                                                            @if ($pengajuan->next_urutan >= 12 && !is_null($hasil_jasa_lainnya_exist))
                                                                @if (!is_null($hasil_jasa_lainnya_exist->file_draft_hasil_konsultasi))
                                                                    <a href="{{ URL::to('/') }}/hasil_konsultasi/{{ $hasil_jasa_lainnya_exist->file_draft_hasil_konsultasi }}"
                                                                        target="_blank" class="btn btn-default">
                                                                        <i class="fa fa-download"></i> Draft Hasil Jasa
                                                                        Lainnya
                                                                    </a>
                                                                @endif
                                                                @if (!is_null($hasil_jasa_lainnya_exist->file_berita_acara))
                                                                    <a href="{{ URL::to('/') }}/hasil_konsultasi/{{ $hasil_jasa_lainnya_exist->file_berita_acara }}"
                                                                        target="_blank" class="btn btn-default">
                                                                        <i class="fa fa-download"></i> Berita Acara Jasa
                                                                        Lainnya
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if ($pengajuan->next_urutan >= 16 && !is_null($hasil_jasa_lainnya_exist->file_final_hasil_konsultasi))
                                                                @if (!is_null($hasil_jasa_lainnya_exist->file_final_hasil_konsultasi))
                                                                    <a href="{{ URL::to('/') }}/hasil_konsultasi/{{ $hasil_jasa_lainnya_exist->file_final_hasil_konsultasi }}"
                                                                        target="_blank" class="btn btn-default">
                                                                        <i class="fa fa-download"></i> Laporan Akhir Jasa
                                                                        Lainnya
                                                                    </a>
                                                                @endif
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <!-- END ## Hasil Jasa Lainnya -->

                                                <tr style="vertical-align:middle;">
                                                    <td width="100%" align="right" colspan="3"
                                                        class="form-control-label">
                                                        @if ($oto->lhu == 1)
                                                            <table id="example88"
                                                                class="table table-bordered table-striped">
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
                                <tr>
                                    <td>
                                        @if (!empty($role_urutan))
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
                                                    <!-- <button type="button" class="btn btn-success btn_appr"><i
                                                                                        class="fa fa-check"></i> Approve</button> -->
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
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
                                    <input type="radio" name="opsiLayanan" id="opsi1" value="1"
                                        checked="checked">
                                    Satu Lembar
                                </label>
                            </div>
                            <div class="radio-inline">
                                <label>
                                    <input type="radio" name="opsiLayanan" id="opsi2" value="2">
                                    Berdasarkan Kode Produk<br>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{ $id_pengajuan }}">
                            <div class="form-group">
                                <label><br>Pilih Kode Produk</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kodesample" id="kodesample" class="form-control">
                                    @if (!empty($sample))
                                        @foreach ($sample as $l2)
                                            <option id="{{ $l2->id_sample }}" value="{{ $l2->id_sample }}">
                                                {{ $l2->kode_sample }} | {{ $l2->ket_sample }}</option>
                                        @endforeach
                                    @endif
                                </select>

                                <label><br>Pilih Template</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="template" id="template" class="form-control">
                                    <option id="t2" value="t2">Cap Basah</option>
                                    <option id="t1" value="t1">Elektronik</option>
                                </select>

                                <label><br>Pilih KOP</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kop" id="kop" class="form-control">
                                    @if (!empty($kop))
                                        @foreach ($kop as $data)
                                            <option value="{{ $data->kop }}">{{ $data->nama }}</option>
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

    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script>
        $(document).ready(function() {
            var date_now = '<?php echo date('d/m/Y'); ?>';

            // Jasa Lainnya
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

                $('.tbh_analis').click(function() {
                    var url = "{{ URL('pengajuan4/updateanalis') }}";
                    var id_pengajuan = "{{ $id_pengajuan }}";
                    var id_analis2 = $("[name='id_analis'] option:selected").val();
                    var file_surat_tugas = $("#file_surat_tugas").prop("files")[0];

                    var formData = new FormData();
                    formData.append("_token", "{{ csrf_token() }}");
                    formData.append("id", id_prm);
                    formData.append("id_analis", id_analis2);
                    formData.append("id_pengajuan", id_pengajuan);
                    formData.append("file_surat_tugas", file_surat_tugas);

                    $.ajax({
                        type: "POST",
                        url: url,
                        data: formData,
                        dataType: "json",
                        cache: false,
                        contentType: false,
                        processData: false,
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

            $(".btn_delete_param").click(function() {
                var id = $(this).attr('id');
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
            // END ## Jasa Lainnya

            // Hasil Jasa Lainnya
            $('.action-save-hasil_jasa_lainnya').click(function() {
                var url = "{{ URL('DataPengajuan8/uploadhasilkonsultasi') }}";

                var file_draft_hasil_jasa_lainnya = $("#he-file_draft_hasil_jasa_lainnya").prop("files")[0];
                var file_berita_acara = $("#he-file_berita_acara").prop("files")[0];

                var formData = new FormData();
                formData.append("_token", "{{ csrf_token() }}");
                formData.append("id_uji", "{{ $id_pengajuan }}");
                formData.append("file_draft_hasil_konsultasi", file_draft_hasil_jasa_lainnya);
                formData.append("file_berita_acara", file_berita_acara);

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    dataType: "json",
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == true) {
                            $("#id_text").html(
                                '<b>Success,</b>hasil Jasa Lainnya berhasil disimpan.');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                        } else {
                            alert(response.data);
                        };
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });

            $('.action-save-hasil_jasa_lainnya_2').click(function() {
                var url = "{{ URL('DataPengajuan8/uploadhasilkonsultasi2') }}";

                var file_final_hasil_jasa_lainnya = $("#he-file_final_hasil_jasa_lainnya").prop("files")[0];

                var formData = new FormData();
                formData.append("_token", "{{ csrf_token() }}");
                formData.append("id_uji", "{{ $id_pengajuan }}");
                formData.append("file_final_hasil_konsultasi", file_final_hasil_jasa_lainnya);

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    dataType: "json",
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == true) {
                            $("#id_text").html(
                                '<b>Success,</b>hasil Jasa Lainnya berhasil disimpan.');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });
                        } else {
                            alert(response.data);
                        };
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });
            });
            // END ## Hasil Jasa Lainnya

            $('.tambahparam').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";
                var url = "{{ URL('parameteruji8') }}/" + id_pengajuan;
                $("#submit").attr("disabled", false);
                window.open(url, '_self');

            });

            // $('#tgl_mulai').datetimepicker({
            //     dayOfWeekStart: 1,
            //     changeYear: false,
            //     timepicker: false,
            //     scrollInput: false,
            //     //format:'y-m-d',
            //     //format:'Y/m/d',
            //     lang: 'en',
            //     minDate: date_now
            // });

            // $('#tgl_berakhir').datetimepicker({
            //     dayOfWeekStart: 1,
            //     changeYear: false,
            //     timepicker: false,
            //     scrollInput: false,
            //     //format:'d-m-Y',
            //     //format:'Y/m/d',
            //     lang: 'en',
            //     minDate: date_now
            // });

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

            $('.tambahsert').click(function() {
                $('#modalsert').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modalsert').modal('show');
            });

            $('.tambahjdw').click(function() {

                $('#modaljdw').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#modaljdw').modal('show');

            });

            $('.x_sample').click(function() {
                $('#gen_kode').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#gen_kode').modal('show');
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

            $('#printlhu').click(function() {
                //alert('01');	
                $('#confirm_printlhu').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#confirm_printlhu').modal('show');

                $('.printlhu3').click(function() {
                    var opsi = $('input[name="opsiLayanan"]:checked').val();
                    var kodesample = $('#kodesample').val();
                    var template = $('#template').val();
                    var id_pengajuan = "{{ $id_pengajuan }}";
                    var kop = $('#kop').val();
                    const myArray = kop.split(".");

                    if (opsi == 2) {
                        if (template == 't1') {
                            var url = "{{ URL('form3/hasil_uji') }}/" + kodesample + "/" +
                                template + "&" + myArray[0] + "&" + myArray[1];
                            window.open(url, '_blank');
                        } else {
                            var url = "{{ URL('form3/hasil_uji2') }}/" + kodesample + "/" +
                                template + "&" + myArray[0] + "&" + myArray[1];
                            window.open(url, '_blank');
                        }
                    } else {
                        var url = "{{ URL('form4/hasil_uji') }}/" + id_pengajuan + "/" + template +
                            "&" + myArray[0] + "&" + myArray[1];
                        window.open(url, '_blank');
                    }
                });
            });

            $('#upload2').click(function() {
                var id_pengajuan = "{{ $id_pengajuan }}";
                $('#no_berita_acara').val(id_pengajuan);
                var url = "{{ URL('Upload') }}/lhu" + "/" + id_pengajuan;
                $(location).attr('href', url);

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

                var no_berita_acara = kode_satker;
                var currentTime = new Date()
                var year = currentTime.getFullYear();
                year = year.toString().substr(-2);

                //kode_ba = kode_ba.toString();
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

                var kode = "O" + kode_satker + "" + kode_uji + kode_bayar + kode_type + "" + year + kode_ba;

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
                var id_pengajuan = "{{ $id_pengajuan }}";
                var id_sample = $('#id_sample').val();
                var jml = $("[name='jml'] option:selected").val();
                var form = '';
                var url = "{{ URL('form2/') }}/" + id_sample + "/" + jml;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('#print').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('#printk').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/ik') }}/" + id_pengajuan;
                window.open(url, '_blank');
            });
            $('#printP').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";
                var form = '';
                var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
                window.open(url, '_blank');
            });
            $('#printlhu2').click(function() {
                var akses = "{{ $akses }}";
                var id_pengajuan = "{{ $id_pengajuan }}";

                var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
                //var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
                window.open(url, '_blank');
            });

            $('.btn_appr').click(function() {
                if ('{{ $pengajuan->next_urutan }}' == 4 && $('#dokumen_sph').length == 0) {
                    const sphFile = $('#dokumen-sph')[0];
                    if (!sphFile.files.length) {
                        alert('File SPH harus diupload terlebih dahulu');
                        return false;
                    }
                }

                if ('{{ $pengajuan->next_urutan }}' == 9 && $('#dokumen_spk').length == 0) {
                    const spkFile = $('#dokumen-spk')[0];
                    if (!spkFile.files.length) {
                        alert('File SPK harus diupload terlebih dahulu');
                        return false;
                    }
                }

                var urutan = <?php echo $next_urutan; ?>;
                var file_lhu = <?php echo $file_lhu; ?>;

                $('#confirm_appr').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('.next_approver_error').text('');
                $("#confirm_appr").modal('show');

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
    </script>
@endsection
