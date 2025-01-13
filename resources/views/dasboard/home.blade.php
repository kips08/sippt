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
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-5">
                    <div id="peta"></div>
                    <div id="load_charts3"></div>
                </div>
                <div class="col-md-6">
                    <div id="load_charts"></div>
                    <div id="load_charts2"></div>
                    <!--style="min-width: 310px; height: 400px; margin: 0 auto"-->
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<!--<script src="{{url('highcarts/code/highcharts.js')}}"></script>-->
<script type='text/javascript' src='https://us-east-1.online.tableau.com/javascripts/api/viz_v1.js'></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/maps/modules/map.js"></script>
<script src="https://code.highcharts.com/maps/modules/data.js"></script>
<!--<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>-->
<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
<script src="https://code.highcharts.com/maps/highmaps.js"></script>
<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>
<script>
// Base path to maps

var data = [
    ['id-3700', 0],
     ['id-ac', 200],
    ['id-ki', 2],
    ['id-jt', 3],
    ['id-be', 4],
     ['id-bt', 500],
    ['id-kb', 600],
    ['id-bb', 7],
    ['id-ba', 8],
    ['id-ji', 9],
    ['id-ks', 10],
    ['id-nt', 11],
    ['id-se', 12],
    ['id-kr', 13],
    ['id-ib', 14],
    ['id-su', 15],
    ['id-ri', 16],
    ['id-sw', 17],
    ['id-la', 18],
    ['id-sb', 19],
    ['id-ma', 20],
    ['id-nb', 21],
    ['id-sg', 22],
    ['id-st', 23],
    ['id-pa', 24],
     ['id-jr', 2500],
    ['id-1024', 26],
    ['id-jk', 27],
    ['id-go', 28],
    ['id-yo', 29],
    ['id-kt', 30],
     ['id-sl', 3100]
    // ['id-sr', 32]
    //['id-ja', 33]
];

/**
Highcharts.mapChart('peta', {
    chart: {
        map: 'countries/id/id-all'
    },

    title: {
        text: 'Distribusi Pelanggan'
    },

    subtitle: {
        text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/id/id-all.js">Indonesia</a>'
    },

    mapNavigation: {
        enabled: true,
        buttonOptions: {
            verticalAlign: 'bottom'
        }
    },

    colorAxis: {
        min: 0
    },

    series: [{
        data: data,
        name: 'Jumlah Pelanggan',
        states: {
            hover: {
                color: '#BADA55'
            }
        },
        dataLabels: {
            enabled: true,
            format: '{point.name}'
        }
    }]
});
***/


$("#success-alert").hide();
$(".highcharts-credits").hide();
Highcharts.chart('load_charts', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Jumlah Total Pelayanan Tahun 2019'
    },
    subtitle: {
        text: 'BPPI KEMENPERIN'
    },
    xAxis: {
        categories: [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec'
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
        name: 'Pengujian',
        data: [49, 71, 106, 129, 144, 176, 135, 148, 216, 194, 95, 54]

    }, {
        name: 'Kalibrasi',
        data: [83, 78, 98, 93, 106, 84, 105, 104, 91, 83, 106, 92]

    }, {
        name: 'Sertifikasi',
        data: [48, 38, 39, 41, 47, 48, 59, 59, 52, 65, 59, 51]

    }, {
        name: 'Pelatihan',
        data: [42, 33, 34, 39, 52, 75, 57, 60, 47, 39, 46, 51]

    }]
});

Highcharts.chart('load_charts2', {
    chart: {
        type: 'bar'
    },
    title: {
        text: 'Jumlah Pelayanan Tahun 2019 Per Baristand Industri'
    },
    subtitle: {
        text: 'BPPI KEMENPERIN'
    },
    xAxis: {
        categories: [
            'Aceh',
            'Medan',
            'Padang',
            'Palembang',
            'Lampung',
            'Manado',
            'Surabaya',
            'Samarinda',
            'Pontianak',
            'Banjarbaru',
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
        series: {
            stacking: 'normal',
            dataLabels: {
                enabled: true
            }
        }
    },
	credits: {
		enabled: false
	},
    series: [{
        name: 'Pengujian',
        data: [118,38,154,155,125,74,71,149,111,76,169]

    }, {
        name: 'Kalibrasi',
        data: [53,54,63,44,96,34,70,71,69,84,73]

    }, {
        name: 'Sertifikasi',
        data: [40, 33, 26, 24, 17, 44, 17, 34, 39, 36, 39]

    }, {
        name: 'Pelatihan',
        data: [33, 23, 29, 14, 37, 12, 22, 23, 25, 5, 38]

    }]
});




Highcharts.chart('load_charts3', {
    chart: {
        type: 'bar'
    },
    title: {
        text: 'Tingkat Kepuasan Pelanggan Per Baristand Industri'
    },
    subtitle: {
        text: 'BPPI KEMENPERIN'
    },
    xAxis: {
        categories: [
            'Aceh',
            'Medan',
            'Padang',
            'Palembang',
            'Lampung',
            'Manado',
            'Surabaya',
            'Samarinda',
            'Pontianak',
            'Banjarbaru',
            'Ambon'
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        max:100,
        title: {
            text: 'Persentase (%)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:.1f} %</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        series: {
            stacking: 'normal',
            dataLabels: {
                enabled: true
            }
        }
    },
	credits: {
		enabled: false
	},
    series: [{
        name: 'Tidak Puas',
        color : 'red',
        data: [18, 18, 12, 12, 13, 7, 17, 11, 13, 10, 12]

    }, {
        name: 'Cukup',
        color : 'yellow',
        data: [24, 27, 16, 4, 30, 3, 4, 36, 30, 37, 8]

    }, {
        name: 'Puas',
        color : 'green',
        data: [58, 55, 72, 84, 57, 90, 79, 53, 57, 53, 80]

    }]
});
// Map
var data = [
    ['DE.SH', 728],
    ['DE.BE', 710],
    ['DE.MV', 963],
    ['DE.HB', 541],
    ['DE.HH', 622],
    ['DE.RP', 866],
    ['DE.SL', 398],
    ['DE.BY', 785],
    ['DE.SN', 223],
    ['DE.ST', 605],
    ['DE.NW', 237],
    ['DE.BW', 157],
    ['DE.HE', 134],
    ['DE.NI', 136],
    ['DE.TH', 704],
    ['DE.', 361]
];

Highcharts.getJSON('https://code.highcharts.com/mapdata/countries/id/id-all.geo.json', function (geojson) {

    // Initiate the chart
    Highcharts.mapChart('container', {
        chart: {
            map: geojson
        },

        title: {
            text: 'Map'
        },

        mapNavigation: {
            enabled: true,
            buttonOptions: {
                verticalAlign: 'bottom'
            }
        },

        colorAxis: {
            tickPixelInterval: 100
        },
        credits: {
    		enabled: false
    	},

        series: [{
            data: data,
            keys: ['code_hasc', 'value'],
            joinBy: 'code_hasc',
            name: 'Random data',
            states: {
                hover: {
                    color: '#a4edba'
                }
            },
            dataLabels: {
                enabled: true,
                format: '{point.properties.postal}'
            }
        }]
    });
});
		</script>
@endsection
