@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="card-body">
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
   <br>
  <br>

		<div class="col-md-12">
          <!-- small box -->
          	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:5%">Nomor Order</th>
			<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
			<th style="text-align:center; width:20%">Status Terakhir</th>
			<th style="text-align:center; width:7%">Detail</th>
		</tr>
		</thead>
		<tbody>
			<?php
						$i =1;
				if(!empty($draf)){
					foreach($draf as $n1){
						$info = '';
						$view = '';

						if ($n1->status == 4)
						{
						$status1 ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";
					    $view = URL('DataPengajuan/view/'.$n1->id_pengajuan);
						}
					    else if ($n1->status == 0)
						{
						$status1 = "<div style='background-color:red;color:white;'>Draft</div>";
						$view = URL('sample/'.$n1->id_pengajuan);
						}
                        else
                        {
						$status1 = $n1->output;
						$view = URL('DataPengajuan/view/'.$n1->id_pengajuan);
						}

						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n1->no_berita_acara.'</td>';
                        //echo '<td style="vertical-align: middle;">'.$n1->created_at.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n1->created_at_kalibrasi.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$status1.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
						<a href="'.$view.'" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
			</td>';
						echo '</tr>';
					}
				}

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
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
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
						$st ="<div style='background-color:green;color:white;'> ".$n->waktu."/".$lamakerja." -Jam</div>";
						}
                        else
						{
						$st ="<div> ".$n->waktu."/".$lamakerja." -Jam</div>";
						}

						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
                        //echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n->created_at_kalibrasi.'</td>';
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
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{ asset('assets/highcharts.js') }}"></script>
<script src="{{ asset('assets/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/solid-gauge.js') }}"></script>
<script src="{{ asset('assets/drilldown.js') }}"></script>
<link href="{{ asset('assets/1.12.1-jquery-ui.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/3.2.1-font-awesome.css') }}" rel="stylesheet" type="text/css" />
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
	$(function() {
		$('#example88').dataTable({});
	});

    getJml1();
    getJml2();
    getJml3();
    getJml4();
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
</script>

 
@endsection
