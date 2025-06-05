@extends('layouts/app2')
@section('title','Pengajuan')
@section('judul_utama','Pengajuan')
@section('isi')
<style>
	.mt-4, .my-4 {
		width: 100%;
	}
</style>

<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
				<h4 class="text-center">Apakah anda yakin mengulang pemilihan parameter Uji ? </h4>
				{{ csrf_field() }}
				<input type="hidden" id="del_id" value="">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_del">Reset</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>
<?php
$cekpram = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)->first();
$jml_param = $cekpram->count;

$val_lab1 = DB::table('tbl_uji_sample')->where('id_pengajuan', $id_pengajuan)->get();

// echo $jml_param;
// echo $val_lab1;

?>
<div role="main" class="main-content">
<div class="row mt-3">
              <div class="col-12">
                <div class="card dcard">
                  <div class="card-body px-1 px-md-3">
                  <div class="card-body">
                    <div id="smartwizard-1" class="d-none mx-n3 mx-sm-auto">
                      <ul class="mx-auto">
                        <li class="wizard-progressbar"></li>
						<!-- the progress line connecting wizard steps -->
                        <li>
                          <a href="#step-1">
                            <span class="step-title">
                                1
                            </span>

                            <span class="step-title-done">
                                <i class="fa fa-check text-success"></i>
                            </span>
                          </a>

                          <span class="step-description">
                            Deskripsi Pengujian
                        </span>
                        </li>


                        <li>
                          <a href="#step-2">
                            <span class="step-title">
                                2
                            </span>
                            <span class="step-title-done">
                                <i class="fa fa-check text-success"></i>
                            </span>
                          </a>

                          <span class="step-description">
                            Pemilihan sample
                        </span>
                        </li>


                        <li>
                          <a href="#step-3">
                            <span class="step-title">
                                3
                            </span>

                            <span class="step-title-done">
                                <i class="fa fa-check text-success"></i>
                            </span>
                          </a>

                          <span class="step-description">
                            Pemilihan Parameter
                        </span>
                        </li>


                        <li>
                          <a href="#step-4">
                            <span class="step-title">
                                4
                            </span>

                            <span class="step-title-done">
                                <i class="fa fa-check text-success"></i>
                            </span>
                          </a>

                          <span class="step-description">
                            Proses Order
                        </span>
                        </li>
                      </ul>


					<div class="px-2 py-2 mb-12">
					  <div id="step-1">
					 </div>
					 <div id="step-2">
					 
					 </div>	
					 <div id="step-3">
					 
	    <div class="card-body">
	      
		  <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
          <p id="id_text"></p>
	      <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	      </div>
	      <div class="row">
          <div class="col-lg-12">
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                 <!-- text input -->
						<div class="form-group">
		                  <label>Pilih Sample</label><span class="label label-danger pull-right sample_uji_error"></span>
						  <select name="sample" class="form-control" data-style="btn-outline-default btn-h-outline-primary btn-a-outline-primary" multiple id="sample">
								@if(!empty($sample))
								@foreach($sample as $l2)
								<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->nama_bahan}} | {{$l2->ket_sample}}</option>
								@endforeach
								@endif
						  </select>
		                </div>		
						
						<div class="form-group">
							<label>Pilih Paket</label><span class="label label-danger pull-right sample_uji_error"></span>
							<div class="row">
								<div class="col-md-11">
									<select name="paket" id="paket" class="form-control" onchange="paket_cek(this.value)">
										<option value="">-- Pilih Paket --</option>
										@if(!empty($paket_param))
											@foreach($paket_param as $p)
												<option value="{{$p->id}}">{{$p->nama}}</option>
											@endforeach
										@endif
									</select>
								</div>
								<div class="col-md-1">
									<button type="button" class="btn btn-lg btn-primary" id="btn_paket" onClick="pakets()" data-toggle="modal">
										<i class="fa fa-search"></i>
									</button>
								</div>
							</div>
						</div>

						<div class="form-group">
		                  <label>Kategori Peraturan</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <!-- <select name="kategori_peraturan" id="kategori_peraturan" class="form-control" data-dependent="kategori_lvl1"> -->
		                  <select name="kategori_peraturan" id="kategori_peraturan" class="form-control" data-dependent="kategori">
								@if(!empty($kategori_peraturan))
								<option selected value="">--Pilih Peraturan --</option>
								@foreach($kategori_peraturan as $l3)
								<option id="{{$l3->kode_peraturan}}" value="{{$l3->kode_peraturan}}">{{$l3->kode_peraturan}} <?= isset($l3->no_peraturan)? ' | '.$l3->no_peraturan : '' ?></option>
								@endforeach
								@endif
						</select>
		                </div>			

						<!-- <div class="form-group">
						<label>Kategori</label><span class="label label-danger pull-right sample_uji_error"></span>
						<select name="kategori_lvl1" id="kategori_lvl1" class="form-control" data-dependent="kategori">
                                <option value="" disabled selected>Pilih Kategori</option>
						</select>
						</div> -->

                       	<div class="form-group">
		                  <label>Kategori Parameter</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="kategori" id="kategori" class="form-control">
                                <option value="" disabled selected>Pilih Kategori</option>
						</select>
		                </div>


						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
						<input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">
						<input type="hidden" name="jns_tarif" id="jns_tarif" value="{{$jns_tarif}}">
						<span class="label label-danger pull-right al_prs_error"></span>
						<div class="form-group">

				        <div class="form-group" id="showtableLayanan">					 			 
		       		    </div>
		               </div>
            

          </div>

          </div>

		  <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">			  
			  <button type="button" class="btn btn-success yes_save" id="yes_save" style="width: 170px;"><i class="fa fa-plus"></i> Tambahkan</button>
              <button type="button" class="btn btn-success reset" style="width: 170px;"><i class="fa fa-eraser"></i> Reset</button>
			 </div>
			</div>
			</div>
        </div>

	   </form>

		<div class="row">
			<div class="col-md-12">
				<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Jenis. Sample</th>
						<th style="text-align:center; width:20%">Ket. Sample</th>
						<th style="text-align:center; width:25%">Parameter Uji </th>
						<th style="text-align:center; width:25%">Jenis Tarif </th>
						<th style="text-align:center; width:25%">Tarif parameter uji</th>
                        <th style="text-align:center; width:25%">Action</th>
					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($param)){
								foreach($param as $n){
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->jns_tarif.'</td>';
									echo '<td style="vertical-align: middle;">Rp.'.number_format($n->tarif_kriteria_uji,0,',','.').'</td>';
									$subtotal = $n->tarif_kriteria_uji * $n->qty;
									$total = $total + $subtotal;
                                    echo '<td style="text-align: center; vertical-align: middle;">
											<button id="'.$n->id.'" class="btn btn-sm btn-danger btn_delete_param"><i class="fa fa-trash"></i></button>
											<button id="'.$n->id.'" class="btn btn-sm btn-primary btn_tambah_param"><i class="fa fa-plus"></i></button>
										</td>';
									echo '</tr>';
								}
							}

						$rupiah 	= 'Rp '.number_format($total,0,',','.');

                        ?>
                        <tr>
                            <td colspan="4"><b>1.BIAYA PENGUJIAN</b></td>
                            <td colspan="2">{{$rupiah}}</td>
                        </tr>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row" style="display: none;">
                <div class="col-md-4">
                	<table id="example88" class="table table-bordered">
                        <tr>
                            <td class="table-success">1.BIAYA PENGUJIAN:</td>
                        </tr>
					</table>
                </div>
				<div class="col-md-3">
	                  <input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">
			    </div>
        </div>

        <div class="row" style="display:none">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <td colspan="4"><b>2.BIAYA SERTIFIKAT</b></td>
                        <td>Belum Terisi</td>
                    </tbody>
                </table>
            </div>
        </div>
	</div>					 
					 
	</div>						 
    </div><!-- /#smartwizard-1 -->				
    </div><!-- /.card-body -->
	
    </div>
    </div><!-- /.card -->
    </div><!-- /.col -->
</div><!-- /.row -->
</div><!-- /.col -->
</div><!-- /.row -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Volume</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
	  <form role="form" id="formvolume">
		{{ csrf_field() }}
      <div class="modal-body">
        <input type="hidden" name="id_param" id="id_param">
		<label for="">Jumlah  </label><input type="number" name="jumlah" id="jumlah" class="form-control" min="1" max="10" onKeyPress="this.value=this.value.slice(0,this.maxLength)">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary btn_volume">Save</button>
      </div>
	  </form>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="detailPaket"  role="dialog" aria-labelledby="detailPaketLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="width: 800px;">
    <div class="modal-content" style="width: 800px;">
      <div class="modal-header">
        <h5 class="modal-title" id="detailPaketLabel">Detail Paket</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<td>No</td>
					<td>Parameter Uji</td>
					<td>Harga </td>
				</tr>
			</thead>
			<tbody id="body_detail_paket">
			</tbody>
		</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
<script src="{{asset('theme2021/node_modules/select2/dist/js/select2.js')}}"></script>	
<script src="{{asset('theme2021/node_modules/chosen-js/chosen.jquery.js')}}"></script>
 <script src="{{asset('theme2021/node_modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.js')}}"></script>	
 <script src="{{asset('theme2021/node_modules/typeahead.js/dist/typeahead.bundle.js')}}"></script>
 <script src="{{asset('theme2021/node_modules/bootstrap-select/dist/js/bootstrap-select.js')}}"></script>
<script src="{{asset('theme2021/node_modules/bootstrap-duallistbox/dist/jquery.bootstrap-duallistbox.js')}}"></script>
<script>
$(document).ready(function () {	
   $.fn.selectpicker.Constructor.DEFAULTS.tickIcon = 'far fa-check-square text-125 text-orange mt-1'
   $('#sample').selectpicker()
	
  var stepCount = $('#smartwizard-1').find('li > a').length
  var left = (100 / (stepCount * 2))
  $('#smartwizard-1').find('.wizard-progressbar').css( {left: left+'%', right: left+'%'} )
  // enable wizard
  var selectedStep = 2
  $('#smartwizard-1').smartWizard({
    theme: 'circles',
    useURLhash: false,
    showStepURLhash: false,
    autoAdjustHeight: true,
    transitionSpeed: 150,

    //errorSteps: [0,1],
    disabledSteps: [0,1,3],
    selected: selectedStep,
    toolbarSettings: {
      toolbarPosition: 'bottom', // none, top, bottom, both
      toolbarButtonPosition: 'right', // left, right
      showNextButton: false, // show/hide a Next button
      showPreviousButton: false, // show/hide a Previous button
      toolbarExtraButtons: [
      $('<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px"><i class="fa fa-arrow-left mr-15"></i> Sebelumnya </button>')
	  .on('click', function(){
	 		var id_pengajuansss = $('#id_pengajuan').val();	
           window.location = "{{ url('sample') }}"+"/"+id_pengajuansss;
     	}),

    $('<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Proses Order <i class="fa fa-arrow-right mr-15"></i></button>')
     .on('click', function(){	 
     //******************
	 
	 var id_pengajuan = $('#id_pengajuan').val();	 
     //var sample = $('#sample').val();
    //alert(id_pengajuan);
	_token = "{{ csrf_token() }}";
	// console.log(id_pengajuan);

	<?php 
		foreach ($val_lab1 as $row) { 
			$tam_lur = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_sample', $row->id_sample)->first();
	?>
		var cek_param_lur = <?php echo $tam_lur->count; ?>;
		if(cek_param_lur == 0 || cek_param_lur == '' || cek_param_lur == null){
			alert('Parameter tidak boleh kosong');
    		return false;
		}
	<?php } ?>	

	var cekparam = <?php echo $jml_param;?>;
	if (cekparam == 0 || cekparam == '')
	{
		alert('Parameter tidak boleh kosong');
		return false;
	}
	$("#submit").attr("disabled", true);
	$.ajax({
		url:"{{ url('parameteruji/submit') }}",
		method: "POST",
		data: {id_pengajuan:id_pengajuan, _token:_token },
		success:function(response){

		$("#id_text").html('<b>Success,</b> Data telah disubmit');
		$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
		$("#success-alert").alert('close');
		$("#submit").attr("disabled", false);
		window.location = "{{ route('home') }}";

		});
		},
	});
	 
	 //******************
      }),		  

     $('<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>')
          .on('click', function(){
           alert('Finish');
     }),
      ]
    }
  })
  .removeClass('d-none')// initially it is hidden, and we show it after it is properly rendered
  .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
    // move the progress bar by increasing its size (width)
    var progress = parseInt((stepNumber + 1) * 100 / stepCount)
    var halfStepWidth = parseInt(100 / stepCount) / 2
    progress -= halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

    $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress+'%')

    // hide/show card toolbar buttons
    // if we are not in the first step, previous button should be enabled, otherwise disabled
    if (stepNumber > 0) {
      $('#wizard-1-prev').removeAttr('disabled')  
    }
    else {
      $('#wizard-1-prev').attr('disabled', '')     
    }

    // if we are in the last step, next button should be hidden, and finish button shown instead
    if (stepNumber == stepCount - 1) {
      $('#wizard-1-next').addClass('d-none')
      $('#wizard-1-finish').removeClass('d-none')
    }
    else {
      $('#wizard-1-next').removeClass('d-none')
      $('#wizard-1-finish').addClass('d-none')
    }
 })
 
 
 ///////////////JS old///////////
 $("#success-alert").hide();
	$("input").attr("autocomplete", "off");
	$('.reset').click(function(){
		var val = $('#id_pengajuan').val();
		//alert(val);
		$('#del_id').val(val);
		$('#confirm_del').modal({
			backdrop: 'static',
			keyboard: false
		});
		//alert('demo');
		$("#confirm_del").modal('show');
	});
	var id_sample = <?php echo $id_sample;?>;
	var id_kat = '<?php echo $id_kat;?>';
	var id_pengajuan = $('#id_pengajuan').val();
	$('#kategori').val(id_kat);
    $('#sample').val(id_sample);
	 //load layanan
	//  readLayanan(id_pengajuan,id_kat);

$('#kategori').change(function() {
      var kategori	= $("[name='kategori'] option:selected").val();
	  var sample	= $("[name='sample'] option:selected").val();
	  if(sample == '' || sample == 0)
	  {
	  alert('Pilih sample');
      return false;
	  }
	 // alert('demo');
	  var id = <?php echo $id_pengajuan;?>;
	//   var url = "{{ URL('parameteruji') }}/"+id+'/'+kategori+'/'+sample;
	//   window.location = url;
	//alert(kategori);
	readLayanan(id,kategori);

});
//    $(function() {
// 		$('#example89').dataTable({
// 			'columnDefs': [{
// 			 'targets': 0,
// 			 'searchable':false,
// 			 'orderable':false,
// 			 'width':'1%',
//              'pagingType': "full_numbers"

// 		  }]
// 		});
// 	});
	
$('.yes_del').click(function(){

	//alert(id);
	var id = $('#del_id').val();
	var url = "{{ URL('parameteruji/del') }}";
	var id_pengajuan	= $('#id_pengajuan').val();
	$.ajax({
		data : {id_pengajuan: id_pengajuan, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			$("#id_text").html('<b>Success,</b> Data telah dihapus');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});

$('#draft').click(function(){
url = "{{ url('depan') }}";
window.location.replace(url);
});

$('.yes_save').click(function(){
	//debugger;
	//alert('demo'); Laboratorium layanan
	var id_sample = $('#layanan').val();
    //var sample	= $("[name='sample'] option:selected").val();
	var samples	= $("#sample").val();
	var paket = $('#paket').val();
	var sample="";
	if(samples==null){
		alert('Pilih Sample');
			return false;
	}
	else{
		for(i=0;i<samples.length;i++){
		if(sample==""){
			sample=samples[i];
		}
		else{
			sample+=","+samples[i];
		}
	}
	}    
	
	//set Sample
	$("#sample").val(sample);

	//var param_selected	= $('#parameter').val();
	var id_pengajuan	= $('#id_pengajuan').val();
	var dt = $('#form_users').serialize();
	var url = "{{ URL('parameteruji/store') }}";

	var i=1;
    g_arr=[];
	//14-01-2022 #ndr
	dataTable = $("#example89").DataTable();
	dataTable.rows().nodes().to$().find('input[type="checkbox"]').each(function(){
		if(this.checked){
			g_arr.push($(this).val());
			i++;
		}		
	})
	//end
    //  $('.indi_chk:checked').each(function(){
    //         g_arr.push($(this).val());
    //         i++;
    //   });
	paramnya="";
    if(i == 1 && paket == ''){
		alert('Pilih Parameter');
		return false;
	}
	
	//extract param
	for(i=0;i<g_arr.length;i++){
		if(paramnya==""){
			paramnya=g_arr[i];
		}
		else{
			paramnya+="#"+g_arr[i];
		}
	}

	var dt = dt+'&param='+ paramnya;  //g_arr;
	dt=dt+'&sample='+sample;
	// console.log(dt);
	//alert(dt);
	//return false;
   	$("#yes_save").attr("disabled", true);
	$.ajax({
		data: dt,
    	dataType: "json",
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){
			
			if(response == 'berhasil'){

				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> tambah kriteria uji');
				$("#success-alert").show();
				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				// 	$("#success-alert").alert('close');
				// });
				$("#yes_save").attr("disabled", false);
				location.reload();
			}else{
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Gagal,</b> melebihi batas');
				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				// 	$("#success-alert").alert('close');
				// });
				$("#success-alert").show();
				$("#yes_save").attr("disabled", false);
				location.reload();
			}
		}
	})
});

$('.btn_tambah_param').click(function() {	
    var id = $(this).attr('id');

	$('#id_param').val(id);
	//alert(dt[1]);			
	$('#exampleModal').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#exampleModal').modal('show');
});

$(".btn_volume").click(function(){
	var dt = $('#formvolume').serialize();
    var url = "{{ url('parameterUji/volumeParamByIdParam') }}";
    $.ajax({
		data: dt,
    	dataType: "json",
		type:'POST',
		url : url,
        success : function(response){
            // console.log(response);
            if(response.status == 200){
                $("#id_text").html('<b>Success,</b> ');
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#success-alert").alert('close');
                    window.location.reload();
                });
            }else{
                $("#id_text").html('<b>Error,</b>'+response.pesan);
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#success-alert").alert('close');
                    window.location.reload();
                });
            }
        }
    });
});

$(".btn_delete_param").click(function(){
    var id = $(this).attr('id');
    //console.log("id is : "+id);
    var url = "{{ url('parameterUji/deleteParamByIdParam') }}";
    $.ajax({
        data : {id : id, _token : "{{ csrf_token() }}"},
        url : url,
        type : "POST",
        success : function(response){
            console.log(response);
            if(response.status == 200){
                $("#id_text").html('<b>Success,</b> Data telah dihapus');
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#success-alert").alert('close');
                    window.location.reload();
                });
            }else{
                $("#id_text").html('<b>Error,</b>'+response.pesan);
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#success-alert").alert('close');
                    window.location.reload();
                });
            }
        }
    });
});
	


});

function pakets(){

	var paket = $('#paket').val();
	$("#body_detail_paket").empty();
	$.ajax({
		data : {paket : paket, _token : "{{ csrf_token() }}"},
		url : "{{ url('getPaket') }}",
		type : "POST",
		success : function(response){
			var html = '';
			if(response.paket.length >= 0){
				var x = 1;
				for(var i = 0; i < response.paket.length; i++){
					html += '<tr>';
					html += '<td>'+x+'</td>';
					html += '<td>'+response.paket[i].ALIAS+'</td>';
					html += '<td>'+response.paket[i].tarif+'</td>';
					html += '</tr>';
					x++;
				}
			}
			$("#body_detail_paket").html(html);
		}
	});

	$('#detailPaket').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#detailPaket').modal('show');
}

//read
function readLayanan(id,kategori) {
	//alert('01');
	$("#showtableLayanan").empty();
	var url = "{{url('/getLayanansimponi')}}"+"/"+id+"/"+kategori;
	$.get(url, {}, function(data, status) {
		//alert(data);		
		$("#showtableLayanan").html(data);
		//console.log(data);
	});
}


$("#check").click(function(e){
	// debugger;
	var chkboxes = $("#example89").find("tr input[type='checkbox']:checked");
	var checkBoxVals = chkboxes.map(function(){ return $(this).val(); }).toArray();

})
$('#kategori_peraturan').change(function(){
	var dependent 			= $(this).data('dependent');
	if($(this).val()!=''){
		//alert('dev');
		var kode_peraturan 		= $(this).val();
		var modul 				= 'pengujian';
		var jns_tarif 		= '{{$jns_tarif}}';
		var id_pengajuan 		= '{{$id_pengajuan}}';

		$.ajax({
			url : "{{ route('kategori_fetch') }}",
			method: "POST",
			data: {kode_peraturan:kode_peraturan,modul:modul, _token: "{{ csrf_token() }}", jns_tarif: jns_tarif,id_pengajuan:id_pengajuan},
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});

	}else{
		$('#'+dependent).empty();
		$("#showtableLayanan").empty();
	}
});

// $('#kategori_lvl1').change(function(){
// 	if($(this).val()!=''){
// 		//alert('dev');
// 		var id 		= $(this).val();
// 		var _token				= $('input[name="_token"]').val();
// 		var dependent 			= $(this).data('dependent');
// 		var modul 				= 'pengujian';

// 		$.ajax({
// 			url : "{{ route('kategori_fetch2') }}",
// 			method: "POST",
// 			data: {id:id,modul:modul, _token:_token},
// 			success:function(response){
// 				$('#'+dependent).html(response);
// 			},
// 			error:function(XMLHttpRequest, textStatus, errorThrown){
// 				console.log(XMLHttpRequest);
// 			}
// 		});

// 	}
// });

function paket_cek(value){
	if(value != ''){
		$('#kategori_peraturan').attr('disabled', true);
		$('#kategori_peraturan').val('').trigger('change');
	}else{
		$('#kategori_peraturan').attr('disabled', false);
	}
}

</script>


@endsection


