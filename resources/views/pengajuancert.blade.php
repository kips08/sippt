@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','pengelolaan')
@section('judul_sub','Sertifikat')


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
			<th style="text-align:center; width:20%">Kode Pengajuan</th>			
			<th style="text-align:center; width:17%">Keterangan</th>		    
			<th style="text-align:center; width:7%">Download</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($pengajuan)){
					foreach($pengajuan as $n){	
						$info = '';					
						$download = '';
						$file_lhu = !empty($n->file_lhu) ? $n->file_lhu : '';
						$download = URL('LHU/' . $file_lhu);
						$link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_lhu . ' </a>';
						
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';	
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
						echo '<td align="center" style="vertical-align: middle;">';
						if ($file_lhu) {						
						echo ''.$link.'';
						}else
						{
						echo 'Sertifikat belum diupload';	
						}	
			            echo '</td>';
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
