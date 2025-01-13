@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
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
<div class="modal fade" role="dialog" id="confirm_upd">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title"><strong>Upload Bukti Bayar</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
				<form method="post" id="upload_form" enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->
				<input type="hidden" id="id_bayar" name="id_bayar" value="">
				<input type="hidden" id="id_kontrak" name="id_kontrak" value="">
				<div class="row">		    
       			<div class="col-12">
				<div class="form-group">
                  <label>Bukti bayar</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="file" class="form-control" name="file_bayar" id="file_bayar" value="" placeholder="Lampiran" autocomplete="off" accept=".jpeg, .png, .pdf, .jpg, .gif, .svg"/>
                  
                </div>
				 </div>          
                </div>
				
				
				
				
				
				
              </div>
			  
			  
			  
              <div class="modal-footer">
               <button class="btn btn-success upload-image" type="submit">Upload</button>              </div>
			  </form>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>
<div class="card-body">
<div class="row">
<H1>TRANSAKSI KONTRAKTUAL</H1>
</div>

 <div class="box box-success">

<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:20%">Nomor Order</th>
			<th style="text-align:center; width:20%">Tgl Pengajuan</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
			<th style="text-align:center; width:20%">Total Bayar</th>

			<th style="text-align:center; width:7%">Detail</th>
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;
				if(!empty($pengajuan)){
					foreach($pengajuan as $n){

						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);                        
						// $sub_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $n->id_pengajuan)->first();
	                    // $sub_qty = DB::table('tbl_uji_sample')->select(DB::raw('sum(qty) as jml'))->where('id_pengajuan', $n->id_pengajuan)->first();
						// $subparam = $sub_bayar->jml * $sub_qty->jml;	
						// $sampling = ((int)$n->jml_hari *(int)$n->qty_ppc * 530000);
						// $bsert = $n->bsert;
						$total_bayar = $n->total_bayar;						
                        if($n->no_berita_acara  <> ''){
				        echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->created.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">Rp '.number_format($total_bayar,0,',','.').'</td>';

						echo '<td align="center" style="vertical-align: middle;">'.$subparam.'<a href="'.$view.'" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
			            </td>';
						echo '</tr>';
						} 
					}
				}
			?>
		</tbody>

	</table>
	
	
	
		<tr class="header_kolom">		
		<th style="vertical-align: middle; text-align:center"><H1>PROSES E-BILLING</H1></th>
		</tr>
				
      
		<tr>
		<td>		
		<div class="col-md-12">
          <!-- small box -->
              <table id="example88" class="table table-bordered table-striped">
		     <thead><tr>
	             <th style="text-align:center; width:4%">No.</th>
			     
				 <th style="text-align:center; width:5%">Nomor billing</th>
			     <th style="text-align:center; width:5%">File Blling</th>
                 <th style="text-align:center; width:5%">File Bayar</th>				 
			     <th style="text-align:center; width:12%">Total Bayar</th>
                 <th style="text-align:center; width:5%">Status</th>				 
				</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($billing)){
								foreach($billing as $n){
									if($n->status == 1){	
	                                $status = '<a href="#" title="Upload" id="'.$n->id_bayar.'" class="upload"><button class="btn btn-xs btn-danger">UPLOAD BUKTI BAYAR</button></a></td>';
										
									//$status = '<button type="button" class="btn btn-danger pull-right" id="upload" name="upload"  style="margin-left:10px;">UPLOAD BUKTI BAYAR </button>';
									}elseif($n->status == 2)
									{
									$status = 'MENUNGGU KONFIRMASI';
                      				}elseif($n->status == 3)
									{
									$status = 'LUNAS';	
									}else
									{
									$status = '-';	
									}	
									if($n->file_bill){
									$download = '';
								    $download = URL('BA/'.$n->file_bill);
									$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i>'.$n->file_bill.' </a>' ;
			
									}else
									{
									$link = "-";	
									}
									if($n->file_bayar){
									$download = '';
								    $download = URL('BB/'.$n->file_bayar);
									$link2 = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i>'.$n->file_bayar.'</a>' ;
			
									}else
									{
									$link2 = "-";	
									}									
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->nobil.'</td>';
									echo '<td style="vertical-align: middle;">'.$link.'</td>';
									echo '<td style="vertical-align: middle;">'.$link2.'</td>';
									echo '<td style="vertical-align: middle;">'.'Rp '.number_format($n->total,0,',','.').'</td>';
                                 	echo '<td style="vertical-align: middle;">'.$status.'</td>';
									echo '</tr>';
									
									$total = $total + $n->total;
								}
							}

						$rupiah 	= 'Rp '.number_format($total,0,',','.');

                        ?>
                    </tbody>

				</table>				

			
		</div>
		</td>
		</tr>
</div>
</div>
</div>
</div>
</div>
<script type="text/javascript">
 $('#upload_form').on('submit', function(event){
  event.preventDefault();
  var id_bayar = $('#id_bayar').val();
 // alert(id_bayar);
  var id_kontrak = "{{$id_kontrak}}";
  var lk = "{{ URL('kontrakv1') }}/"+ id_kontrak;
  var file = $('#file_bayar').val()
  if(file == '')
  {
  alert('File Tidak Boleh Kosong');
  return false  
  }
  $.ajax({
   url:"{{route('Upload.store6')}}",
   method:"POST",
   data:new FormData(this),
   dataType:'JSON',
   contentType: false,
   cache: false,
   processData: false,
   success:function(data)
   {
    window.location = lk;
   }
  })
 });


$('.upload').click(function(){
	var val = $(this).get(0).id;
	var id_kontrak = "{{$id_kontrak}}";
	$('#id_bayar').val(val);
	$('#id_kontrak').val(id_kontrak);
		$('#confirm_upd').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_upd").modal('show');
});
	

</script>
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");
$(function() {
    $('#example88').dataTable({});
});
</script>
@endsection
