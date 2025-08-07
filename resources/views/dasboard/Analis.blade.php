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
                                $history = DB::table('tbl_inbox')
                                ->select('users.name','tbl_level.nama_level')
                                ->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id')		
                                ->leftJoin('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')				
                                ->where('tbl_inbox.id_pengajuan', $n->id_pengajuan)
                                ->where('tbl_inbox.status', 1)					
                                ->get();
                                //print_r($history);
                                if ($n->status == 4)
                                {
                                    $status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";					   
                                }					    
                                else
                                {
                                    $status = $n->aktivitas;
                                    if(substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis')
                                    {
                                        $info = '';	
                                        foreach($history as $ph){
                                            $info = $info.', '.$ph->name.' ('.$ph->nama_level.')';						
                                        }
                                        $status = "<b>Menunggu : </b>" .substr($info, 2);
                                    
                                    }else
                                    {
                                        $status = $n->aktivitas;	
                                    }							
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
                                elseif($n->jns_pengujian=="Rancang Bangun")
                                {
                                    $view = URL('DataPengajuan11/view/'.$n->id_pengajuan);
                                }
                                elseif($n->jns_pengujian=="GRK")
                                {
                                $view = URL('grk/view/'.$n->id_pengajuan);
                                }								
                                else { ///Jasa lainya
                                    $view = URL('DataPengajuan12/view/'.$n->id_pengajuan);			
                                }
                                
                                

                                // if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3)
                                // {
                                //     $st ="<div style='background-color:red;color:white;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                // }
                                // else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
                                // {
                                //     $st ="<div style='background-color:yellow;color:red;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                // }
                                //     else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
                                // {
                                //     $st ="<div style='background-color:green;color:white;'>  ".$n->waktu."/".$lamakerja."-Jam</div>";
                                // }
                                // else
                                // {
                                //     $st ="<div> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                // }

                                if($n->st_sample == 2){
                                    $st ="<div style='background-color:green;color:white;'>  ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }else{
                                    $st ="<div style='background-color:red;color:white;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }

                                if($n->jns_pengujian=="Pengujian"){
                                    $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                                } else { 
                                    $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                                }
                        $nomor = substr($n->no_berita_acara,2, 18);  // returns "cde"
                        
					   $digit = substr($n->no_berita_acara,17, 3); 
					   $digit2 = date("d",strtotime($n->created_at_kalibrasi));	   
					   $nomor2 = "IN".$nomor.''.$digit2;
					   $digit3 = substr($nomor2,20, 2);
					   $nomor3 = substr($nomor2,0, -5);					   
					   $digit4 = (int)$digit3 + (int)$digit;

             $tgl_order = date("Y-m-d",strtotime($n->created_at_kalibrasi));	 
             $bln = date("m",strtotime($n->created_at_kalibrasi));  
             $tgl = date("d",strtotime($n->created_at_kalibrasi));  
             $increment = substr($n->no_berita_acara,14);		   
             $nomor_internal = "IN".$nomor.$tgl_order.$increment;
					   $nomor4 = $nomor3.''.$digit4;
             
            
            
            $kode_ba = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                        ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
                        ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                        ->orderBy("id_pengajuan", "asc")
                        ->get();
                        
            $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
            $index = array_search($n->id_pengajuan, $ids);

            $kode_ba_parse = $index + 1;
            $pjg = strlen($kode_ba_parse);

            if ($pjg == 1) {
              $inc = "000" . $kode_ba_parse;
            } else if ($pjg == 2) {
              $inc = "00" . $kode_ba_parse;
            } else if ($pjg == 3) {
              $inc = "0" . $kode_ba_parse;
            } else {
              $inc = $kode_ba_parse;
            }

            $tanpa_increment_ba = substr($n->no_berita_acara,0,14);		   
            $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

            if($n->no_berita_acara != null || $n->no_berita_acara != "") {
              $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
            }else{
             $nomor_final_internal = '';
            }

            if($n->approval_by == AUTH::user()->id && $n->role_id == Session::get('_ROLEID')){
								$bg = 'style="background-color: #d1e7dd;"';
							}else{
								$bg = '';
							}
            //  dd(' nomor: '.$nomor,' digit: '.$digit,' digit2: '.$digit2,' nomor2: '.$nomor2,' digit3: '.$digit3,' nomor3: '.$nomor3,' digit4: '.$digit4,' nomor4: '.$nomor4);
             
                       echo '<tr '.$bg.'>';
                       echo '<td class="td-toggle-details pos-rel">
                                        <div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                                    </td>';
                      echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
                                //echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
                     echo '<td style="vertical-align: middle;">'.$n->created_at_kalibrasi.'<br>'.$nomor_final_internal.'</td>';
                    //  echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
                     echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
                     echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
                     echo '<td style="vertical-align: middle;">'.$n->start.'</td>';
                                echo '<td style="vertical-align: middle;">'.$status.' </td>';
                                echo '<td style="vertical-align: middle;">'.$st.'</td>';

                                echo '<td align="center" style="vertical-align: middle;">
                                <a href="'.$view.'" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
						<br>
						<br>
						<button type="button" class="btn btn-xs btn-success" data-id="'.$n->id_pengajuan.'" id="btn-show">Show</button>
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
