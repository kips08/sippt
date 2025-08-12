@extends('layouts/app')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('judul_sub',$pengajuan->ket_jns_pengujian)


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


 
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:20%">Kode Produk</th>
			<th style="text-align:center; width:20%">Tgl Pengajuan</th>	
			<th style="text-align:center; width:10%">Jenis Sample</th>				
			<th style="text-align:center; width:17%">Keterangan Produk</th>		    
			<th style="text-align:center; width:7%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($pengajuan)){
					foreach($pengajuan as $n){	
						$info = '';					
						$view = '';					
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->start.'</td>';										
						echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';	
                        echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';						
						echo '<td align="center" style="vertical-align: middle;">
						<a href="'.$view.'" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
			</td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	
	</table>
</div>



	
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
	

$(function() {               
    $('#example88').dataTable({});
});


</script>
@endsection
