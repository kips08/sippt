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
                        <!-- <th style="text-align:center; width:10%">SLA/Waktu Selesai</th> -->

                        <th style="text-align:center; width:7%">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                      // --- 1. Helper Functions (Logic SLA Tidak Diubah) ---

                      /**
                       * Menghitung waktu kerja (SLA).
                       * Logic dipertahankan sesuai permintaan.
                       */
                      // $hitungSLA = function($n) {
                      //     // SLA thresholds (konversi jam -> menit)
                      //     $w_full = $n->waktu * 60;
                      //     $w1 = $w_full * 0.5; // 50%
                      //     $w2 = $w_full * 0.3; // 30%
                      //     $w3 = $w_full * 0.2; // 20%

                      //     $start = \Carbon\Carbon::parse($n->start);
                      //     $end   = $n->stat == 1 ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->end);

                      //     if ($end->lt($start)) {
                      //         $end = $start->copy();
                      //     }

                      //     $period = \Carbon\CarbonPeriod::create($start->copy(), '1 day', $end->copy());
                      //     $holiday = new \Grei\TanggalMerah();
                      //     $totalMinutes = 0;

                      //     foreach ($period as $day) {
                      //         if ($day->isWeekend()) continue;
                      //         $holiday->set_date($day->format('Ymd'));
                      //         if ($holiday->is_holiday()) continue;

                      //         $dayStart = $day->copy()->startOfDay();
                      //         $dayEnd   = $day->copy()->endOfDay();

                      //         if ($day->isSameDay($start)) $dayStart = $start->copy();
                      //         if ($day->isSameDay($end))   $dayEnd   = $end->copy();

                      //         if ($dayEnd->greaterThan($dayStart)) {
                      //             $minutes = max(0, $dayStart->diffInMinutes($dayEnd));
                      //             $totalMinutes += $minutes;
                      //         }
                      //     }

                      //     $totalMinutes = max(0, (int) $totalMinutes);
                      //     $days    = intdiv($totalMinutes, 1440);
                      //     $sisa    = $totalMinutes % 1440;
                      //     $hours   = intdiv($sisa, 60);
                      //     $minutes = $sisa % 60;

                      //     if ($days > 0) $durasiText = "{$days} Hari {$hours} Jam {$minutes} Menit";
                      //     elseif ($hours > 0) $durasiText = "{$hours} Jam {$minutes} Menit";
                      //     else $durasiText = "{$minutes} Menit";

                      //     // Logic warna SLA dipertahankan
                      //     if ($totalMinutes > $w_full) $style = "background-color:red;color:white;";
                      //     elseif ($totalMinutes < $w1 && $totalMinutes > $w2 && $totalMinutes > $w3) $style = "background-color:yellow;color:red;";
                      //     elseif ($totalMinutes < $w1 && $totalMinutes < $w2 && $totalMinutes > $w3) $style = "background-color:green;color:white;";
                      //     else $style = "";

                      //     return "<div style='{$style}'>" . $n->waktu . " / " . $durasiText . "</div>";
                      // };

                      /**
                       * Menentukan URL view yang benar.
                       */
                      $getViewUrl = function($n) {
                          $baseURL = 'DataPengajuan';
                          switch ($n->jns_pengujian) {
                              case "Pengujian":
                              case "Sampling dan Pengujian":
                                  return URL("{$baseURL}/view/" . $n->id_pengajuan);
                              case "Kalibrasi":
                                  return URL("{$baseURL}3/view/" . $n->id_pengajuan);
                              case "Sertifikasi":
                                  return URL("{$baseURL}4/view/" . $n->id_pengajuan);
                              case "Pelatihan":
                                  return URL("{$baseURL}5/view/" . $n->id_pengajuan);
                              case "Inspeksi Teknis":
                                  return URL("{$baseURL}6/view/" . $n->id_pengajuan);
                              case "Teknologi Proses dan Mesin":
                                  return URL("{$baseURL}7/view/" . $n->id_pengajuan);
                              case "Konsultasi":
                                  return URL("{$baseURL}8/view/" . $n->id_pengajuan);
                              case "Inkubator Bisnis":
                                  return URL("{$baseURL}9/view/" . $n->id_pengajuan);
                              case "Teknologi Informasi":
                                  return URL("{$baseURL}10/view/" . $n->id_pengajuan);
                              case "Rancang Bangun":
                                  return URL("{$baseURL}11/view/" . $n->id_pengajuan);
                              case "GRK":
                                  return URL('grk/view/' . $n->id_pengajuan);
                              default: // Jasa lainya
                                  return URL("{$baseURL}12/view/" . $n->id_pengajuan);
                          }
                      };

                      // --- 2. Pre-fetching Data (Meningkatkan Efisiensi KRUSIAL) ---

                      // $approval_history = [];
                      // $internal_number_indices = [];

                      // if (!empty($pengajuan)) {
                      //     $pengajuanIds = array_column(json_decode(json_encode($pengajuan)), 'id_pengajuan');

                      //     // 2.1. Optimasi Status Approval History (Menggantikan query DB tbl_inbox)
                      //     // Ambil semua history approval untuk semua pengajuan dalam 1 query.
                      //     $history_data = \DB::table('tbl_inbox')
                      //         ->select('tbl_inbox.id_pengajuan', 'users.name', 'tbl_level.nama_level')
                      //         ->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id') 
                      //         ->leftJoin('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')
                      //         ->whereIn('tbl_inbox.id_pengajuan', $pengajuanIds)
                      //         ->where('tbl_inbox.status', 1) 
                      //         ->get()
                      //         ->groupBy('id_pengajuan');

                      //     // Format data history ke dalam array lookup
                      //     foreach ($history_data as $id => $histories) {
                      //         $info = '';
                      //         foreach ($histories as $h) {
                      //             $info .= ', ' . $h->name . ' (' . $h->nama_level . ')';
                      //         }
                      //         $approval_history[$id] = substr($info, 2);
                      //     }
                          
                      //     // 2.2. Optimasi Perhitungan Indeks Nomor Internal (Menggantikan query DB tbl_uji_kalibrasi)
                      //     $submissions_by_date = [];

                      //     // Kelompokkan data yang sudah ada berdasarkan tanggal
                      //     foreach ($pengajuan as $n) {
                      //         $tgl_order = date("Y-m-d", strtotime($n->created_at_kalibrasi));
                      //         if (!isset($submissions_by_date[$tgl_order])) {
                      //             $submissions_by_date[$tgl_order] = [];
                      //         }
                      //         // Gunakan ID sebagai kunci, ini mempertahankan logic ORDER BY id_pengajuan ASC
                      //         $submissions_by_date[$tgl_order][$n->id_pengajuan] = $n;
                      //     }

                      //     // Hitung indeks urutan (increment)
                      //     foreach ($submissions_by_date as $submissions) {
                      //         ksort($submissions);
                      //         $index = 1;
                      //         foreach (array_keys($submissions) as $id) {
                      //             $kode_ba_parse = $index++;
                      //             $pjg = strlen($kode_ba_parse);
                                  
                      //             $inc = match ($pjg) {
                      //                 1 => "000" . $kode_ba_parse,
                      //                 2 => "00" . $kode_ba_parse,
                      //                 3 => "0" . $kode_ba_parse,
                      //                 default => $kode_ba_parse,
                      //             };
                      //             $internal_number_indices[$id] = $inc;
                      //         }
                      //     }
                      // }

                      // --- Ambil semua tanggal unik dulu ---
                      $tanggalKalibrasi = $pengajuan->pluck('created_at_kalibrasi')->map(fn($t) => date('Y-m-d', strtotime($t)))->unique();

                      // --- Query semua data inc_no_order sekaligus ---
                      $incNoOrders = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                        ->whereIn(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), $tanggalKalibrasi)
                        ->orderBy('id_pengajuan', 'asc')
                        ->get()
                        ->groupBy('created'); // hasil per tanggal

                      // --- 3. Main Table Loop (Dibersihkan) ---

                      $i = 1;
                      if (!empty($pengajuan)) {
                          // Ambil level pengguna saat ini sekali di luar loop untuk efisiensi
                          $currentUserLevel = \Session::get('_LEVEL_NAME');
                          $isAnalis = substr($currentUserLevel, 0, 6) === 'Analis';

                          foreach ($pengajuan as $n) {
                              
                              // --- Redundansi Dihapus: Perhitungan waktu manual, dan query DB::table('tbl_inbox') dihapus. ---

                              // --- Status Akhir (Logic tidak diubah) ---
                              $status = $n->aktivitas;
                              if ($n->status == 4) {
                                  $status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>"; 
                              } else {
                                  if ($isAnalis) {
                                      $info = $approval_history[$n->id_pengajuan] ?? '';
                                      $status = "<b>Menunggu : </b>" . $info;
                                  } else {
                                      $status = $n->aktivitas;
                                  }
                              }

                              // --- View URL ---
                              $view = $getViewUrl($n);
                                  
                              // --- Nomor Internal (Logic tidak diubah, menggunakan data pre-fetched) ---
                              // $nomor_final_internal = '';
                              // $inc = $internal_number_indices[$n->id_pengajuan] ?? '';
                              
                              // if ($n->no_berita_acara && $inc) {
                              //     $bln = date("m", strtotime($n->created_at_kalibrasi));
                              //     $tgl = date("d", strtotime($n->created_at_kalibrasi)); 
                              //     $tanpa_increment_ba = substr($n->no_berita_acara,0,14);
                              //     $tanpa_huruf_depan = substr($tanpa_increment_ba,2);
                              //     $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;
                              // }

                              // --- Nomor Internal ---
                              $tglOrder = \Carbon\Carbon::parse($n->created_at_kalibrasi);
                              $tgl_order_str = $tglOrder->format('Y-m-d');
                              $bln = $tglOrder->format('m');
                              $tgl = $tglOrder->format('d');

                              // Ambil data inc_no_order dari hasil query di atas
                              $incSet = $incNoOrders->get($tgl_order_str, collect());
                              $ids = $incSet->pluck('id_pengajuan')->toArray();
                              $index = array_search($n->id_pengajuan, $ids);

                              $inc = str_pad(($index !== false ? $index + 1 : 0), 4, '0', STR_PAD_LEFT);

                              // Nomor internal final
                              $nomor_final_internal = '';
                              if (!empty($n->no_berita_acara)) {
                                $tanpa_increment_ba = substr($n->no_berita_acara, 0, 14);
                                $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);
                                $nomor_final_internal = "IN{$tanpa_huruf_depan}{$bln}{$tgl}{$inc}";
                              }

                              // --- SLA Status ---
                              // $sla = $hitungSLA($n);
                              
                              // --- Jenis Pengujian Style ---
                              $jenisUji = ($n->jns_pengujian == "Pengujian") 
                                  ? "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>"
                                  : "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";

                              // --- Style Row ---
                              $bg = ($n->approval_by == \Auth::user()->id && $n->role_id == \Session::get('_ROLEID')) 
                                  ? 'style="background-color: #d1e7dd;"' 
                                  : '';

                              // --- Render Row ---
                              ?>
                              <tr <?= $bg ?>>
                                  <td class="td-toggle-details pos-rel">
                                      <div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                                  </td>
                                  <td align="center" style="vertical-align: middle;"><?= $i++ ?>.</td>
                                  <td style="vertical-align: middle;"><?= $n->created_at_kalibrasi ?><br><?= $nomor_final_internal ?></td>
                                  <td style="vertical-align: middle;"><?= $jenisUji ?></td>
                                  <td style="vertical-align: middle;"><?= $n->uraian_pengujian ?></td>
                                  <td style="vertical-align: middle;"><?= $n->start ?></td>
                                  <td style="vertical-align: middle;"><?= $status ?></td>
                                  <!-- <td style="vertical-align: middle;"><?php //$sla ?></td> -->
                                  <td align="center" style="vertical-align: middle;">
                                      <a href="<?= $view ?>" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
                                      <br>
                                      <br>
                                      <button type="button" class="btn btn-xs btn-success" data-id="<?= $n->id_pengajuan ?>" id="btn-show">Show</button>
                                  </td>
                              </tr>
                              <?php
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
