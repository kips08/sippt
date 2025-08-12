@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengujian')
@section('judul_sub',$pengajuan->ket_jns_pengujian)

@section('isi')

<?php
//$total_bayar 	= !empty($pengajuan->total_bayar) ? (int)$pengajuan->total_bayar : 0;
//$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;

//$rupiah 		= 'Rp '.number_format($total_bayar,0,',','.');
?>
<div class="modal fade" role="dialog" id="modal_bayar">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title">Upload BILLING</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>
              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_bayar" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">
				<div class="col-12">
				<div class="form-group">
                  <label>No BILLING</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="no_bill" id="no_bill" value="" placeholder="Pelanggan" autocomplete="off" />

                </div>
				 </div>

       			<div class="col-12">
				<div class="form-group">
                  <label>Lampiran</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="file" class="form-control" name="file" id="file" value="" placeholder="Lampiran" autocomplete="off" accept=".pdf, .png, .jpg, .jpeg"/>

                </div>
				 </div>
                </div>

				</form>

              </div>
              <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_save">PROSES</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

<!-- modal confir batal -->
<div class="modal fade" tabindex="-1" id="knfm_batal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          {{-- <h5 class="modal-title">Konfirmasi</h5> --}}
          <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Yakin Akan Dibatalkan?</p>
          <input type="hidden" id="id_bayar_for_cancel">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success action_cancel">Proses</button>
        </div>
      </div>
    </div>
</div>

<?php
?>
<div class='alert alert-info alert-dismissable' id="success-alert">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-body">

	{{ csrf_field() }}
	   <div class="modal fade" role="dialog" id="confirm_byr">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title"><strong>TERIMA BAYAR</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
				<h4 class="text-center">Apakah anda yakin, sudah melakukan pengecekan bukti bayar ? </h4>

				<input type="hidden" id="id_bayar" value="">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_conf">Konfirmasi</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
    <table  class="table table-bordered table-reponsive table-putih-parent">
	<tr class="header_kolom">
	<th style="vertical-align: middle; text-align:center">INFORMASI PELANGGAN</th>
	</tr>
	<tr>
	<td>
	<table class="table table-responsive table-putih" style="margin-bottom: 0px;">
	<tr style="vertical-align:middle;">
	<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
	<td width="2%" class="form-control-label"><label> :</label></td>
	<td class="form-control-label">
	<label style="color:#3A3838; font-weight:500;"><?php echo $kontrak->name;?></label>
	</td></tr>
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Email (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $kontrak->email;?></label>
			</td>
			</tr>

           <tr style="vertical-align:middle;">
			<td width="25%" align="right" class="form-control-label"><label>Nomor Kontrak</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $kontrak->nomor_kontrak;?></label>
			</td>
         <?php
		 $tgl1 = !empty($kontrak->tgl_mulai) ? date('d-m-Y', strtotime($kontrak->tgl_mulai)) : '-';
		 $tgl2 = !empty($kontrak->tgl_berakhir) ? date('d-m-Y', strtotime($kontrak->tgl_berakhir)) : '-';
		 ?>
            </tr>
            <tr style="vertical-align:middle;">
                <td width="25%" align="right" class="form-control-label"><label>Periode Kontrak</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                <label style="color:#3A3838; font-weight:500;"><?php echo $tgl1;?>  sd  <?php echo $tgl2;?></label>
                </td>
            </tr>
			</table>
			</td>
		</tr>
		<tr>
			<td>
		 <div class="col-md-12">

		<form role="form" id="form_users" autocomplete="off">
		{{ csrf_field() }}
      	<input type="hidden" name="id_satker" id="id_satker" value="{{$kontrak->id_satker}}">
		<input type="hidden" name="id_kontrak" id="id_kontrak" value="{{$kontrak->id_kontrak}}">
		<input type="hidden" name="kd_lg" id="kd_lg" value="{{$kontrak->kd_lg}}">
        <table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:5%">Nomor Order</th>
			<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
			<th style="text-align:center; width:7%">Total Bayar</th>
			<th style="text-align:center; width:7%">Status</th>
			<th style="text-align:center; width:7%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($pengajuan)){
					foreach($pengajuan as $n){
						$info = '';

						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);

						// $sub_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $n->id_pengajuan)->first();
	                    // $sub_qty = DB::table('tbl_uji_sample')->select(DB::raw('sum(qty) as jml'))->where('id_pengajuan', $n->id_pengajuan)->first();
						// $subparam = $sub_bayar->jml * $sub_qty->jml;
						// $sampling = ((int)$n->jml_hari *(int)$n->qty_ppc * 530000);
						// $bsert = $n->bsert;
						$total_bayar = $n->total_bayar;
						$kode = $n->id_pengajuan.'Þ'.$n->no_berita_acara.'Þ'.$total_bayar;
						if($n->no_berita_acara <> ''){
						echo '<input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">';
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.'<a href='.url('/DataPengajuan/view').'/'.$n->id_pengajuan.'>'.$n->no_berita_acara.'</a>'.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
                            Rp. '.number_format($total_bayar,0,',','.').'</td>';

                        if($n->lunas == 1){
                            echo '<td align="center" style="vertical-align: middle;">
                            Lunas</td>';
                        }else{
                            echo '<td align="center" style="vertical-align: middle;">
                            Belum Lunas</td>';
                        }

                        // echo '<td align="center" style="vertical-align: middle;">
                        //     VIEW</td>';

                        if($n->lunas == 1){
                            echo '<td align="center" style="vertical-align: middle;"></td>';
                        }else{
                            echo '<td align="center" style="vertical-align: middle;">
					        <input type="checkbox" class="indi_chk" name="kodeuji[]" value="'.$kode.'">
                            </td>';
                        }

                    //yang asli
					// echo '<td align="center" style="vertical-align: middle;">
					// <input type="checkbox" class="indi_chk" name="kodeuji[]" value="'.$kode.'">
                    // </td>';

						echo '</tr>';
						}
					}
				}
			?>
		</tbody>

	   </table>
        </div>
		<div class="col-md-12">
	    <button type="button" class="btn btn-success yes_pil" id="yes_pil" style="width: 170px;"><i class="fa fa-plus"></i> Pilih</button>
	     <button type="button" class="btn btn-success reset" style="width: 170px;"><i class="fa fa-eraser"></i> Reset </button>
		</div>
		</td>
		</tr>
	    </form>
		<tr class="header_kolom">
		<th style="vertical-align: middle; text-align:center">PEMBAYARAN KONTRAK YANG AKAN DIPROSES</th>
		</tr>
		<tr>
		<td>
		<div class="col-md-12">
          <!-- small box -->
              <table id="example88" class="table table-bordered table-striped">
		     <thead><tr>
	             <th style="text-align:center; width:4%">No.</th>
			     <th style="text-align:center; width:5%">Nomor Order</th>
			     <th style="text-align:center; width:17%">Tanggal Cetak</th>
			     <th style="text-align:center; width:12%">Total Bayar</th>
				</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($billing)){
								foreach($billing as $n){
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_pengajuan.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
									echo '<td style="vertical-align: middle;">'.'Rp '.number_format($n->total,0,',','.').'</td>';
                                 	echo '</tr>';
									$total = $total + $n->total;

								}
								echo '<input type="hidden" name="jmltemp" id="jmltemp" value="'.$i++.'">';
							}

						$rupiah 	= 'Rp '.number_format($total,0,',','.');
                        ?>
                        <tr>
                            <td colspan="3"><b>TOTAL YANG AKAN DIPROSES</b></td>
                            <td colspan="2">
                                {{$rupiah}}
                            </td>
                        </tr>
                    </tbody>

				</table>


		</div>
		<div class="row">
		<div class="col-md-9">

		</div>
		<div class="col-md-3">
		<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>
		</div>

		</td>
		</tr>

		<tr class="header_kolom">

		<th style="vertical-align: middle; text-align:center">PROSES E-BILLING</th>
		</tr>
		<tr>
		<td>
       	</tr>
		<tr>
		<td>
		<div class="col-md-12">
          <!-- small box -->
              <table id="example88" class="table table-bordered table-striped">
		     <thead><tr>
	             <th style="text-align:center; width:4%">No.</th>

				 <th style="text-align:center; width:5%">Nomor billing</th>
			     <th style="text-align:center; width:5%">File Billing</th>
                 <th style="text-align:center; width:5%">Bukti Bayar</th>
                 <th style="text-align:center; width:5%">Status</th>
				</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							$total = 0;
							if(!empty($billing2)){
								foreach($billing2 as $n){
									if($n->file_bill){
									$download = '';
								    $download = URL('BA/'.$n->file_bill);
									$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i>'.$n->file_bill.' </a>' ;

									}
									if($n->file_bayar){
									$download = '';
								    $download = URL('BB/'.$n->file_bayar);
									$link2 = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i>'.$n->file_bayar.'</a>' ;

									}else
									{
									$link2 = "-";
									}
									if($n->status == 1){
									$status = 'MENUNGGU PEMBAYARAN <a href="#" id="'.$n->id_bayar.'" class="batal"><button class="btn btn-xs btn-danger">Batal</button></a>';
									}elseif($n->status == 2)
									{
									$status = '<a href="#" title="Upload" id="'.$n->id_bayar.'" class="approve"><button class="btn btn-xs btn-danger">TERIMA BAYAR</button></a>';
									}else
									{
									$status = 'LUNAS';
									}
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->nobil.'</td>';
									echo '<td style="vertical-align: middle;">'.$link.'</td>';
									echo '<td style="vertical-align: middle;">'.$link2.'</td>';
								 	echo '<td style="vertical-align: middle;">'.$status.'
									</td>';
									echo '</tr>';
									$total = $total+ $n->total;
								}
							}

						$rupiah 	= 'Rp '.number_format($total,0,',','.');

                        ?>

                    </tbody>

				</table>



		</div>
		</td>
		</tr>
		</td>

	</table>
     </div>
     </div>
    </div>

</div>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");
$('.approve').click(function(){
	var val = $(this).get(0).id;
	$('#id_bayar').val(val);
	$('#confirm_byr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_byr").modal('show');
});

$('.yes_conf').click(function(){
	var id_bayar = $('#id_bayar').val();
	var url = "{{ URL('kontrakv1/approvebyr') }}";
	$.ajax({
		data : {id_bayar : id_bayar, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			$("#id_text").html('<b>Success,</b> Data telah di update');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});
		}
	});

});
$('.reset').click(function(){
var id_kontrak = $('#id_kontrak').val();
var url = "{{ URL('DataPengajuan2/reset') }}";
$.ajax({
		data : {id_kontrak : id_kontrak, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$("#id_text").html('<b>Success,</b> Data telah di reset');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});
		}
	});


});
$('.yes_pil').click(function(){
	//var param_selected	= $('#kodeuji').val();
	var id_satker = $('#id_satker').val();
	var id_kontrak = $('#id_kontrak').val();
	var url = "{{ URL('DataPengajuan2/store2') }}";
	var dt = $('#form_users').serialize();
	var i=1;
     g_arr=[];
     $('.indi_chk:checked').each(function(){
            g_arr.push($(this).val());
            i++;
      });

    if(i == 1){
	alert('Pilih Kode yang akan dibayar');
    return false;
	}
	var dt = dt+'&param='+ g_arr;
	//alert(dt);
   	$("#yes_pil").attr("disabled", true);
	$.ajax({
		data : dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){

			if(response != 'taken'){
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> bayar');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
					$("#yes_pil").attr("disabled", false);
				});
			}
		}
	})



});
$('#upload2').click(function(){
var id_pengajuan 	= $('#id_kontrak').val();
var notemp = $('#jmltemp').val();

var url 	= "{{ URL('Upload') }}"+"/ktr/"+id_pengajuan;
//alert(notemp);
if(notemp < 2)
{
alert('tidak ada billing yang di proses');
return false;
}
$(location).attr('href',url);
});

$('#upload').click(function(){
$('#uploadfrm').modal('show');
});
$(function() {
    $('#example88').dataTable({});
});

// $("#").on("click",".batal", function(){
//     console.log("batal");
// });

$(".batal").click(function(){
    console.log("batal");

    var idBayar = $(this).attr('id');

    $("#id_bayar_for_cancel").val(idBayar);
    $("#knfm_batal").modal("show");
});

$(".action_cancel").click(function(){
    var idBayar = $("#id_bayar_for_cancel").val();
    //console.log(idBayar);

    var url = "{{ url('DataPengajuan2/batal') }}";
    var data = {
        "_token" : "{{ csrf_token() }}",
        "id_bayar" : idBayar
    }

    $.ajax({
        data : data,
        url : url,
        type : "POST",
        success : function(response){
            console.log(response);

            if(response.status == 200){
                $("#knfm_batal").modal("hide");
                $("#id_text").html('<b>Success,</b> Billing telah dibatalkan');
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#success-alert").alert('close');
                    location.reload();
                });
            }else{
                $("#id_text").html('<b>Error,</b>' + response.pesan);
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                    $("#knfm_batal").modal("hide");
                    $("#success-alert").alert('close');
                    location.reload();
                });
            }

        }
    });

    return false;
});

</script>
@endsection
