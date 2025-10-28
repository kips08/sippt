@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<!-- <link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" /> -->
@section('isi')
<div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-blue">
            <div class="inner">
              <!-- <h3><label id="totalbox1"></label></h3> -->
			   <h3><label id="totalbox1"></label><sup style="font-size: 20px"></sup></h3>
              <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

              <p>TOTAL ORDER</p>
            </div>
            <div class="icon">
             <i class="ion ion-erlenmeyer-flask-bubbles"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan')}}/sample" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
            <div class="small-box-footer"><br></div>
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			 <h3><label id="totalbox2"></label><sup style="font-size: 20px"></sup></h3>
              <!--  <h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

              <p>TOTAL ORDER BELUM SELESAI </p>
            </div>
            <div class="icon">
              <i class="ion ion-erlenmeyer-flask-bubbles"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/samplein" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
            <div class="small-box-footer"><br></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
             <!--  <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3> -->

              <p>TOTAL ORDER  SELESAI</p>
            </div>
            <div class="icon">
              <i class="ion ion-erlenmeyer-flask"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/sampleon" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
            <div class="small-box-footer"><br></div>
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

            <button class="btn btn-outline-secondary" type="button"  id="btnRekap">
					<i class="fa fa-file-excel mr-1"></i> Laporan Rekap
				</button>

            <button class="btn btn-outline-secondary" type="button"  id="btnDetail">
					<i class="fa fa-file-excel mr-1"></i> Laporan Detail
				</button>
            </div>
          </div>
          </form>
		</div>
	</div>
  <div class="row pt-3">
    <div class="col-md-12">
          <!-- small box -->
          <div class="table-responsive">
          	<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
                <thead>
                    <tr>
                        <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                        <th style="text-align:center; width:4%">No.</th>
                        <th style="text-align:center; width:17%">Tanggal Pengajuan<br>No.Order</th>
                        <!-- <th style="text-align:center; width:17%">Kode Sample/Alat</th> -->
                        <th style="text-align:center; width:17%">Kategori</th>
                        <th style="text-align:center; width:17%">Keterangan</th>
                        <th style="text-align:center; width:17%">Tgl Mulai</th>
                        <th style="text-align:center; width:20%">Status Terakhir</th>
                        <th style="text-align:center; width:10%">SLA/Waktu Selesai</th>

                        <th style="text-align:center; width:7%">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuan as $i => $n)
                      <tr>
                          <td class="td-toggle-details pos-rel">
                              <div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                          </td>
                          <td>{{ $i+1 }}</td>
                          <td>{{ $n->created_at_kalibrasi }}</td>
                          <td>{!! $n->jenis_pengujian_html !!}</td>
                          <td>{{ $n->uraian_pengujian }}</td>
                          <td>{{ $n->start }}</td>
                          <td>{!! $n->status_html !!}</td>
                          <td>{!! $n->sla_text !!}</td>
                          <td>
                              <a href="{{ $n->view_url }}" class="btn btn-xs btn-primary">
                                  <i class="fa fa-eye"></i> View
                              </a>
                          </td>
                      </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>




</div>
</div>

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<div id="no-data-message" style="display: none; color: red; margin-top: 10px;">
			Data tidak ditemukan.
		</div>
        <table id="tbl_show" class="d-style table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" style="width:100%">
			<thead>
				<tr>
					<th>Kode Sample</th>
					<th>No</th>
					<th>Parameter</th>
				</tr>
			</thead>
		</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<!-- <script src="https://code.highcharts.com/highcharts.js"></script> -->
<script type="text/javascript">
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
	$('#btnRekap').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="rekap" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnDetail').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="detail" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$(function() {
		$('#example88').dataTable({responsive:true});
	});

       getJml1();
    getJml2();
    getJml3();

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


// var gaugeOptions = {
//     chart: {
//         type: 'solidgauge'
//     },

//     title: null,

//     pane: {
//         center: ['50%', '85%'],
//         size: '140%',
//         startAngle: -90,
//         endAngle: 90,
//         background: {
//             backgroundColor:
//                 Highcharts.defaultOptions.legend.backgroundColor || '#EEE',
//             innerRadius: '60%',
//             outerRadius: '100%',
//             shape: 'arc'
//         }
//     },

//     exporting: {
//         enabled: false
//     },

//     tooltip: {
//         enabled: false
//     },

//     // the value axis
//     yAxis: {
//         stops: [
//             [0.1, '#55BF3B'], // green
//             [0.5, '#DDDF0D'], // yellow
//             [0.9, '#DF5353'] // red
//         ],
//         lineWidth: 0,
//         tickWidth: 0,
//         minorTickInterval: null,
//         tickAmount: 2,
//         title: {
//             y: -70
//         },
//         labels: {
//             y: 16
//         }
//     },

//     plotOptions: {
//         solidgauge: {
//             dataLabels: {
//                 y: 5,
//                 borderWidth: 0,
//                 useHTML: true
//             }
//         }
//     }
// };

// // The speed gauge
// var chartSpeed = Highcharts.chart('container-speed', Highcharts.merge(gaugeOptions, {
//     yAxis: {
//         min: 0,
//         max: 200,
//         title: {
//             text: 'Speed'
//         }
//     },

//     credits: {
//         enabled: false
//     },

//     series: [{
//         name: 'Speed',
//         data: [80],
//         dataLabels: {
//             format:
//                 '<div style="text-align:center">' +
//                 '<span style="font-size:25px">{y}</span><br/>' +
//                 '<span style="font-size:12px;opacity:0.4">km/h</span>' +
//                 '</div>'
//         },
//         tooltip: {
//             valueSuffix: ' km/h'
//         }
//     }]

// }));

// // The RPM gauge
// var chartRpm = Highcharts.chart('container-rpm', Highcharts.merge(gaugeOptions, {
//     yAxis: {
//         min: 0,
//         max: 5,
//         title: {
//             text: 'RPM'
//         }
//     },

//     series: [{
//         name: 'RPM',
//         data: [1],
//         dataLabels: {
//             format:
//                 '<div style="text-align:center">' +
//                 '<span style="font-size:25px">{y:.1f}</span><br/>' +
//                 '<span style="font-size:12px;opacity:0.4">' +
//                 '* 1000 / min' +
//                 '</span>' +
//                 '</div>'
//         },
//         tooltip: {
//             valueSuffix: ' revolutions/min'
//         }
//     }]

// }));

// // Bring life to the dials
// setInterval(function () {
//     // Speed
//     var point,
//         newVal,
//         inc;

//     if (chartSpeed) {
//         point = chartSpeed.series[0].points[0];
//         inc = Math.round((Math.random() - 0.5) * 100);
//         newVal = point.y + inc;

//         if (newVal < 0 || newVal > 200) {
//             newVal = point.y - inc;
//         }

//         point.update(newVal);
//     }

//     // RPM
//     if (chartRpm) {
//         point = chartRpm.series[0].points[0];
//         inc = Math.random() - 0.5;
//         newVal = point.y + inc;

//         if (newVal < 0 || newVal > 5) {
//             newVal = point.y - inc;
//         }

//         point.update(newVal);
//     }
// }, 2000);
$(document).on('click', '#btn-show', function() {
		var id = $(this).data('id');
		var url = "{{ url('depan') }}/show/" + id;
		let groupColumn = 0;
		$('#tbl_show').DataTable({
			processing: true,
			serverSide: true,
			destroy: true,
    		autoWidth: false,
			ajax: {
				url: url,
				dataSrc: function (json) {
					if (json.data.length === 0) {
						// Kamu bisa tampilkan alert atau pesan kustom
						$('#no-data-message').show();
					} else {
						$('#no-data-message').hide();
					}
					return json.data;
				}
			},
			columns: [
				{ data: 'kode_sample', visible: false },
				{
					data: null,
					name: 'no',
					orderable: false,
					searchable: false,
					render: function (data, type, row, meta) {
						return meta.row + meta.settings._iDisplayStart + 1;
					}
				},
				{ data: 'kriteria_uji', name: 'kriteria_uji' },
			],
    		order: [[0, 'asc']], 
			drawCallback: function (settings) {
				var api = this.api();
				var rows = api.rows({ page: 'current' }).nodes();
				var lastGroup = null;

				api.column(groupColumn, { page: 'current' }).data().each(function (group, i) {
					if (lastGroup !== group) {
						// Ambil kode sample & lab dari data di baris pertama grup
						var rowData = api.row(i).data();
						$(rows).eq(i).before(
							`<tr class="group-row" style="background:#f1f1f1;">
								<td>#</td>
								<td colspan="2">Kode Sample: <b>${rowData.kode_sample}</b> | Kode Lab: <b>${rowData.nama_lab}</b></td>
							</tr>`
						);
						lastGroup = group;
					}
				});
			},
			language: {
				emptyTable: "Tidak ada data tersedia",
				zeroRecords: "Tidak ditemukan data yang cocok"
			}
		});
		$('#detailModal').modal('show');
	});
</script>

 
@endsection
