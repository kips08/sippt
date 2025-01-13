@extends('layouts/app')
@section('title','Pilih Parameter Uji')
@section('judul_utama','Parameter Uji')
@section('judul_sub','Pilih')
@section('isi')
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
?>
<div class="card-body">
	<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
        <p id="id_text"></p>
	    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	</div>

	      <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

						<div class="form-group">
		                  <label>Pilih Sample (SIMULASI TARIF)</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="sample" id="sample" class="form-control">
								@if(!empty($sample))
								<option selected value="0" disabled>--Pilih Sample--</option>
								@foreach($sample as $l2)
								<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->nama_bahan}} | {{$l2->ket_sample}}</option>
								@endforeach
								@endif
						</select>
		                </div>

                       	<div class="form-group">
		                  <label>Kategori Parameter.</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="kategori" id="kategori" class="form-control">
								@if(!empty($kategori))
								<option selected value="0" disabled>--Pilih Kategori --</option>
								@foreach($kategori as $l3)
								<option id="{{$l3->id_kode_kategori_uji}}" value="{{$l3->id_kode_kategori_uji}}">{{$l3->id_kode_kategori_uji}} | {{$l3->nama}}</option>
								@endforeach
								@endif
						</select>
		                </div>


						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
						<input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">
						<span class="label label-danger pull-right al_prs_error"></span>
						<div class="form-group">

				     <div class="form-group">
					<div class="table-responsive">
					 <table id="example89" class="table table-bordered table-striped">
					<thead>					
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:8%">Pilih</th>
						<th style="text-align:center; width:25%">Parameter Uji</th>
						<th style="text-align:center; width:10%">Satuan </th>
						<th style="text-align:center; width:15%">Tarif Parameter Uji</th>

					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($layanan)){
								foreach($layanan as $n){
									$kode = $n->id.'Þ'.$n->uraian.'Þ'.$n->harga_tarif;
									echo '<tr>';									
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">
									<input type="checkbox" class="indi_chk" name="parameter[]" value="'.$kode.'"></td>';
									echo '<td style="vertical-align: middle;">'.$n->uraian .'</td>';
									echo '<td style="vertical-align: middle;">'.$n->satuan.'</td>';

									echo '<td><div style="text-align: right;">Rp. '.number_format((float)$n->harga_tarif,0,',','.').'</div></td>';
									echo '</tr>';
								}
							}



						?>
					</tbody>
				</table>
				</div>
		       </div>
		       </div>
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
				<div class="table-responsive">
				<table id="example88" class="table table-bordered table-striped">
					<thead><tr>					
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Jenis. Sample</th>
						<th style="text-align:center; width:20%">Ket. Sample</th>
						<th style="text-align:center; width:10%">Titik Sample</th>
						<th style="text-align:center; width:25%">Parameter Uji </th>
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
									echo '<td style="vertical-align: middle;">'.$n->qty.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';
									echo '<td style="vertical-align: middle;">Rp.'.number_format((float)$n->tarif_kriteria_uji,0,',','.').'</td>';
									$subtotal = $n->tarif_kriteria_uji * $n->qty;
									$total = $total + $subtotal;
                                    echo '<td style="text-align: center; vertical-align: middle;"><button id="'.$n->id.'" class="btn btn-sm btn-danger btn_delete_param"><i class="fa fa-trash"></i></button></td>';
									echo '</tr>';
								}
							}

						$rupiah 	= 'Rp '.number_format((float)$total,0,',','.');

                        ?>
                        <tr>
                            <td colspan="5"><b>1.PERKIRAAN BIAYA PENGUJIAN</b></td>
                            <td colspan="2">{{$rupiah}}</td>
                        </tr>
					</tbody>
				</table>
				</div>
			</div>
		</div>

		<div class="row" style="display: none;">
                <div class="col-md-6">
                	<table id="example88" class="table table-bordered">
                        <tr>
                            <td class="table-success">1.PERKIRAAN BIAYA PENGUJIAN:</td>
                        </tr>
					</table>
                </div>
				<div class="col-md-3">
	                  <input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">
			    </div>
        </div>

		<div class="row">
            <div class="col-md-12">
                <table id="example88" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:4%">No.</th>
                            <th style="text-align:center; width:20%">Jumlah PPC</th>
                            <th style="text-align:center; width:20%">Jumlah Hari</th>
                            <th style="text-align:center; width:25%">Tarif Pengambilan Sampling </th>
                        </tr>
                    </thead>
                    </tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>2.BIAYA SAMPLING</b></td>
                            <td>Belum Terisi</td>
                        </tr>
                    </body>
                </table>
            </div>


			<div class="col-md-6" style="display: none;">
                <table id="example88" class="table table-bordered">
				    <tr>
					    <td class="table-success">2.BIAYA SAMPLING:</td>
					</tr>
				</table>
            </div>

			<div class="col-md-3" style="display: none;">
	            <input type="text" id="total" name="total" disabled class="form-control" value="Belum Terisi">
			</div>
        </div>
		<div class="row" style="display: none;">
                <div class="col-md-6">
                	<table id="example88" class="table table-bordered">
					<tr>
					<td class="table-success">3.BIAYA SERTIFIKAT:</td>
					</tr>
					</table>
                </div>

				<div class="col-md-3">
	                  <input type="text" id="total" name="total" disabled class="form-control" value="Belum Terisi">
			    </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <td colspan="4"><b>3.BIAYA SERTIFIKAT</b></td>
                        <td>Belum Terisi</td>
                    </tbody>
                </table>
            </div>
        </div>

	</div>


<script type="text/javascript">
 $(document).ready(function () {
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
	var id_kat = <?php echo $id_kat;?>;
	$('#kategori').val(id_kat);
    $('#sample').val(id_sample);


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
	  var url = "{{ URL('parameterujis') }}/"+id+'/'+kategori+'/'+sample;
	  window.location = url;

});
$(function() {
		$('#example89').dataTable({
			'columnDefs': [{
			 'targets': 0,
			 'searchable':false,
			 'orderable':false,
			 'width':'1%',
             'pagingType': "full_numbers"

		  }]
		});
	});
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
	//alert('demo'); Laboratorium layanan
	var id_sample = $('#layanan').val();
    var sample	= $("[name='sample'] option:selected").val();

    if(sample == 0){
	alert('Pilih Sample');
    return false;
	}

	var param_selected	= $('#parameter').val();
	var id_pengajuan	= $('#id_pengajuan').val();
	var dt = $('#form_users').serialize();
	var url = "{{ URL('parameteruji/store') }}";

	var i=1;
     g_arr=[];
     $('.indi_chk:checked').each(function(){
            g_arr.push($(this).val());
            i++;
      });

    if(i == 1){
	alert('Pilih Parameter');
    return false;
	}


	var dt = dt+'&param='+ g_arr;
   	$("#yes_save").attr("disabled", true);
	$.ajax({
		data: dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){

			if(response != 'taken'){

				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> tambah kriteria uji');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
					$("#yes_save").attr("disabled", false);
				});
			}
		}
	})



});

$('#submit').click(function(){
var id_pengajuan = $('#id_pengajuan').val();
//var sample = $('#sample').val();
    //alert(id_pengajuan);
	_token = "{{ csrf_token() }}";
	console.log(id_pengajuan);
	var cekparam = <?php echo $jml_param;?>;
	if (cekparam == 0 || cekparam == '')
	{
	alert('Parameter tidak boleh kosong');
    return false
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

</script>
@endsection
