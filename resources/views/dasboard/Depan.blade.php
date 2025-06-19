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
			   <h3><label id="totalbox1"></label><sup style="font-size: 20px"></sup></h3> 
              <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

              <p>TOTAL SAMPLE</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <!-- <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			 <h3><label id="totalbox2"></label><sup style="font-size: 20px"></sup></h3> 
              <!--  <h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

              <p>TOTAL SAMPLE SELESAI </p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <!-- <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
          </div>
        </div>      
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
             <!--  <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3> -->

              <p>TOTAL SAMPLE BELUM SELESAI</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <!-- <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
          </div>
        </div>            
</div>
  <div class="row">
        <div class="col-md-6">
          <!-- small box -->
          <div id="load_charts"></div>
        </div>
		
		<div class="col-md-6">
          <!-- small box -->
          	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
			<th style="text-align:center; width:30%">Status Pengajuan</th>
			
			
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
						if ($n->status == 4)
						{$status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";}
					    // else if ($n->status == 3)
						// {$status = "<div style='background-color:red;color:white;'>Di Tolak</div>";}
                        else
                        {$status = "Masih Proses";}							
              							
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';															
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';										
						echo '<td style="vertical-align: middle;">'.$status.' </td>';										
						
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
        data: {dataRequest:'sample', _token: "{{ csrf_token() }}",},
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
        data: {dataRequest:'samplein', _token: "{{ csrf_token() }}",},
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

//box 4 (waiting)
function getJml3(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'sampleon', _token: "{{ csrf_token() }}",},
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

function getJml4(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'rjct', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox4").text(response);
        }
    });
}
var gaugeOptions = {
    chart: {
        type: 'solidgauge'
    },

    title: null,

    pane: {
        center: ['50%', '85%'],
        size: '140%',
        startAngle: -90,
        endAngle: 90,
        background: {
            backgroundColor:
                Highcharts.defaultOptions.legend.backgroundColor || '#EEE',
            innerRadius: '60%',
            outerRadius: '100%',
            shape: 'arc'
        }
    },

    exporting: {
        enabled: false
    },

    tooltip: {
        enabled: false
    },

    // the value axis
    yAxis: {
        stops: [
            [0.1, '#55BF3B'], // green
            [0.5, '#DDDF0D'], // yellow
            [0.9, '#DF5353'] // red
        ],
        lineWidth: 0,
        tickWidth: 0,
        minorTickInterval: null,
        tickAmount: 2,
        title: {
            y: -70
        },
        labels: {
            y: 16
        }
    },

    plotOptions: {
        solidgauge: {
            dataLabels: {
                y: 5,
                borderWidth: 0,
                useHTML: true
            }
        }
    }
};

// The speed gauge
var chartSpeed = Highcharts.chart('container-speed', Highcharts.merge(gaugeOptions, {
    yAxis: {
        min: 0,
        max: 200,
        title: {
            text: 'Speed'
        }
    },

    credits: {
        enabled: false
    },

    series: [{
        name: 'Speed',
        data: [80],
        dataLabels: {
            format:
                '<div style="text-align:center">' +
                '<span style="font-size:25px">{y}</span><br/>' +
                '<span style="font-size:12px;opacity:0.4">km/h</span>' +
                '</div>'
        },
        tooltip: {
            valueSuffix: ' km/h'
        }
    }]

}));

// The RPM gauge
var chartRpm = Highcharts.chart('container-rpm', Highcharts.merge(gaugeOptions, {
    yAxis: {
        min: 0,
        max: 5,
        title: {
            text: 'RPM'
        }
    },

    series: [{
        name: 'RPM',
        data: [1],
        dataLabels: {
            format:
                '<div style="text-align:center">' +
                '<span style="font-size:25px">{y:.1f}</span><br/>' +
                '<span style="font-size:12px;opacity:0.4">' +
                '* 1000 / min' +
                '</span>' +
                '</div>'
        },
        tooltip: {
            valueSuffix: ' revolutions/min'
        }
    }]

}));

// Bring life to the dials
setInterval(function () {
    // Speed
    var point,
        newVal,
        inc;

    if (chartSpeed) {
        point = chartSpeed.series[0].points[0];
        inc = Math.round((Math.random() - 0.5) * 100);
        newVal = point.y + inc;

        if (newVal < 0 || newVal > 200) {
            newVal = point.y - inc;
        }

        point.update(newVal);
    }

    // RPM
    if (chartRpm) {
        point = chartRpm.series[0].points[0];
        inc = Math.random() - 0.5;
        newVal = point.y + inc;

        if (newVal < 0 || newVal > 5) {
            newVal = point.y - inc;
        }

        point.update(newVal);
    }
}, 2000);
</script>

 
@endsection
