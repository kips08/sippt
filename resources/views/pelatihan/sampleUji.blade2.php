@extends('layouts/app')
@section('title','Sample Uji')
@section('judul_utama','Sample Uji')
@section('judul_sub','Input')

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
				<h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>
				{{ csrf_field() }}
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
<?php
$ceksample = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->first();
$jml_sample = $ceksample->count;
?>

<div class="card-body">

	<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
        <p id="id_text"></p>
	    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    </div>

	 <div class="card" style="display: none;">
      <div class="card-body">
	    <div class="row">
          <div class="col-lg-6">


 </div>
		 </div> <!-- wizard container -->

		</div> <!-- wizard container -->
	</div>
	        <div class="card">
             <div class="card-body">
		      <div class="row">
             <div class="col-lg-12">

			<label> Acuan Peraturan :</label>
			 <input type="text" class="form-control" name="acuan" id="acuan" value="{{$pengajuan->acuan}}" disabled>
	         </div>
			 </div>
			 </div>
			 </div>

			   <div class="card">
              <div class="card-body">
	           <div class="row">
               <div class="col-lg-6">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
			           <input type="hidden" name="periode" id="periode" value="{{$pengajuan->periode}}">
				       <input type="hidden" name="titik" id="titik" value="{{$pengajuan->qty_pengujian}}">
					   <input type="hidden" name="acuan" id="acuan" value="{{$pengajuan->acuan}}">
                       <input type="hidden" name="id_jenis" id="id_jenis" value="{{$pengajuan->kode_uji}}">

						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
						<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 al_prs_error"></span>



						{{-- <div class="form-group">
		                    <label>Jenis Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            <select id="nama_bahan" name="nama_bahan" class="form-control" >
                                <option value="" disabled>Jenis Sample</option>
                                <option value="cair">cair</option>
                                <option value="padat">padat</option>
                                <option value="gas">gas</option>
                            </select>
                        </div> --}}

                        <div class="row align-items-center">
                            <div class="col-4">
                                <label>Jenis Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <select id="nama_bahan" name="nama_bahan" class="form-control" >
                                    <option value="" disabled>Jenis Sample</option>
                                    <option value="cair">cair</option>
                                    <option value="padat">padat</option>
                                    <option value="gas">gas</option>
                                </select>
                            </div>
                        </div>

                        {{-- templet --}}
                        {{-- <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">

                            </div>
                            <div class="col-8">

                            </div>
                        </div> --}}
                        {{-- end templet --}}

						{{-- <div class="form-group">
		                    <label>Keterangan Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
	                        <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                        </div> --}}

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                            </div>
                        </div>

						<input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">
						<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 al_prs_error"></span>

					  {{-- <div class="form-group">
                        <br>
                        <label></label>
                        <button type="button" class="btn btn-primary yes_save" id="yes_save">Tambah Sample</button>
					  </div> --}}
			  </div>
			  <div class="col-lg-6">

			  			{{-- <div class="form-group">
                            <label>Jumlah Titik</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            <input type="number" id="qty" name="qty" class="form-control">
                        </div> --}}

                        <div class="row align-items-center">
                            <div class="col-4">

                                <label>Jumlah Titik <span style="color:red;font-weight:none;font-size:11px">  (* Khusus Modul Sampling)</span></label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="number" id="qty" name="qty" class="form-control">
                            </div>
                        </div>

						 {{-- <div class="form-group">
                            <label>Lokasi</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            <input type="text" id="lokasi" name="lokasi" class="form-control">
                         </div> --}}

                         <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lokasi <span style="color:red;font-weight:none;font-size:11px"> (* Khusus Modul Sampling)</span> </label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="lokasi" name="lokasi" class="form-control">
                            </div>
                        </div>


						 {{-- <div class="form-group">
		                 <label>Koordinat  (*** Modul sampling)</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
	                     <input type="text" id="latlot" name="latlot" class="form-control">
                         </div> --}}

                         <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Koordinat <span style="color:red;font-weight:none;font-size:11px"> (* Khusus Modul Sampling)</span></label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="latlot" name="latlot" class="form-control">
                            </div>
                        </div>
			  </div>

              <div class="row" style="margin-top: 10px;">
                <div class="col-lg-12">
                    <div class="form-group">
                        <button type="button" class="btn btn-primary yes_save" id="yes_save"><i class="fa fa-plus"></i> Tambah Sample</button>
                    </div>
                </div>
              </div>

			   </form>
            </div>
          </div>
          <!-- /.col-md-6 -->
        </div>



	<div class="card-body">

		<div class="row">

			<!-- list parameter yang sudah dipilih -->
			<div class="col-md-12">
				<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Jenis Sample</th>
						<th style="text-align:center; width:20%">Keterangan sample</th>
                        <?php if( $pengajuan->id_jenis_pengujian == 9)
						{
						?>
						<th style="text-align:center; width:12%">Koordinat </th>
						<th style="text-align:center; width:10%">Acuan</th>
						<?php
						}
                        ?>
						<th style="text-align:center; width:20%">Action</th>
					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($param)){
								foreach($param as $n){

									$info = '';

									$info = $n->id_sample.'Þ'.$n->id_pengajuan.'Þ'.$n->kode_sample.'Þ'.$n->nama_bahan.'Þ'.$n->qty;
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';
									if($pengajuan->id_jenis_pengujian == 9){
									echo '<td style="vertical-align: middle;">'.$n->latlot.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->acuan.'</td>';
                                    }
									echo '<td align="center" style="vertical-align: middle;">
						<a href="#" title="Delete" id="'.$n->id_sample.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
									echo '</tr>';
								}
							}
						?>
					</tbody>
				</table>
			</div>



		</div>



		<div class="row">
		    <div class="col-md-6"></div>
			<div class="col-md-3"></div>
			<div class="col-md-3">
                <br>
				<button class="btn btn-success" id="submit"> Proses Selanjutnya <i class="fa fa-arrow-right"></i></button>
				<br>
			</div>
		</div>


</div>

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{url('js/jquery-ui.js')}}"></script>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");

$('.del_user').click(function(){
	var val = $(this).get(0).id;
	$('#del_id').val(val);
	$('#confirm_del').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_del").modal('show');
});


$('.yes_del').click(function(){
	var id = $('#del_id').val();
	//alert(id);
	var url = "{{ URL('sample/del') }}";
	var id_pengajuan	= $('#id_pengajuan').val();
	$.ajax({
		data : {id_pengajuan: id_pengajuan, id_param : id, _token: "{{ csrf_token() }}",},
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

$('.yes_save').click(function(){
    var dt = $('#form_users').serialize();
	var id_pengajuan	= $('#id_pengajuan').val();
	var nama_bahan 		= $('#nama_bahan').val();
	var ket_sample 		= $('#ket_sample').val();

	var titik 		= $('#titik').val();
	var periode 	= $('#periode').val();
	var id_jenis 	= $('#id_jenis').val();
	var ceksample = <?php echo $jml_sample;?>;


	var qty 		= $('#qty').val();
	var latlot 		= $('#latlot').val();
	var lokasi 		= $('#lokasi').val();


	if (nama_bahan == '')
	{
	alert('Pilih Sample');
	return false
	}

	if (id_jenis == 02 && qty == 0)
	{
	alert('Isi Sample');
	return false
	}
	if (id_jenis == 02 && lokasi == 0)
	{
	alert('Isi Lokasi');
	return false
	}

	if(ket_sample == ''){
    alert('Isikan Keterangan Pengujian yang di inginkan');
	return false
   	}

	var url = "{{ URL('sample/store') }}";


	$("#yes_save").attr("disabled", true);

	//alert(dt);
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

$(function() {
    $('#example88').dataTable({
        "scrollX" : true
    });
});

 $( "#ket_sample2" ).autocomplete({
    source: function(request, response) {
     $.ajax({
            url: "{{url('autocomplete3')}}",
            data: {
                    term : request.term
             },
            dataType: "json",
            success: function(data){
               var resp = $.map(data,function(obj){
                $('#ket_sample').val(obj.kriteria_uji);
                return obj.kriteria_uji;
               });

               response(resp);
            }
        });
    },
    minLength: 1
 });

  $( "#nama_bahan2" ).autocomplete({
    source: function(request, response) {
     $.ajax({
            url: "{{url('autocomplete2')}}",
            data: {
                    term : request.term
             },
            dataType: "json",
            success: function(data){
               var resp = $.map(data,function(obj){
               $('#nama_bahan').val(obj.nama_bahan);
                return obj.nama_bahan;
               });

               response(resp);
            }
        });
    },
    minLength: 1
 });
$('#draft').click(function(){
url = "{{ url('depan') }}";
window.location.replace(url);

});
$('#submit').click(function(){
var id_pengajuan = $('#id_pengajuan').val();
	_token = "{{ csrf_token() }}";
	//console.log(id_pengajuan);
	var ceksample = <?php echo $jml_sample;?>;
	if (ceksample == 0 || ceksample == '')
	{
	alert('Sample tidak boleh kosong');
    return false
	}
	$("#submit").attr("disabled", true);

	$.ajax({
		url:"{{ url('sample/submit') }}",
		method: "POST",
		data: {id_pengajuan:id_pengajuan, _token:_token },
		success:function(response){

		$("#id_text").html('<b>Success,</b> Data telah disubmit');
		$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
		$("#success-alert").alert('close');
		var form 			= '';
		var url 			= "{{ URL('parameteruji') }}/"+id_pengajuan;
		//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
		$("#submit").attr("disabled", false);
		window.open(url, '_self');

		});
		},
	});
});
</script>
@endsection
