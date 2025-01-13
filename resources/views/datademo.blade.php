@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<style>
#container {
  height: 680px;
  min-width: 310px;
  max-width: 800px;
  margin: 0 auto;
}

.loading {
  margin-top: 10em;
  text-align: center;
  color: gray;
}
</style>
<div class="box box-success">
 
<div id="container" style="height: 500px; min-width: 310px; max-width: 800px; margin: 0 auto"></div>

</div>


<script src="http://cdnjs.cloudflare.com/ajax/libs/proj4js/2.2.2/proj4.js"></script>
<script src="http://code.highcharts.com/maps/highmaps.js"></script>
<script src="http://code.highcharts.com/maps/modules/data.js"></script>
<script src="http://code.highcharts.com/maps/modules/drilldown.js"></script>
<script src="http://code.highcharts.com/mapdata/countries/id/id-all.js"></script>

<link href="http://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet">

<script src="https://code.highcharts.com/highcharts.js"></script>


<script language = "JavaScript">

getPeta2(2020);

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
  
</script>	
		
@endsection
