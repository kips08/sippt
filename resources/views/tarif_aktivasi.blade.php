@extends('layouts/app')
@section('title','Tarif SIPPT')
@section('judul_utama','Kelola Tarif SIPPT')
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
                <button class="btn btn-success show_modal_import">
                    <i class="fa fa-upload"></i> Aktivasi PP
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
                     <h4>Sinkronisasi Tarif SIPPT</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" id="tbl_tarif">
                        <thead>
                            <tr>
                                <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                                <th>No</th>                                        
                                <th>Uraian</th>                                    
                                <th>KODE PP</th>                                  
                                <th>Status</th>     
                                <th>Action</th>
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
							   <?php  
							   $kode = $tariff->id.'Þ'.$tariff->TRF.'Þ'.$tariff->uraian.'Þ'.$tariff->harga_tarif;					
                                ?>								
                                <td>Kode:{{$tariff->KODE_PARAM}}<br>Parameter :{{$tariff->uraian}}<br>satuan : {{$tariff->satuan}}<br>Harga : <?php echo number_format((float)$tariff->harga_tarif,0,",","."); ?></td>                       
                                <td>{{$tariff->KODE_PP}}</td>
                                <td>
                                    @if($tariff->status == 1)
                                        Aktif
                                    @else
                                        Tidak Aktif
                                    @endif
                                </td>
                                <td>
                                    @if($tariff->status == 1)
                                        <a href="{{url('mtarif/status').'/'.$tariff->id}}" class="btn btn-danger"><i class="fa fa-close"></i>Nonaktifkan</a>
                                    @else
                                        <a href="{{url('mtarif/status').'/'.$tariff->id}}" class="btn btn-success"><i class="fa fa-check"></i>Aktifkan</a>
                                    @endif
                                                                 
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
                    <input name="edit_id2" type="hidden" class="form-control" id="edit_id2">
                    <div class="form-group">
                        <label for="uraian">Kode Simponi</label>
                        <input name="kode_param" type="" class="form-control" id="kode_param">
                        <span id="error_edit_id_tarif_kemenkeu" style="display: none;" class="text-danger"><b>Kode Simponi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_jumlah_tarif">Keterangan Tarif sippt</label>
                        <input name="ket_tarif2" type="text" class="form-control" id="ket_tarif2">
                        <span id="error_edit_jumlah_tarif" style="display: none;" class="text-danger"><b>Keterangan tarif harus di isi</b></span>
                    </div>               
                    <div class="form-group">
                        <label for="edit_jumlah_tarif">Harga Tarif sippt</label>
                        <input name="harga_tarif2" type="text" class="form-control" id="harga_tarif2">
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
              <h5 class="modal-title">Aktivasi tarif</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form>
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="kode_pp">KODE PP</label>
                        {{-- <input name="gambar" type="file" class="form-control-file" id="gambar" accept=".jpeg, .png, .jpg"> --}}
                        <div class="input-group">
                            <div class="custom-file">
                              <input name="kode_pp" type="text" class="form-control" id="kode_pp" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="kode_pp">Status</label>
                        {{-- <input name="gambar" type="file" class="form-control-file" id="gambar" accept=".jpeg, .png, .jpg"> --}}
                        <div class="input-group">
                            <div class="custom-file">
                              <select name="status" id="status" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                              </select>
                            </div>
                        </div>
                    </div>
                    <input class="btn btn-success float-right submit_import_file" value="Aktivasi Tarif" />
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
    $("#tbl_tarif").on('click','.show_form_edit',function(){ 
        var val = $(this).get(0).id;
	    var dt = val.split('Þ');
		//alert(val);
	    $('#edit_id2').val(dt[0]);
	    $('#harga_tarif2').val(dt[3]);
		$('#ket_tarif2').val(dt[2]);
	    $('#kode_param').val(dt[1]);
        $('#edit_tarif').modal('show');
    });

    $('.btn_edit').click(function(){

        var data = $("#form_edit").serialize();
        var url = "{{ url('tarif/edit_simponi') }}";

        //validation input edit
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

        var dataForm = new FormData();
        dataForm.append("kode_pp",$('#kode_pp').val());
        dataForm.append("status",$('#status').val());
        dataForm.append("_token", "{{ csrf_token() }}");
        var url = "{{ url('mtarif/status') }}";
        status
        $.ajax({
            data : dataForm,
            url : url,
            cache: false,
            contentType: false,
            processData: false,
            type : "POST",
            success : function(response){
                if(response.status == 200){
                    $('#import_file').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data berhasil di aktifkan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#import_file').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

</script>


@endsection
