@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')

<div class="card-body">	
<div class="row">

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-blue">
            <div class="inner">
              <h3><label id="totalbox1">0</label></h3>
               <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

              <p>JUMLAH ORDER</p>
            </div>
            <div class="icon">
              <i class="ion ion-erlenmeyer-flask-bubbles"></i>
            </div>
            <!-- <a href="{{url('dashboard/sample-list')}}" class="small-box-footer"> -->
            <a href="{{url('order-detail')}}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			  <h3><label id="totalbox2">0</label></h3>
              <!--<h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

              <p>JUMLAH PELANGGAN </p>
            </div>
            <div class="icon">
              <i class="ion-android-people"></i>
            </div>
            <a href="{{url('user/pelanggan')}}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3><label id="totalbox4">0</label><sup style="font-size: 20px"></sup></h3> 
			  <!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->
                
              <p>Nilai PNBP dalam juta (Rp.)</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="{{url('/dashboard/nilai-pnbp/00')}}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">          
          <a href="{{url('/dashboard/nilai-pnbp/00')}}">
            <div id="container-speed" style="width: 250px; height: 170px; float: left"></div>
          </a>           
		   <input type="hidden" value="" name="plan" id="plan">
		    <input type="hidden" value="" name="pnbp" id="pnbp">
        
         </div>
        </div>            
</div>
</div>
    <div class="row">
    <div class="col-md-12" style="padding-left:50px;">       		
			<script type='text/javascript' src='https://prod-apsoutheast-a.online.tableau.com/javascripts/api/viz_v1.js'></script><div class='tableauPlaceholder' style='width: 1250px; height: 827px;'><object class='tableauViz' width='1250' height='827' style='display:none;'><param name='host_url' value='https%3A%2F%2Fprod-apsoutheast-a.online.tableau.com%2F' /> <param name='embed_code_version' value='3' /> <param name='site_root' value='&#47;t&#47;bppitrial' /><param name='name' value='Persebaranpelanggannasional&#47;DashboardPerformanceReviewCustomer' /><param name='tabs' value='no' /><param name='toolbar' value='false' /><param name='showAppBanner' value='false' /></object></div>	
	</div>
	</div>
            <div class="row">
                <div class="col-md-6">
                    
					<div id="getChart1"></div>
					
					
                    
                </div>
                <div class="col-md-6">
				   <div id="surve"></div>
				                    
                </div>
            </div>
			
			
    
  

</div>

<script src="https://code.highcharts.com/maps/modules/map.js"></script>
<script src="https://code.highcharts.com/maps/modules/data.js"></script>
<script src="https://code.highcharts.com/maps/highmaps.js"></script>
<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>

<script src="{{url('json/provinsi.geojson')}}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/proj4js/2.3.6/proj4.js"></script>

<script src="https://us-east-1.online.tableau.com/javascripts/api/tableau-2.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
<script src="https://code.highcharts.com/modules/treemap.js"></script>
<script src="https://code.highcharts.com/maps/modules/drilldown.js"></script>
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet" type="text/css" />

<script language = "JavaScript">
   	
// Base path to maps
    getJml1();
    getJml2();
    getJml3();
	//getJml4();
   	getPlan();
	getChart1(2021);
	getChart2(2021);
	// getChart3(2020);
	// getChart4(2020);
    //getPeta1(2021);
	getSurve(2021);    
	
$(document).ready(function(){
  
  reloadGauge();
  
});

function reloadGauge(){
  var url = "{{ url('dashboard/sum-plan-vs-actual') }}";       

  $.ajax({      
      url: url,
      type:'GET',
      error:function(XMLHttpRequest){
          console.log(XMLHttpRequest);
      },
      success:function(response){
        // debugger;
       var plan = response.plan/1000000;
       var actual = response.actual/1000000;
       getgaug(2021,plan,actual);
       //get Actual (pnbp)
      //  var url = "{{ route('data_request') }}";       

      //   $.ajax({
      //       data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
      //       url: url,
      //       type:'POST',
      //       // dataType:'json',
      //       error:function(XMLHttpRequest){
      //           console.log(XMLHttpRequest);
      //       },
      //       success:function(response){   
      //           //error_log('sarwo');
      //           console.log(response);			
      //           var pnbpval = parseFloat(response)/1000000;
      //           var pnbp = $.number(pnbpval,0, ',' );
      //           if(pnbp==''){
      //             pnbp="0";
      //           }

      //           //final                
      //           getgaug(2021,plan,pnbp);

      //       }
      //   });
        
        //end pnbp
      }
  });
}

function getPeta2(tahun){
var H = Highcharts,
  map = H.maps['countries/id/id-all'],
  chart;

// Add series with state capital bubbles
Highcharts.getJSON("{{url('us-capitals.json')}}", function (json) {
  var data = [];
  json.forEach(function (p) {
    p.z = p.population;
    data.push(p);
  });

  chart = Highcharts.mapChart('container', {
    title: {
      text: 'Highmaps lat/lon demo'
    },

    tooltip: {
      pointFormat: '{point.capital}, {point.parentState}<br>' +
        'Lat: {point.lat}<br>' +
        'Lon: {point.lon}<br>' +
        'Population: {point.population}'
    },

    xAxis: {
      crosshair: {
        zIndex: 5,
        dashStyle: 'dot',
        snap: false,
        color: 'gray'
      }
    },

    yAxis: {
      crosshair: {
        zIndex: 5,
        dashStyle: 'dot',
        snap: false,
        color: 'gray'
      }
    },

    series: [{
      name: 'Basemap',
      mapData: map,
      borderColor: '#606060',
      nullColor: 'rgba(200, 200, 200, 0.2)',
      showInLegend: false
    }, {
      name: 'Separators',
      type: 'mapline',
      data: H.geojson(map, 'mapline'),
      color: '#101010',
      enableMouseTracking: false,
      showInLegend: false
    }, {
      type: 'mapbubble',
      dataLabels: {
        enabled: true,
        format: '{point.capital}'
      },
      name: 'Cities',
      data: data,
      maxSize: '12%',
      color: H.getOptions().colors[0]
    }]
  });
});

// Display custom label with lat/lon next to crosshairs
document.getElementById('container').addEventListener('mousemove', function (e) {
  var position;
  if (chart) {
    if (!chart.lab) {
      chart.lab = chart.renderer.text('', 0, 0)
        .attr({
          zIndex: 5
        })
        .css({
          color: '#505050'
        })
        .add();
    }

    e = chart.pointer.normalize(e);
    position = chart.fromPointToLatLon({
      x: chart.xAxis[0].toValue(e.chartX),
      y: chart.yAxis[0].toValue(e.chartY)
    });

    chart.lab.attr({
      x: e.chartX + 5,
      y: e.chartY - 22,
      text: 'Lat: ' + position.lat.toFixed(2) + '<br>Lon: ' + position.lon.toFixed(2)
    });
  }
});

document.getElementById('container').addEventListener('mouseout', function () {
  if (chart && chart.lab) {
    chart.lab.destroy();
    chart.lab = null;
  }
});
}
function getgaug(tahun, plan, pnbp){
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
			//var plan = 100; //parseFloat($('#plan').val());
			//var pnbp = 50;// parseFloat($('#pnbp').val());
			console.log(pnbp);
            $('#container-speed').highcharts(Highcharts.merge(gaugeOptions, {

                yAxis: {
                    min: 0,
                    max: plan,
                    title: {
                        text: 'Target Vs Actual'
                    }
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Target',
                    data: [pnbp],
                    dataLabels: {
                        format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                            ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y}</span><br/>' +
                               '<span style="font-size:12px;color:silver">Juta (Rp.)</span></div>'
                    },
                    tooltip: {
                        valueSuffix: ' Juta (Rp.)'
                    }
                }]
            }));
			
			
			var chartitle = {
                text: 'Sumber Pendapatan PNPB'
            }
            $('#pnpb').highcharts({
                title: chartitle,
                series: treeseries
            });		
	
}
	
	

function getSurve(tahun){
$(".highcharts-credits").hide();
Highcharts.chart('surve', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'SURVEY PELANGGAN'
    },
    subtitle: {
        text: 'BPPI KEMENPERIN'
    },
	xAxis: {
        categories: [
            'Aceh',
            'Manado',
            'Ambon'
        ],
        crosshair: true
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
        name: 'Tidak Puas',
        color : 'red',
        data: [18, 18, 12]

    }, {
        name: 'Cukup',
        color : 'yellow',
        data: [24, 27, 16]

    }, {
        name: 'Puas',
        color : 'green',
        data: [58, 55, 72]

    }]
});

}	
	
function getPeta1(tahun){
	var data = Highcharts.geojson(Highcharts.maps['countries/id/id-all']),
        separators = Highcharts.geojson(Highcharts.maps['countries/id/id-all'], 'mapline'),
        // Some responsiveness
        small = $('#peta').width() < 800;


	var b = ''
     $.each(data, function (i) {
        this.drilldown = this.properties['CC_1'];
		
	       var b = '';
		   var url = "{{route('data_request')}}";
			$.ajax({
            data: {dataRequest:'prop',kode:this.drilldown, _token: "{{ csrf_token() }}",},
			url: url,
			async: false,
			type:'POST',
			   error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			},
			success:function(response){
			 b +=  response;		
          	}             			
			});		
		this.value = b;		  
    });
	
Highcharts.mapChart('peta', {
        chart: {
            events: {
                drilldown: function (e) {
                    if (!e.seriesOptions) {
                        var chart = this,
                            mapKey = e.point.drilldown,
                            // Handle error, the timeout is cleared on success
                            fail = setTimeout(function () {
                                if (!Highcharts.maps[mapKey]) {
                                    chart.showLoading('<i class="icon-frown"></i> Failed loading ' + e.point.name);
                                    fail = setTimeout(function () {
                                        chart.hideLoading();
                                    }, 1000);
                                }
                            }, 3000);

                        // Show the spinner
                        chart.showLoading('<i class="icon-spinner icon-spin icon-3x"></i>'); // Font Awesome spinner

                        // Load the drilldown map
                          $.getScript('{{url('json/')}}/'+encodeURIComponent(mapKey) + '.geojson', function () {

                            data = Highcharts.geojson(Highcharts.maps[mapKey]);

                            // Set a non-random bogus value
							var c = ''
                            $.each(data, function (i) {								
                     					
								var kode_kab = this.properties['kode_kab'];
								var kab = this.properties['kabupaten'];
									
									  // var b = '';
									   var url = "{{route('data_request')}}";
										$.ajax({
										data: {dataRequest:'kab',kode:kode_kab, _token: "{{ csrf_token() }}",},
										url: url,
										async: false,
										type:'POST',
										   error:function(XMLHttpRequest){
											console.log(XMLHttpRequest);
										},
										success:function(response){
										 c =  response;
                                        										 
										}             			
										});	
									   console.log(kode_kab + '==' +c+ '==' +kab);
									   this.value = c;									
                                      //this.value = 2000000;
								
								
                            });

                            // Hide loading and add series
                            chart.hideLoading();
                            clearTimeout(fail);
                            chart.addSeriesAsDrilldown(e.point, {
                                name: 'Jumlah Pelanggan dalam Kabupaten',
                                data: data,
								dataLabels: {
                                    enabled: true,
                                    format: '{point.properties.kabupaten}'
                                }
                            });
                        });
                    }

                    this.setTitle("Jumlah Pelanggan dalam Kabupaten", { text: e.point.name });
                },
                drillup: function () {
                    this.setTitle(null, { text: '' });
                }
            }
        },
        title: {
            text: 'Persebaran Pelanggan'
        },

        subtitle: {
            text: '',
            floating: true,
            align: 'right',
            y: 50,
            style: {
                fontSize: '16px'
            }
        },

        legend: small ? {} : {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle'
        },

        colorAxis: {
            min: 0,
            minColor: '#E6E7E8',
            maxColor: '#005645'
        },

        mapNavigation: {
            enabled: true,
            buttonOptions: {
                verticalAlign: 'bottom'
            }
        },

        plotOptions: {
            map: {
                states: {
                    hover: {
                        color: '#EEDD66'
                    }
                }
            }
        },		
		series: [{
			data:data,
			//type: 'mappolygon',
            name: 'Persebaran Pelanggan Dalam Propinsi',
            dataLabels: {
                enabled: true,
                format: '{point.properties.NAME_1}'
            }	
           },
		   {
			type: 'mapline',
			data: separators,
			color: 'silver',
			enableMouseTracking: false,
			animation: {
				duration: 500
			}
		   }],
		
		    drilldown: {
            activeDataLabelStyle: {
                color: '#FFFFFF',
                textDecoration: 'none',
                textOutline: '1px #000000'
            },
            drillUpButton: {
                relativeTo: 'spacingBox',
                position: {
                    x: 0,
                    y: 60
                }
            }
        }
    });
}	
function getPeta2(tahun){
	var H = Highcharts,
  map = H.maps['countries/id/id-all'],
  chart;

// Add series with state capital bubbles
Highcharts.getJSON("{{url('us-capitals.json')}}", function (json) {
  var data = [];
  json.forEach(function (p) {
    p.z = p.population;
    data.push(p);
  });

  chart = Highcharts.mapChart('container', {
    title: {
      text: 'Highmaps lat/lon demo'
    },

    tooltip: {
      pointFormat: '{point.capital}, {point.parentState}<br>' +
        'Lat: {point.lat}<br>' +
        'Lon: {point.lon}<br>' +
        'Population: {point.population}'
    },

    xAxis: {
      crosshair: {
        zIndex: 5,
        dashStyle: 'dot',
        snap: false,
        color: 'gray'
      }
    },

    yAxis: {
      crosshair: {
        zIndex: 5,
        dashStyle: 'dot',
        snap: false,
        color: 'gray'
      }
    },

    series: [{
      name: 'Basemap',
      mapData: map,
      borderColor: '#606060',
      nullColor: 'rgba(200, 200, 200, 0.2)',
      showInLegend: false
    }, {
      name: 'Separators',
      type: 'mapline',
      data: H.geojson(map, 'mapline'),
      color: '#101010',
      enableMouseTracking: false,
      showInLegend: false
    }, {
      type: 'mapbubble',
      dataLabels: {
        enabled: true,
        format: '{point.capital}'
      },
      name: 'Cities',
      data: data,
      maxSize: '12%',
      color: H.getOptions().colors[0]
    }]
  });
});

// Display custom label with lat/lon next to crosshairs
document.getElementById('container').addEventListener('mousemove', function (e) {
  var position;
  if (chart) {
    if (!chart.lab) {
      chart.lab = chart.renderer.text('', 0, 0)
        .attr({
          zIndex: 5
        })
        .css({
          color: '#505050'
        })
        .add();
    }

    e = chart.pointer.normalize(e);
    position = chart.fromPointToLatLon({
      x: chart.xAxis[0].toValue(e.chartX),
      y: chart.yAxis[0].toValue(e.chartY)
    });

    chart.lab.attr({
      x: e.chartX + 5,
      y: e.chartY - 22,
      text: 'Lat: ' + position.lat.toFixed(2) + '<br>Lon: ' + position.lon.toFixed(2)
    });
  }
});

document.getElementById('container').addEventListener('mouseout', function () {
  if (chart && chart.lab) {
    chart.lab.destroy();
    chart.lab = null;
  }
});
}	
function getChart1(tahun){
	var tahun = 2020;
	var url = "{{ route('getchart1')}}";       
    var data = "tahun="+tahun;
    $.ajax({
        data: {tahun:tahun, _token: "{{ csrf_token() }}",},
        url: url,
        dataType: 'json',        
        error: function () {
            alert("error occured!!!");
        },
        success: function (data) {

            //set data source
            var d = new Date();
            var currentyear = d.getFullYear();
            var _data = [];
            for (i = 0; i < data.length; i++) {
                                
                //var nilaiy=parseFloat(data[i].NilaiPersentasi)/data[i].total*100;
                var nilaiy=parseFloat(data[i].jumlah);

                if(i==0){
                    _data.push({
                        name: data[i].nama_satker,                        
                        y: nilaiy,
                        sliced: true,
                        selected: true
                    });
                }
                else{
                    _data.push({
                        name: data[i].nama_satker,
                        y: nilaiy
                    });
                }
                
            }

            //chart here..
            Highcharts.chart('getChart1', {
                chart: {
                    plotBackgroundColor: null,
                    plotBorderWidth: null,
                    plotShadow: false,
                    type: 'pie'
                },
                title: {
                    text: 'DISTRIBUSI PELANGGAN'
                },
                tooltip: {
                    pointFormat: '{series.name}: <b>{series.jumlah}%</b>'
                },
                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function () {
                                   // loadChart1Detail(tahun, this.name);
                                    // location.href = '<php echo site_url('home/dataperdinas'); ?>' //+
                                    // //+'?value=' + this.x; //untuk value
                                    // +'?jenis=' + this.name; //untuk name
                                }
                            }
                        }
                    }
                },
                series: [{
                    name: 'Baristan',
                    colorByPoint: true,
                    data: _data                    
                }]
            });
            //end
        }
    });

}	


function getChart2(tahun){
	var tahun = 2020;
	var url = "{{ route('getchart1')}}";       
    var data = "tahun="+tahun;
    $.ajax({
        data: {tahun:tahun, _token: "{{ csrf_token() }}",},
        url: url,
        dataType: 'json',        
        error: function () {
            alert("error occured!!!");
        },
        success: function (data) {

            //set data source
            var d = new Date();
            var currentyear = d.getFullYear();
            var _data = [];
            for (i = 0; i < data.length; i++) {
                                
                //var nilaiy=parseFloat(data[i].NilaiPersentasi)/data[i].total*100;
                var nilaiy=parseFloat(data[i].jumlah);

                if(i==0){
                    _data.push({
                        name: data[i].nama_satker,                        
                        y: nilaiy,
                        sliced: true,
                        selected: true
                    });
                }
                else{
                    _data.push({
                        name: data[i].jumlah,
                        y: nilaiy
                    });
                }
                
            }

            //chart here..
            Highcharts.chart('getChart21', {
                chart: {
                    plotBackgroundColor: null,
                    plotBorderWidth: null,
                    plotShadow: false,
                    type: 'pie'
                },
                title: {
                    text: 'SURVEY LEMBAGA PENGGUNA'
                },
                tooltip: {
                    pointFormat: '{series.name}: <b>{pseries.jumlah}%</b>'
                },
                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function () {
                                   // loadChart1Detail(tahun, this.name);
                                    // location.href = '<php echo site_url('home/dataperdinas'); ?>' //+
                                    // //+'?value=' + this.x; //untuk value
                                    // +'?jenis=' + this.name; //untuk name
                                }
                            }
                        }
                    }
                },
                series: [{
                    name: 'nama_satker',
                    colorByPoint: true,
                    data: _data                    
                }]
            });
            //end
        }
    });

}	


function getChart3(tahun){
	var tahun = 2020;
	var url = "{{ route('getchart3')}}";       
    var data = "tahun="+tahun;
    $.ajax({

        url: url,
        dataType: 'json',
        error: function () {
            alert("error occured!!!");
        },
        success: function (data) {

            //set data source
            var d = new Date();
            var currentyear = d.getFullYear();
            var category = [];
            var datanya = [];
			
            for (i = 0; i < data.length; i++) {
				var satker = data[i].nama_satker;
				var satker = satker.replace(/Balai Riset dan Standardisasi Industri/, ''); 
                category.push(satker);
                datanya.push(parseFloat(data[i].jumlah));                
            }

            //chart here..
            Highcharts.chart('getChart3', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'SUMBER PENDAPATAN PNBP' //'PENCAPAIAN SPM BERDASARKAN PROVINSI'
                },
                xAxis: {
                    categories: category 
                },
                yAxis: [{
                    min: 0,
                    title: {
                        text: ''
                    }
                }],
                legend: {
                    shadow: false
                },
                tooltip: {
                    pointFormat: '{series.name}: <b>{series.jumlah}%</b>'
                },
                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function () {                                  
                                    this.options.key;
                                }
                            }
                        }
                    }
                },
                series: [{
                    name: 'Baristan',
                    color: 'rgba(18,170,10,1)',
                    data: datanya                    
                }]
            });
            //end
        }
    });

}
function getChart4(tahun){
  var tahun = 2020;
  var url = "{{ route('getchart4')}}";       
   var data = "tahun="+tahun;
  $.ajax({
	 url: url,
        dataType: 'json',
        error: function () {
            alert("error occured!!!");
        },	
    success: function(list) {
      $.each(list, function(i, item) {
		
		// options.category.push({
          // bulan: item.bulan         
        // }); 
		//console.log(item.bulan);
		//options.xAxis.categories = item.bulan;
		options.xAxis.categories = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des']
        options.series.push({
          name: item.name,
          data: item.jumlah
        });
		
      });

      var chart = new Highcharts.Chart(options);

      function showValues() {
        $('#alpha-value').html(chart.options.chart.options3d.alpha);
        $('#beta-value').html(chart.options.chart.options3d.beta);
        $('#depth-value').html(chart.options.chart.options3d.depth);
      }

      // Activate the sliders
      $('#sliders input').on('input change', function() {
        chart.options.chart.options3d[this.id] = this.value;
        showValues();
        chart.redraw(false);
      });
      showValues();
    }
  });
   var options = {
    chart: {
      renderTo: 'getChart4',
      type: 'column',
      options3d: {
        enabled: true,
        alpha: 0,
        beta: 0,
        depth: 0,
        viewDistance: 25
      }
    },
    title: {
      text: 'PENERIMAAN BARISTAN DALAM BULAN'
    },
    subtitle: {
      text: 'BPPI KEMENPERIN'
    },
    plotOptions: {
      column: {
        depth: 0
      }
    },
    series: [],
    xAxis: {
      categories: [] 
    },
    credits: {
      enabled: false
    }
  };

}	

function getJml1(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'sampleall', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
			if(response > 0){
			response =response;
			}else
			{
			response = 0;	
			}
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

//box 4 (waiting)
function getJml3(){
    // var url = "{{ route('data_request') }}";       

    // $.ajax({
    //     data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
    //     url: url,
    //     type:'POST',
    //     // dataType:'json',
    //     error:function(XMLHttpRequest){
    //         console.log(XMLHttpRequest);
    //     },
    //     success:function(response){   
    //         //error_log('sarwo');
    //         debugger;
    //         console.log(response);			
    //       	var pnbp = parseFloat(response)/1000000;
		// 	var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
		// 	$('#pnbp').val(pnbp);	
    //   if(rp==''){
    //     rp="0";
    //   }
		// 	$("#totalbox4").text(rp);	
    //         //error_log			
    //     }
    // });

    var url = "{{ route('data_request3') }}";       

    $.ajax({
        data: {dataRequest:'pnpb',kode:'00', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){   
            //error_log('sarwo');
            // debugger;
            console.log(response);			
          	var pnbp = parseFloat(response)/1000000;
			var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
			$('#pnbp').val(pnbp);	
      if(rp==''){
        rp="0";
      }
			$("#totalbox4").text(rp);	
            //error_log			
        }
    });
}



function getPlan(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'target', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           var plan = response/1000000;
		   $('#plan').val(plan);         
        }
    });
}


 
</script>	
		
@endsection
