@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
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
@section('isi')
<div class="card-body">
  <div class="row">

  <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <!-- <h3><label id="totalbox1"></label></h3> -->
              <h3><a href="{{ route('DataPengajuan2') }}/all" id="totalbox1"></a></h3>

              <p>TOTAL NILAI KONTRAK</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="{{ route('DataPengajuan2') }}/all" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
              <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>-->

              <p>NILAI SUDAH DIBAYAR</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="{{ route('DataPengajuan2') }}/lunas" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><label id="totalbox2"></label><sup style="font-size: 20px"></sup></h3>
                <!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->

                <p>NILAI BELUM DIBAYAR</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('DataPengajuan2') }}/belum" class="small-box-footer">
                <i class="fa fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

   </div>

  </div>
   <br>
  <br>

		<div class="col-md-12">
          <!-- small box -->
          	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:17%">Nomor Kontrak</th>
			<th style="text-align:center; width:17%">Pelanggan</th>
			<th style="text-align:center; width:27%">Keterangan_kontrak</th>
			<th style="text-align:center; width:17%">Tanggal Mulai</th>
			<th style="text-align:center; width:20%">Tanggal Selesai</th>
			<th style="text-align:center; width:7%">Detail</th>
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($pengajuan)){
					foreach($pengajuan as $n){

              			$status ="<div style='background-color:green;color:white;'>View Order</div>";
					    $view = URL('DataPengajuan2/view/'.$n->id_kontrak);
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nomor_kontrak.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->kd_lg.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n->Keterangan_kontrak.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->tgl_mulai.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->tgl_berakhir.'</td>';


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
</div>
</div>




</div>
</div>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script type="text/javascript">

    $("#success-alert").hide();
	$("input").attr("autocomplete", "off");


	$(function() {
		$('#example88').dataTable({});
	});

    getJml1();
    getJml2();
    getJml3();


//box1 (total request)
function getJml1(){
    var url = "{{ route('data_request2') }}";

    $.ajax({
        data: {dataRequest:'all', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            //var pnbp = parseFloat(response)/1000;
            var pnbp = response;
			var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
			$("#totalbox1").text("Rp. "+rp);
        }
    });
}
function getJml2(){
    var url = "{{ route('data_request2') }}";

    $.ajax({
        data: {dataRequest:'pending', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

  			//var pnbp = parseFloat(response)/1000;
            var pnbp = response ;
			var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
			$("#totalbox2").text("Rp. "+rp);
        }
    });
}
function getJml3(){
    var url = "{{ route('data_request2') }}";

    $.ajax({
        data: {dataRequest:'lunas', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

            //var pnbp = parseFloat(response)/1000;
            var pnbp = response;
			var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
			$("#totalbox3").text("Rp. "+rp);
        }
    });
}
</script>

 
@endsection
