@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')

<div class="box box-success">
 
<div class="box-body">
    <div class='alert alert-info alert-dismissable' id="success-alert">
       
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
        <div id="id_text"><b>Welcome</b></div>
    </div>
	
	<div class="row">
<div class="box box-success">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><label id="totalbox1"></label></h3>
               <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

              <p>JUMLAH SAMPLE</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			  <h3><label id="totalbox2"></label></h3>
              <!--<h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

              <p>JUMLAH PELANGGAN </p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#" class="small-box-footer">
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

              <p>Nilai PNBP (Milliar Rp.)</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div id="container-speed" style="width: 250px; height: 170px; float: left"></div>
        
         </div>
        </div>            
</div>
</div>
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-5">
                    <div id="peta"></div>
					<div id="surve"></div>
                    
                </div>
                <div class="col-md-6">
                    <div id="pelanggan"></div>
                    <div id="layanan"></div>                   
                </div>
            </div>
			
			
        </div>
    </div>
	
	<div class="row">
       <div class="col-md-12">
        
	<div style="width: 600px; margin: 0 auto">
        
        
		
		
    </div>
		
		
      </div>
    </div>
	
	
</div>

</div>

<script src="https://code.highcharts.com/maps/modules/map.js"></script>
<script src="https://code.highcharts.com/maps/modules/data.js"></script>
<!--<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>-->
<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
<script src="https://code.highcharts.com/maps/highmaps.js"></script>
<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>


<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
	

<script language = "JavaScript">

    $(function () {
            var chartype = {
                type: 'solidgauge'
            }
            var chartitle = null
            var chartpane = {
                center: ['50%', '85%'],
                size: '140%',
                startAngle: -90,
                endAngle: 90,
                background: {
                    backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || '#EEE',
                    innerRadius: '60%',
                    outerRadius: '100%',
                    shape: 'arc'
                }
            }
            var chartooltip = {
                enabled: false
            }
            var chartyaxis = {
                stops: [
                    [0.1, '#55BF3B'], // green
                    [0.5, '#DDDF0D'], // yellow
                    [0.9, '#DF5353'] // red
                ],
                lineWidth: 0,
                minorTickInterval: null,
                tickPixelInterval: 400,
                tickWidth: 0,
                title: {
                    y: -70
                },
                labels: {
                    y: 16
                }
            }
            var chartplotoptions = {
                solidgauge: {
                    dataLabels: {
                        y: 5,
                        borderWidth: 0,
                        useHTML: true
                    }
                }
            }
            var gaugeOptions = {
                chart:chartype,
                title: chartitle,
                pane: chartpane,
                tooltip:chartooltip,
                yAxis: chartyaxis,
                plotOptions: chartplotoptions
            };
            // The speed gauge
            $('#container-speed').highcharts(Highcharts.merge(gaugeOptions, {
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
                        format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                            ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y}</span><br/>' +
                               '<span style="font-size:12px;color:silver">km/h</span></div>'
                    },
                    tooltip: {
                        valueSuffix: ' km/h'
                    }
                }]
            }));
            // The RPM gauge
            $('#container-rpm').highcharts(Highcharts.merge(gaugeOptions, {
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
                        format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                            ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y:.1f}</span><br/>' +
                               '<span style="font-size:12px;color:silver">* 1000 / min</span></div>'
                    },
                    tooltip: {
                        valueSuffix: ' revolutions/min'
                    }
                }]
            }));
            // Bring life to the dials
            setTimeout(function () {
                // Speed
                var chart = $('#container-speed').highcharts(),
                    point,
                    newVal,
                    inc;
                if (chart) {
                    point = chart.series[0].points[0];
                    inc = Math.round((Math.random() - 0.5) * 100);
                    newVal = point.y + inc;
                    if (newVal < 0 || newVal > 200) {
                        newVal = point.y - inc;
                    }
                    point.update(newVal);
                }
                // RPM
                chart = $('#container-rpm').highcharts();
                if (chart) {
                    point = chart.series[0].points[0];
                    inc = Math.random() - 0.5;
                    newVal = point.y + inc;

                    if (newVal < 0 || newVal > 5) {
                        newVal = point.y - inc;
                    }
                    point.update(newVal);
                }
            }, 2000);
        });
		
		
		
		
// Base path to maps
    getJml1();
    getJml2();
    getJml3();
    getJml4();
	

	
	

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
function getJml2(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'plg', _token: "{{ csrf_token() }}",},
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
        data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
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



Highcharts.data({
  googleSpreadsheetKey: '14632VxDAT-TAL06ICnoLsV_JyvjEBXdVY-J34br5iXY',

  // Custom handler for columns
  parsed: function (columns) {

    /**
     * Event handler for clicking points. Use jQuery UI to pop up
     * a pie chart showing the details for each state.
     */
    function pointClick() {
      var row = this.options.row,
        $div = $('<div></div>')
          .dialog({
            title: this.name,
            width: 320,
            height: 300
          });

      window.chart = new Highcharts.Chart({
        chart: {
          renderTo: $div[0],
          type: 'pie',
          width: 290,
          height: 240
        },
        title: {
          text: null
        },
        series: [{
          name: 'Votes',
          data: [{
            name: 'Trump',
            color: '#0200D0',
            y: parseInt(columns[3][row], 10)
          }, {
            name: 'Clinton',
            color: '#C40401',
            y: parseInt(columns[2][row], 10)
          }],
          dataLabels: {
            format: '<b>{point.name}</b> {point.percentage:.1f}%'
          }
        }]
      });
    }

    // Make the columns easier to read

    var keys = columns[0],
      names = columns[1],
      percent = columns[7],
      mapData = Highcharts.maps['countries/id/id-all'],
      // Build the chart options
      options = {
        chart: {
          type: 'map',
          map: mapData,
          renderTo: 'container',
          borderWidth: 1
        },

        title: {
          text: 'US presidential election 2016 results'
        },
        subtitle: {
          text: 'Source: <a href="https://transition.fec.gov/pubrec/fe2016/2016presgeresults.pdf">Federal Election Commission</a>'
        },

        legend: {
          align: 'right',
          verticalAlign: 'top',
          x: -100,
          y: 70,
          floating: true,
          layout: 'vertical',
          valueDecimals: 0,
          backgroundColor: ( // theme
            Highcharts.defaultOptions &&
            Highcharts.defaultOptions.legend &&
            Highcharts.defaultOptions.legend.backgroundColor
          ) || 'rgba(255, 255, 255, 0.85)'
        },

        mapNavigation: {
          enabled: true,
          enableButtons: false
        },

        colorAxis: {
          dataClasses: [{
            from: -100,
            to: 0,
            color: '#C40401',
            name: 'Clinton'
          }, {
            from: 0,
            to: 100,
            color: '#0200D0',
            name: 'Trump'
          }]
        },

        series: [{
          data: [],
          joinBy: 'postal-code',
          dataLabels: {
            enabled: true,
            color: '#FFFFFF',
            format: '{point.postal-code}',
            style: {
              textTransform: 'uppercase'
            }
          },
          name: 'Republicans margin',
          point: {
            events: {
              click: pointClick
            }
          },
          tooltip: {
            ySuffix: ' %'
          },
          cursor: 'pointer'
        }, {
          name: 'Separators',
          type: 'mapline',
          nullColor: 'silver',
          showInLegend: false,
          enableMouseTracking: false
        }]
      };
    keys = keys.map(function (key) {
      return key.toUpperCase();
    });
    Highcharts.each(mapData.features, function (mapPoint) {
      if (mapPoint.properties['postal-code']) {
        var postalCode = mapPoint.properties['postal-code'],
          i = $.inArray(postalCode, keys);
        options.series[0].data.push(Highcharts.extend({
          value: parseFloat(percent[i]),
          name: names[i],
          'postal-code': postalCode,
          row: i
        }, mapPoint));
      }
    });

    // Initiate the chart

    window.chart = new Highcharts.Map(options);
  },

  error: function () {
    $('#container').html('<div class="loading">' +
      '<i class="icon-frown icon-large"></i> ' +
      '<p>Error loading data from Google Spreadsheets</p>' +
      '</div>');
  }
});
</script>
		
		
@endsection
