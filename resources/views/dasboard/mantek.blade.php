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
            <!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><a href="{{ route('DataPengajuan') }}/baru" id="totalbox2"></a></h3>

              <p>TOTAL ORDER BARU</p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/baru" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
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
            <!-- <a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
          </div>
        </div>
              
</div>
<div class="row pt-3"  >
		<div class="col-md-12">
		<form method="get" id="form1" name="form1" action="{{ url('depan') }}">
    <div class="form-group row">
            <div class="col-md-2">
              <label for="jenisPengujian" class="mb-0">
                Jenis Pengujian
              </label>
            </div>
            <div class="col-md-6">
              <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="jenisPengujian" name="jenisPengujian">
                <option value="All" <?php echo $jenisPengujian=="All"?"selected":""?> >Semua Pengujian</option>
                @foreach ($jns_uji as $s)
                    <option value="{{ $s->kode_uji }}" {{ ( $s->kode_uji == $jenisPengujian ) ? 'selected' : '' }} > {{$s->jns_pengujian}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
              <label for="based-on" class="mb-0">
                Berdasarkan
              </label>
            </div>
            <div class="col-md-6">
              <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="based" name="based">
              <option value="pengajuan" <?php echo $based=="pengajuan"?"selected":""?> >Tanggal Pengajuan</option>
                <option value="mulai" <?php echo $based=="mulai"?"selected":""?> >Tanggal Mulai</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
                <label for="tgl1" class="mb-0">
                  Tanggal
                </label>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input class="form-control tgl datepicker" name="tgl1" id="tgl1" placeholder="Tgl Mulai"  type="text" value="{{$tgl1}}" > 
                <span class="input-group-text">s/d</span>
                <input class="form-control tgl datepicker" name="tgl2" id="tgl2" placeholder="Tgl Selesai"  type="text"  value="{{$tgl2}}" > 
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="offset-md-2 col-md-10 text-nowrap">
              <button class="btn btn-outline-primary" type="button" id="btnFilter">
              <i class="fa fa-search mr-1"></i>
              Filter
            </button>

            <button class="btn btn-outline-secondary" type="button"  id="btnExcel">
              <i class="fa fa-file-excel mr-1"></i>
              Excel
            </button>
            <button class="btn btn-outline-secondary" type="button"  id="btnPdf">
              <i class="fa fa-file-pdf mr-1"></i> PDF
            </button>
            </div>
          </div>
          </form>
		</div>
	</div>
  <div class="row">
  
		<div class="col-md-12">
          <!-- small box -->
    	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>			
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
						//$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}	
												if($n->jns_pengujian=="Pengujian"){						   
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);		
					    } 
						elseif($n->jns_pengujian=="Sampling dan Pengujian")
                        {
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}
						elseif($n->jns_pengujian=="Kalibrasi")
                        {
						$view = URL('DataPengajuan3/view/'.$n->id_pengajuan);
						}
						elseif($n->jns_pengujian=="Sertifikasi")
                        {
						$view = URL('DataPengajuan4/view/'.$n->id_pengajuan);
						}
								elseif($n->jns_pengujian=="Pelatihan")
								{
								$view = URL('DataPengajuan5/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Inspeksi Teknis")
								{
								$view = URL('DataPengajuan6/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Teknologi Proses dan Mesin")
								{
								$view = URL('DataPengajuan7/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Konsultasi")
								{
								$view = URL('DataPengajuan8/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Inkubator Bisnis")
								{
								$view = URL('DataPengajuan9/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Teknologi Informasi")
								{
								$view = URL('DataPengajuan10/view/'.$n->id_pengajuan);
								}							
								else { ///Jasa lainya
								$view = URL('DataPengajuan11/view/'.$n->id_pengajuan);			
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
						$st ="<div style='background-color:green;color:red;'> ".$n->waktu."/".$lamakerja." -Jam</div>";
						}
                        else
						{
						$st ="<div> ".$n->waktu."/".$lamakerja." -Jam</div>";	
						}							
              							
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';						
						echo '<td style="vertical-align: middle;">'.$n->start.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';													
						echo '<td style="vertical-align: middle;">'.$n->end.'</td>';										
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
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{ asset('assets/highcharts.js') }}"></script>
<script src="{{ asset('assets/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/solid-gauge.js') }}"></script>
<script src="{{ asset('assets/drilldown.js') }}"></script>
<link href="{{ asset('assets/1.12.1-jquery-ui.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/3.2.1-font-awesome.css') }}" rel="stylesheet" type="text/css" />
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
  $('.tgl').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		format:'d-m-Y',
		lang:'en',
		maxDate: new Date()
	});
	$('#btnFilter').click(function(){
		document.form1.target = "_self";
		if ($('#export').length) { $('#export').remove(); }
		document.form1.submit();
	});

	$('#btnExcel').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="xls" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnPdf').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="pdf" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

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

 
@endsection
