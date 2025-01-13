@extends('layouts/app')
@section('title','Tarif Simponi')
@section('judul_utama','Tarif Simponi')
@section('judul_sub','List')

@section('isi')

<!-- daterange picker -->
<link rel="stylesheet" href=" {{url('lte/plugins/daterangepicker/daterangepicker.css')}}">
<!-- iCheck for checkboxes and radio inputs -->
<link rel="stylesheet" href=" {{url('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
<!-- Bootstrap Color Picker -->
<link rel="stylesheet" href=" {{url('lte/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css')}} ">
<!-- Tempusdominus Bbootstrap 4 -->
<link rel="stylesheet" href=" {{url('lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}} ">
<!-- Select2 -->
<link rel="stylesheet" href=" {{url('lte/plugins/select2/css/select2.min.css')}} ">
<link rel="stylesheet" href=" {{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}} ">
<!-- Bootstrap4 Duallistbox -->

<style type="text/css">
	.row * {
		box-sizing: border-box;
	}
	.kotak_judul {
		 border-bottom: 1px solid #fff;
		 padding-bottom: 2px;
		 margin: 0;
	}
	.box-header {
		color: #444;
		display: block;
		padding: 10px;
		position: relative;
	}
	.breadcrumb{
		float:right;
		background:transparent;
	}
</style>

    <div class="box box-success">
        <div class="box-header">
            <a href="#">
                @if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan')
                    <button class="btn btn-success tambah">
                            <i class="fa fa-plus"></i> Tambah Tarif - BLU
                    </button>
                @endif
            </a>

            <a href="#">
                <button class="btn btn-success show_modal_import" style="display: none;">
                    <i class="fa fa-upload"></i> Import Tarif
                </button>
            </a>
        </div>
        <div class="card-body">

            <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>

            <div class='alert alert-danger alert-dismissable' id="error-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text_error"><b>Welcome</b></div>
            </div>

            <div class="card">
                <div class="card-header">
                     <h4>Tarif</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" id="tbl_tarif">
                        <thead>
                            <tr>
                                <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                                <th>No</th>                                        
                                <th>Kode</th>                              
                                						
                                <th>Simponi</th>
                                <th>Harga</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php $x=1; ?>
                        @foreach ($layanan as $tariff)
                            <tr>
                                <td class="td-toggle-details pos-rel">
                       			    <div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		    </td>
                                <th>{{$x}}</th>                                       
                                <td>{{$tariff->KDTARIF}}</td>                 
								<td>Parameter :{{$tariff->TURAIAN}}</td>
                                <td>
                                 Harga : Rp. {{ number_format($tariff->JMLTARIF, 0,",",".") }}                           
                                </td>
                            </tr>
                            <?php $x++; ?>
                        @endforeach
                        </tbody>

                    </table>
                    </div>
                    
                </div>
            </div> 
        </div>
    </div>

    <!-- Modal tambah tarif-->
    <div class="modal fade" id="tambah_tarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Tarif</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}

                    <div class="form-group">
                        <label for="id_jenis_alat_dan_mesin">Jenis Tarif
                        </label>
                        <select name="id_jenis_tarif" type="text" class="form-control select2" style="width: 100%;" id="id_jenis_tarif">
                            <?php $i=0; ?>
                            @foreach ($jenisTarif as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih jenis tarif</option>
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span id="error_id_jenis_tarif" style="display: none;" class="text-danger"><b>Jenis tarif harus dipilih</b></span>
                    </div>

                    <div class="form-group">
                        <label for="uraian">Kode Tarif</label>
                        <input name="id_kode_parameter_uji" type="number" class="form-control" id="id_kode_parameter_uji">
                        <span style="font-size: 10px;"> 7 digit kode awal merupakan id kode kategori uji</span>
                        <br/>
                        <span id="error_id_kode_parameter_uji" style="display: none;" class="text-danger"><b>Id kode parameter uji harus di isi</b></span>
                        <script>
                            var jenisTarif = JSON.parse('<?php echo json_encode($jenisTarif); ?>');
                            console.log(jenisTarif);
                            $("#id_jenis_tarif").on('change', function(){
                                console.log("id : ");
                                console.log($(this).val());
                                for(var x=0; x < jenisTarif.length ; x++){
                                    console.log("loop--1")
                                    if($(this).val() == jenisTarif[x].id){
                                        $("#id_kode_parameter_uji").val(jenisTarif[x].id_kode_kategori_uji);
                                        break;
                                    }else{
                                        $("#id_kode_parameter_uji").val("");
                                    }
                                }
                            });
                        </script>
                    </div>

                    <div class="form-group">
                        <label for="uraian">Id Tarif Kemenkeu</label>
                        <input name="id_tarif_kemenkeu" type="number" class="form-control" id="id_tarif_kemenkeu">
                        <span id="error_id_tarif_kemenkeu" style="display: none;" class="text-danger"><b>Id Tarif Kemenkeu harus di isi</b></span>
                    </div>

                    <div class="form-group">
                        <label for="uraian">Uraian</label>
                        <input name="uraian" type="text" class="form-control" id="uraian">
                        <span id="error_uraian" style="display: none;" class="text-danger"><b>Uraian harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input name="satuan" type="text" class="form-control" id="satuan">
                        <span id="error_satuan" style="display: none;" class="text-danger"><b>Satuan harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_tarif">Harga Tarif</label>
                        <input name="jumlah_tarif" type="text" class="form-control" id="jumlah_tarif">
                        <span id="error_jumlah_tarif" style="display: none;" class="text-danger"><b>Harga tarif harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="status_pengajuan_tarif">Status</label>
                        <select name="status" id="status_pengajuan_tarif" class="select2">
                            <option value="1" selected>Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                        <span id="error_status_pengajuan_tarif" style="display: none;" class="text-danger"><b>Status tarif harus di isi</b></span>
                    </div>
                    {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}
                {{-- </form> --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary simpan">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- modal confir delete -->
    <div class="modal fade" tabindex="-1" id="knfm_delete">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Konfirmasi Hapus</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Yakin Akan dihapus?</p>
              <input type="hidden" id="id_tarif">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit tarif-->
    <div class="modal fade" id="edit_tarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Tarif</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}
                    <input name="id" type="text" class="form-control" id="edit_id">
                    <div class="form-group">
                        <label for="uraian">Kode Simponi</label>
                        <input name="KODE_PARAM" type="" class="form-control" id="KODE_PARAM">
                        <span id="error_edit_id_tarif_kemenkeu" style="display: none;" class="text-danger"><b>Kode Simponi</b></span>
                    </div>
                                   
                    <div class="form-group">
                        <label for="edit_jumlah_tarif">Harga Tarif</label>
                        <input name="harga_tarif" type="text" class="form-control" id="edit_jumlah_tarif">
                        <span id="error_edit_jumlah_tarif" style="display: none;" class="text-danger"><b>Harga tarif harus di isi</b></span>
                    </div>        
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary btn_edit">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

     <!-- modal confirm pengajuan tarif -->
    <div class="modal fade" tabindex="-1" id="knfm_delete_pengajuan_tarif">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Konfirmasi Hapus Pengajuan Tarif</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Yakin Akan dihapus?</p>
              <input type="hidden" id="id_pengajuan_tarif">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_pengajuan_tarif">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit pengajuan tarif-->
    <div class="modal fade" id="edit_pengajuan_tarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Pengajuan Tarif</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit_pengajuan" autocomplete="off">
                    {{ csrf_field() }}

                    <input name="id" type="hidden" class="form-control" id="edit_id_pengajuan_tarif">

                    <div class="form-group">
                        <label for="id_jenis_alat_dan_mesin">Jenis Tarif
                        </label>
                        <select name="id_jenis_tarif" type="text" class="form-control select2" style="width: 100%;" id="edit_pengajuan_id_jenis_tarif">
                            <?php $i=0; ?>
                            @foreach ($jenisTarif as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih jenis tarif</option>
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span id="error_edit_id_jenis_tarif" style="display: none;" class="text-danger"><b>Jenis tarif harus dipilih</b></span>
                    </div>
                    <div class="form-group">
                        <label for="uraian">Kode Tarif</label>
                        <input name="id_kode_parameter_uji" type="number" class="form-control" id="edit_pengajuan_id_kode_parameter_uji">
                        <span style="font-size: 10px;"> 7 digit kode awal merupakan id kode kategori uji</span>
                        <br/>
                        <span id="error_edit_id_kode_parameter_uji" style="display: none;" class="text-danger"><b>Id kode parameter uji harus di isi</b></span>
                        <!-- {{-- <script> --}}
                            {{-- console.log(jenisTarif);
                            $("#edit_id_jenis_tarif").on('change', function(){
                                console.log("id : ");
                                console.log($(this).val());
                                for(var x=0; x < jenisTarif.length ; x++){
                                    console.log("loop--1")
                                    if($(this).val() == jenisTarif[x].id){
                                        $("#edit_id_kode_parameter_uji").val(jenisTarif[x].id_kode_kategori_uji);
                                        break;
                                    }else{
                                        $("#edit_id_kode_parameter_uji").val("");
                                    }
                                }
                            });
                        </script> --}} -->
                    </div>
                    <div class="form-group">
                        <label for="uraian">Id Tarif Kemenkeu</label>
                        <input name="id_tarif_kemenkeu" type="number" class="form-control" id="edit_pengajuan_id_tarif_kemenkeu">
                        <span id="error_edit_id_tarif_kemenkeu" style="display: none;" class="text-danger"><b>Id Tarif Kemenkeu harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_uraian">Uraian</label>
                        <input name="uraian" type="text" class="form-control" id="edit_pengajuan_uraian">
                        <span id="error_edit_uraian" style="display: none;" class="text-danger"><b>Uraian harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_satuan">Satuan</label>
                        <input name="satuan" type="text" class="form-control" id="edit_pengajuan_satuan">
                        <span id="error_edit_satuan" style="display: none;" class="text-danger"><b>Satuan harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_jumlah_tarif">Harga Tarif</label>
                        <input name="harga_tarif" type="text" class="form-control" id="edit_pengajuan_jumlah_tarif">
                        <span id="error_edit_jumlah_tarif" style="display: none;" class="text-danger"><b>Harga tarif harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_status_pengajuan_tarif">Status</label>
                        <select name="status" id="edit_status_pengajuan_tarif" class="select2">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                        <span id="error_edit_status_pengajuan_tarif" style="display: none;" class="text-danger"><b>Status tarif harus di isi</b></span>
                    </div>
                    {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}
                {{-- </form> --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary btn_edit_pengajuan">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- modal info pengajuan tarif -->
    <div class="modal fade" tabindex="-1" id="info_pengajuan_tarif">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Info pengajuan tarif</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label for="info_pengajuan_id_jenis_tarif">Jenis Tarif
                    </label>
                    <select name="id_jenis_tarif" type="text" class="form-control select2" style="width: 100%;" id="info_pengajuan_id_jenis_tarif">
                        <?php $i=0; ?>
                        @foreach ($jenisTarif as $item)
                            @if ($i == 0)
                                <option value="0" selected>Pilih jenis tarif</option>
                                <option value="{{$item->id}}">{{$item->nama}}</option>
                            @else
                                <option value="{{$item->id}}">{{$item->nama}}</option>
                            @endif

                            <?php $i++; ?>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="info_pengajuan_id_kode_parameter_uji">Kode Tarif</label>
                    <input name="id_kode_parameter_uji" type="number" class="form-control" id="info_pengajuan_id_kode_parameter_uji">
                    <span style="font-size: 10px;"> 7 digit kode awal merupakan id kode kategori uji</span>
                    <br/>

                </div>
                <div class="form-group">
                    <label for="info_pengajuan_id_tarif_kemenkeu">Id Tarif Kemenkeu</label>
                    <input name="id_tarif_kemenkeu" type="number" class="form-control" id="info_pengajuan_id_tarif_kemenkeu">

                </div>
                <div class="form-group">
                    <label for="info_pengajuan_uraian">Uraian</label>
                    <input name="uraian" type="text" class="form-control" id="info_pengajuan_uraian">

                </div>
                <div class="form-group">
                    <label for="info_pengajuan_satuan">Satuan</label>
                    <input name="satuan" type="text" class="form-control" id="info_pengajuan_satuan">

                </div>
                <div class="form-group">
                    <label for="info_pengajuan_jumlah_tarif">Harga Tarif</label>
                    <input name="harga_tarif" type="text" class="form-control" id="info_pengajuan_jumlah_tarif">

                </div>
                <div class="form-group">
                    <label for="info_status_pengajuan_tarif">Status</label>
                    <select name="status" id="info_status_pengajuan_tarif" class="select2">
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                    <span id="error_info_status_pengajuan_tarif" style="display: none;" class="text-danger"><b>Status tarif harus di isi</b></span>
                </div>

                <div class="form-group">
                    <label for="info_pengajuan_catatan_pjt">Catatan PJT</label>
                    <textarea class="form-control" id="info_pengajuan_catatan_pjt"></textarea>
                </div>

                <div class="form-group">
                    <label for="info_pengajuan_catatan_kepala_balai">Catatan Kepala Balai</label>
                    <textarea class="form-control" id="info_pengajuan_catatan_kepala_balai"></textarea>
                </div>
            </div>
            <div class="modal-footer">
              {{-- <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_pengajuan_tarif">Ya</button> --}}
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
    </div>

    <!-- modal import tarif -->
    <div class="modal fade" tabindex="-1" id="import_file">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Import tarif</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form>
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="file_excel">File tarif excel .xlsx</label>
                        {{-- <input name="gambar" type="file" class="form-control-file" id="gambar" accept=".jpeg, .png, .jpg"> --}}
                        <div class="input-group">
                            <div class="custom-file">
                              <input name="file" type="file" class="custom-file-input" id="file_excel" accept=".xlsx" required>
                              <label class="custom-file-label" for="file_excel">Pilih file .xlsx</label>
                            </div>
                        </div>
                    </div>
                    <input class="btn btn-success float-right submit_import_file" value="Import File" />
                </form>
            </div>
            <div class="modal-footer">
              {{-- <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete">Ya</button> --}}
            </div>
          </div>
        </div>
    </div>

    <!-- Select2 -->
<script src=" {{url('lte/plugins/select2/js/select2.full.min.js')}} "></script>
<!-- Bootstrap4 Duallistbox -->
<script src=" {{url('lte/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}} "></script>
<!-- InputMask -->
<script src=" {{url('lte/plugins/moment/moment.min.js')}} "></script>
<script src=" {{url('lte/plugins/inputmask/min/jquery.inputmask.bundle.min.js')}}"></script>
<!-- date-range-picker -->
<script src=" {{url('lte/plugins/daterangepicker/daterangepicker.js')}}"></script>
<!-- bootstrap color picker -->
<script src=" {{url('lte/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{url('lte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Bootstrap Switch -->
<script src="{{url('lte/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
<!-- bs-custom-file-input -->
<script src="{{url('lte/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>

<script type="text/javascript">

    // var dataTarif = JSON.parse('<?php echo json_encode($tarif); ?>');
    // console.log(dataTarif);
    $(document).ready(function () {
        bsCustomFileInput.init();

        $('#tbl_tarif').dataTable({responsive:true});
        $('#tbl_pengajuan_tarif').dataTable({responsive:true});
    });

    
    
    $("#success-alert").hide();
    $("#error-alert").hide();
    $("input").attr("autocomplete", "off");

    $(".select2").select2();


    $('.tambah').click(function(){
        $('#tambah_tarif').modal('show');
        $("#error_id_jenis_tarif").hide();
        $("#error_uraian").hide();
        $("#error_satuan").hide();
        $("#error_jumlah_tarif").hide();
        $("#error_id_kode_parameter_uji").hide();
    });


    $('.simpan').click(function(){

        var data = $("#form_tambah").serialize();
        //var url = "{{ url('tarif/create')}}";
        var url = "{{ url('pengajuan_tarif/create')}}";

        //validation input
        var stateValidation = true;
        if($("#id_jenis_tarif").val() == 0){
            $("#error_id_jenis_tarif").show();
            stateValidation = false;
        }else{
            $("#error_id_jenis_tarif").hide();
        }

        if($("#uraian").val().length == 0){
            $("#error_uraian").show();
            stateValidation = false;
        }else{
            $("#error_uraian").hide();
        }

        if($("#satuan").val().length == 0){
            $("#error_satuan").html("<b>Satuan harus diisi</b>");
            $("#error_satuan").show();
            stateValidation = false;
        }else if($("#satuan").val().length > 20){
            $("#error_satuan").html("<b>Jumlah huruf terlalu panjang, max 20 karakter</b>");
            $("#error_satuan").show();
            stateValidation = false;
        }else{
            $("#error_satuan").hide();
        }

        if($("#jumlah_tarif").val().length == 0){
            $("#error_jumlah_tarif").html("<b>Jumlah tarif harus diisi</b>");
            $("#error_jumlah_tarif").show();
            stateValidation = false;
        }else if($("#jumlah_tarif").val().length > 11){
            $("#error_jumlah_tarif").html("<b>Jumlah angkat terlalu besar, max 11 karakter</b>");
            $("#error_jumlah_tarif").show();
            stateValidation = false;
        }else{
            $("#error_jumlah_tarif").hide();
        }

        if($("#id_kode_parameter_uji").val().length == 0){
            $("#error_id_kode_parameter_uji").html("<b>Id kode parameter uji harus diisi</b>");
            $("#error_id_kode_parameter_uji").show();
            stateValidation = false;
        }else if($("#id_kode_parameter_uji").val().length > 15){
            $("#error_id_kode_parameter_uji").html("<b>Jumlah angkat terlalu panjang, max 15 karakter</b>");
            $("#error_id_kode_parameter_uji").show();
            stateValidation = false;
        }else{
            $("#error_id_kode_parameter_uji").hide();
        }

        if(stateValidation == false){
            return false;
        }

        console.log(data);

        $.ajax({
            data:data,
            type:'POST',
            url : url,
            success:function(response){
                console.log(response);

                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#tambah_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#tambah_tarif').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
	    })
        return false;
    });


    $('#jumlah_tarif').keyup(function(event) {
    // format number
        $(this).val(function(index, value) {
            return value
            .replace(/\D/g, "")
            .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });

    $('#edit_jumlah_tarif').keyup(function(event) {
    // format number
        $(this).val(function(index, value) {
            return value
            .replace(/\D/g, "")
            .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });


    $("#tbl_tarif").on('click','.confirm_del',function(){

        var idTarif = $(this).attr('id');
        $('#id_tarif').val(idTarif);

        $('#knfm_delete').modal('show');
    });


    $('.delete').click(function(){

        var idTarif = $('#id_tarif').val();
        var url = "{{ url('tarif/delete') }}";

        $.ajax({
            data : {id : idTarif, _token : "{{ csrf_token() }}"},
            type : "POST",
            url : url,
            success : function(response){
                console.log("response : ");
                console.log(response)
                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#knfm_delete').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#knfm_delete').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        //window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    $("#tbl_tarif").on('click','.show_form_edit',function(){

        var data =  JSON.parse($(this).attr('id'));
        console.log(data);
        console.log(data.id);
        print_r(data);
        var hargaTarif = data.harga_tarif;

        var	number_string = hargaTarif.toString(),
            sisa 	= number_string.length % 3,
            rupiah 	= number_string.substr(0, sisa),
            ribuan 	= number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        // $("#edit_id_jenis_tarif").val(data.id_jenis_tarif);
        // $("#edit_id_jenis_tarif").select2().trigger('change');
         $('#edit_id').val(data.id)
        // $('#edit_uraian').val(data.uraian)
        $('#kode_param').val(data.kode_param)
        $('#edit_jumlah_tarif').val(rupiah);
        // $("#edit_id_tarif_kemenkeu").val(data.id_mst_tarif_kemenkeu);
        // $('#edit_id_kode_parameter_uji').val(data.id_kode_parameter_uji)
        // $("#status_tarif").val(data.status);
        // $("#status_tarif").select2().trigger("change");
        // edit_id_kode_parameter_uji

     //   validationEdit();

        $('#edit_tarif').modal('show');
    });

    $('.btn_edit').click(function(){

        var data = $("#form_edit").serialize();
        var url = "{{ url('tarif/edit') }}";

        //validation input edit
        if(validationEdit() == false){
            return false;
        }

        $.ajax({
            data: data,
            type:"post",
            url:url,
            success: function(response){
                console.log(response);
                console.log(response)
                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#edit_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diupdate');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#edit_tarif').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        })

        return false;
    });

    $(".show_modal_import").click(function(){
        $("#import_file").modal("show");
    });

    $(".submit_import_file").click(function(){
        var fileExcel = document.querySelector('#file_excel').files[0];

        console.log(fileExcel);

        if(fileExcel == null){
            return false;
        }

        var dataForm = new FormData();
        dataForm.append("file",fileExcel);
        dataForm.append("_token", "{{ csrf_token() }}");
        var url = "{{ url('import_tarif') }}";

        $.ajax({
            data : dataForm,
            url : url,
            cache: false,
            contentType: false,
            processData: false,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#import_file').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data berhasil di import');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#import_file').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        //window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

</script>

<script>
    function validationEdit(){
        var stateValidation = true;
        if($("#edit_id_jenis_tarif").val() == 0){
            $("#error_edit_id_jenis_tarif").show();
            stateValidation = false;
        }else{
            $("#error_edit_id_jenis_tarif").hide();
        }

        if($("#edit_uraian").val().length == 0){
            $("#error_edit_uraian").show();
            stateValidation = false;
        }else{
            $("#error_edit_uraian").hide();
        }

        if($("#edit_satuan").val().length == 0){
            $("#error_edit_satuan").html("<b>Satuan harus diisi</b>");
            $("#error_edit_satuan").show();
            stateValidation = false;
        }else if($("#edit_satuan").val().length > 20){
            $("#error_edit_satuan").html("<b>Jumlah hurus terlalu panjang, max 20 karakter</b>");
            $("#error_edit_satuan").show();
            stateValidation = false;
        }else{
            $("#error_edit_satuan").hide();
        }

        if($("#edit_jumlah_tarif").val().length == 0){
            $("#error_edit_jumlah_tarif").html("<b>Satuan harus diisi</b>");
            $("#error_edit_jumlah_tarif").show();
            stateValidation = false;
        }else if($("#edit_jumlah_tarif").val().length > 11){
            $("#error_edit_jumlah_tarif").html("<b>Jumlah hurus terlalu panjang, max 11 karakter</b>");
            $("#error_edit_jumlah_tarif").show();
            stateValidation = false;
        }else{
            $("#error_edit_jumlah_tarif").hide();
        }

        if($("#edit_id_kode_parameter_uji").val().length == 0){
            $("#error_edit_id_kode_parameter_uji").html("<b>Id kode parameter uji harus diisi</b>");
            $("#error_edit_id_kode_parameter_uji").show();
            stateValidation = false;
        }else if($("#edit_id_kode_parameter_uji").val().length > 15){
            $("#error_edit_id_kode_parameter_uji").html("<b>Jumlah hurus terlalu panjang, max 15 karakter</b>");
            $("#error_edit_id_kode_parameter_uji").show();
            stateValidation = false;
        }else{
            $("#error_edit_id_kode_parameter_uji").hide();
        }

        return stateValidation;
    }
</script>


{{-- pengajuan tarif --}}
<script>
    $('#edit_pengajuan_jumlah_tarif').keyup(function(event) {
    // format number
        $(this).val(function(index, value) {
            return value
            .replace(/\D/g, "")
            .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });


    $("#tbl_pengajuan_tarif").on('click','.confirm_del_pengajuan_tarif',function(){

        var idTarif = $(this).attr('id');
        $('#id_pengajuan_tarif').val(idTarif);

        $('#knfm_delete_pengajuan_tarif').modal('show');
    });


    $('.delete_pengajuan_tarif').click(function(){

        var idTarif = $('#id_pengajuan_tarif').val();
        //var url = "{{ url('tarif/delete') }}";
        var url = "{{ url('pengajuan_tarif/delete') }}";

        $.ajax({
            data : {id : idTarif, _token : "{{ csrf_token() }}"},
            type : "POST",
            url : url,
            success : function(response){
                console.log("response : ");
                console.log(response)
                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#knfm_delete_pengajuan_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#knfm_delete_pengajuan_tarif').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        //window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    $("#tbl_pengajuan_tarif").on('click','.show_form_edit_pengajuan',function(){

        var data =  JSON.parse($(this).attr('id'));
        console.log(data);
        console.log(data.id);

        var hargaTarif = data.harga_tarif;

        var	number_string = hargaTarif.toString(),
            sisa 	= number_string.length % 3,
            rupiah 	= number_string.substr(0, sisa),
            ribuan 	= number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        $("#edit_pengajuan_id_jenis_tarif").val(data.id_jenis_tarif);
        $("#edit_pengajuan_id_jenis_tarif").select2().trigger('change');
        $('#edit_id_pengajuan_tarif').val(data.id)
        $('#edit_pengajuan_uraian').val(data.uraian)
        $('#edit_pengajuan_satuan').val(data.satuan)
        $('#edit_pengajuan_jumlah_tarif').val(rupiah);
        $("#edit_pengajuan_id_tarif_kemenkeu").val(data.id_mst_tarif_kemenkeu);
        $('#edit_pengajuan_id_kode_parameter_uji').val(data.id_kode_parameter_uji);
        $("#edit_status_pengajuan_tarif").val(data.status);
        $("#edit_status_pengajuan_tarif").select2().trigger("change");

        //validationEdit();

        $('#edit_pengajuan_tarif').modal('show');
    });

    $('.btn_edit_pengajuan').click(function(){

        var data = $("#form_edit_pengajuan").serialize();
        //var url = "{{ url('tarif/edit') }}";
        var url = "{{ url('pengajuan_tarif/edit') }}";

        //validation input edit
        // if(validationEdit() == false){
        //     return false;
        // }

        $.ajax({
            data: data,
            type:"post",
            url:url,
            success: function(response){
                console.log(response);
                console.log(response)
                if(response.status == 200){
                    console.log(response.pesan);
                    console.log("respons berhasil");
                    $('#edit_pengajuan_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diupdate');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    console.log(response.status);
                    console.log(response.pesan);
                    $('#edit_pengajuan_tarif').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        })

        return false;
    });

    $("#tbl_pengajuan_tarif").on("click",".show_info", function(){

        var dataJson = JSON.parse($(this).attr('id'));
        console.log(dataJson);

        var hargaTarif = dataJson.harga_tarif;

        var	number_string = hargaTarif.toString(),
            sisa 	= number_string.length % 3,
            rupiah 	= number_string.substr(0, sisa),
            ribuan 	= number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        $("#info_pengajuan_id_jenis_tarif").val(dataJson.id_jenis_tarif);
        $("#info_pengajuan_id_jenis_tarif").select2().trigger('change');
        //$('#edit_id_pengajuan_tarif').val(dataJson.id)
        $('#info_pengajuan_uraian').val(dataJson.uraian)
        $('#info_pengajuan_satuan').val(dataJson.satuan)
        $('#info_pengajuan_jumlah_tarif').val(rupiah);
        $("#info_pengajuan_id_tarif_kemenkeu").val(dataJson.id_mst_tarif_kemenkeu);
        $('#info_pengajuan_id_kode_parameter_uji').val(dataJson.id_kode_parameter_uji);

        $('#info_pengajuan_catatan_pjt').val(dataJson.pesan_penolakan_pjt);
        $('#info_pengajuan_catatan_kepala_balai').val(dataJson.pesan_penolakan_kepala_balai);
        $("#info_status_pengajuan_tarif").val(dataJson.status);
        $("#info_status_pengajuan_tarif").select2().trigger("change");

        $("#info_pengajuan_tarif").modal("show");
    });
</script>
@endsection
