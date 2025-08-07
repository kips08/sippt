@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengujian')
@section('judul_sub',$pengajuan->ket_jns_pengujian)

@section('isi')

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
	<th style="vertical-align: middle; text-align:center">INFORMASI ORDER KONTRAK</th>
	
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
			<th style="text-align:center; width:7%">View</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($pengajuan)){
					foreach($pengajuan as $n){
						$info = '';
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						$total_bayar = $n->total_bayar;
						$kode = $n->id_pengajuan.'Þ'.$n->no_berita_acara.'Þ'.$total_bayar;
						if($n->no_berita_acara <> ''){
						echo '<input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">';
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
							Rp. '.number_format($total_bayar,0,',','.').'</td>';
						echo '<td align="center" style="vertical-align: middle;">
							VIEW</td>';					
						echo '</tr>';
						}
					}
				}
			?>
		</tbody>

	   </table>
        </div>

		</td>
		</tr>
	    </form>
		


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
$(function() {
    $('#example88').dataTable({});
});
</script>
@endsection
