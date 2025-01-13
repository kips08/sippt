@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="card-body">	
<div class="row">

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <!-- <h3><label id="totalbox1"></label></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>

              <p>TOTAL ORDER</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3><label id="totalbox4"></label><sup style="font-size: 20px"></sup></h3> 
			  <!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->

              <p>TOTAL ORDER SELESAI</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
              <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>-->

              <p>TOTAL PENDING ORDER</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="{{ route('DataPengajuan') }}/pending" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>            

</div>
  <div class="row">
   <br>
  <br>

		<div class="col-md-12">
          <!-- small box -->
          	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:5%">Nomor Order</th>
			<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
			<th style="text-align:center; width:17%">Tgl Mulai</th>
			<th style="text-align:center; width:20%">Status Terakhir</th>
			<th style="text-align:center; width:10%">SLA/Waktu Selesai</th>			
			
			<th style="text-align:center; width:7%">Detail</th>
		</tr>
		</thead>
		<tbody>
			<?php 
						$i =1;
				if(!empty($draf)){
					foreach($draf as $n1){
						$info = '';
						$view = '';

						if ($n1->status == 4)
						{
						$status1 ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";
					    $view = URL('DataPengajuan/view/'.$n1->id_pengajuan);
						}
					    else if ($n1->status == 0)
						{
						$status1 = "<div style='background-color:red;color:white;'>Draft</div>";
						$view = URL('sample/'.$n1->id_pengajuan);
						}
                        else
                        {
						$status1 = $n1->output;
						$view = URL('DataPengajuan/view/'.$n1->id_pengajuan);
						}

						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n1->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->created_at.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$status1.'</td>';
						echo '<td style="vertical-align: middle;">'.$status1.'</td>';

						echo '<td align="center" style="vertical-align: middle;">
						<a href="'.$view.'" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
			</td>';
						echo '</tr>';
					}
				}
				
				if(!empty($pengajuan)){
					foreach($pengajuan as $n){	
						$info = '';					
						$view = '';					
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						//$waktu=date_create($n->waktu);
						$w1 = ($n->waktu*0.5)*60;
						$w2 = ($n->waktu*0.3)*60;
						$w3 = ($n->waktu*0.2)*60;
						$date1 = strtotime($n->start); 
					    if($n->stat == 1)
						{	
						$sekarang = date('Y-m-d H:i:s');
						}else
						{
						$sekarang = $n->end;	
						}	
						
     					$date2 = strtotime($sekarang);  
						$diff = abs($date2 - $date1);
						$years = floor($diff / (365*60*60*24)); 
						$months = floor(($diff - $years * 365*60*60*24)/ (30*60*60*24));  
						$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24)); 
						$hours = floor(($diff - $years * 365*60*60*24- $months*30*60*60*24 - $days*60*60*24)/(60*60));
						$minutes = floor(($diff - $years * 365*60*60*24- $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);					
						$totalwaktu = $days*60*24 + $hours*60 + $minutes;
						$lamakerja = round($totalwaktu / 60,2);
					
						if ($n->status == 4)
						{
						 $status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";
					    $view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}
					    else if ($n->status == 0)
						{
						$status = "<div style='background-color:red;color:white;'>Draft</div>";
						$view = URL('sample/'.$n->id_pengajuan);
						}
                        else
                        {
						$status = $n->aktivitas;
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}	
						
						

                        if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3)
						{
						 $st ="<div style='background-color:red;color:white;'> ".$n->waktu."/".$lamakerja." -Jam</div>";
					   	}
						else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
						{
						$st ="<div style='background-color:yellow;color:red;'> ".$n->waktu."/".$lamakerja." -Jam</div>";	
						}
						
						else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
						{
						$st ="<div style='background-color:green;color:white;'> ".$n->waktu."/".$lamakerja." -Jam</div>";
						}
                        else
						{
						$st ="<div> ".$n->waktu."/".$lamakerja." -Jam</div>";	
						}							
              							
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';	
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';													
						echo '<td style="vertical-align: middle;">'.$n->start.'</td>';										
						echo '<td style="vertical-align: middle;">'.$status.' </td>';	
						echo '<td style="vertical-align: middle;">'.$st.'</td>';						
						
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
    getJml4();
//box1 (total request)
function getJml1(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'all', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            $("#totalbox1").text(response);
        }
    });
}

// box 2 (request disetujui)
function getJml2(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'baru', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox2").text(response);
			//$("#tahun").text(tahun);
        }
    });
}

function currencyFormat(num) {
  return 'Rp' + num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, 'Rp.1,')
}

//box 4 (waiting)
function getJml3(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'selesai', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            //var response = currencyFormat(response);
            $("#totalbox4").text(response);
        }
    });
}



function getJml4(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'pending', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox3").text(response);
        }
    });
}
// function getJml3(){
//     var url = '';       

//     $.ajax({
//         url:url,
//         dataType:'json',
//         error:function(){
//             alert("error occured!!!");
//         },
//         success:function(data){
           
//             $("#totalbox8").text(data[0].Total);
// 			//$("#tahun").text(tahun);
//         }
//     });
// }
</script>

<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
@endsection
