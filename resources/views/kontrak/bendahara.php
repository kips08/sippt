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
  <div class="row">
   <br>
  <br>

		<div class="col-md-12">
          <!-- small box -->
          	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:17%">Nomor Kontrak</th>
			<th style="text-align:center; width:17%">Pelanggan</th>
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
						$info = '';					
						$view = '';							
						$status ="<div style='background-color:green;color:white;'>View Order</div>";
					    $view = URL('DataPengajuan2/view/'.$n->id_kontrak);					
					   
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';	
						echo '<td style="vertical-align: middle;">'.$n->nomor_kontrak.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->kd_lg.'</td>';													
						echo '<td style="vertical-align: middle;">'.$n->tgl_mulai.'</td>';										
						echo '<td style="vertical-align: middle;">'.$n->tgl_berakhir.'</td>';	
						echo '<td style="vertical-align: middle;"></td>';						
						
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
<script src="{{url('assets/theme_admin/js/plugins/datatables/jquery.dataTables.js')}}"></script>	
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>	

<script src="https://code.highcharts.com/highcharts.js"></script>
<script type="text/javascript">

// $(document).ready(function (){

    // var d = new Date();
    // var currentyear = d.getFullYear();
    // var a = parseInt(currentyear)-5;

    // for(var i=parseInt(currentyear);i>a;i--){
    //     if(i==currentyear){
    //         $("#tahun").append("<option value='"+i+"' selected>"+i+"</option>")    
    //     }else{
    //         $("#tahun").append("<option value='"+i+"'>"+i+"</option>")
    //     }        
    // }
    $("#success-alert").hide();
	$("input").attr("autocomplete", "off"); 
		

	$(function() {               
		$('#example88').dataTable({});
	});

    getJml1();
    getJml2();
    getJml3();
    getJml4();
 $(".highcharts-credits").hide();
Highcharts.chart('load_charts', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribusi Parameter Uji'
    },
    subtitle: {
        text: 'BPPI KEMENPERIN'
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Jumlah'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:.1f} </b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
	credits: {
		enabled: false
	},

	series: [{
        name: 'Parameter Uji',
        colorByPoint: true,
        data: [{
            name: 'Bau',
            y: 61.41,
            sliced: true,
            selected: true
        }, {
            name: 'Warna',
            y: 11.84
        }, {
            name: '',
            y: 10.85
        }, {
            name: 'Air',
            y: 4.67
        }, {
            name: 'Kekeruhan',
            y: 4.18
        }, {
            name: 'Other',
            y: 2.61
        }]
    }]
}); 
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
        data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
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
