@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
<style type="text/css">
	.row * {
		box-sizing: border-box;
	}
	.kotak_judul {
		 border-bottom: 1px solid #fff;
		 padding-bottom: 2px;
		 margin: 0;
	}
	.box-header {
		color: #444;
		display: block;
		padding: 10px;
		position: relative;
	}
	.breadcrumb{
		float:right;
		background:transparent;
	}
</style>
@section('isi')
<div class="card-body">
	<div class="row">
			<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-blue">
				<div class="inner">
				<h3><label id="totalbox1"></label><sup style="font-size: 20px"></sup></h3>
				<p>TOTAL ORDER</p>
				</div>
				<div class="icon">
				<i class="ion ion-bag ion-2x"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
				<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
			</div>


			<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
				<h3><label id="totalbox2"></label><sup style="font-size: 20px"></sup></h3>
				<!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->

				<p>TOTAL PNBP(JUTA)</p>
				</div>
				<div class="icon">
				<i class="fa fa-dollar"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/dataorder" class="small-box-footer">
				<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
			</div>
			<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
				<h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
				<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>-->

				<p>TOTAL PENDING ORDER</p>
				</div>
				<div class="icon">
				<i class="ion ion-bag ion-2x"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/pending" class="small-box-footer">
				<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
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
				<label for="jenisPengujian" class="mb-0">
				User
				</label>
			</div>
			<div class="col-md-6">
				<select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="listuser" name="listuser">
					<option value="All" <?php echo $listuser=="All"?"selected":""?> >Semua User</option>
					@foreach ($list_orang as $row)
					<option value="{{ base64_encode($row->id) }}" {{ ( base64_encode($row->id) == $listuser ) ? 'selected' : '' }} > {{$row->name}}</option>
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

			<button class="btn btn-outline-secondary" type="button"  id="btnExcelLaporanBilling">
			<i class="fa fa-file-excel mr-1"></i>
			Laporan Billing
			</button>

			<button class="btn btn-outline-secondary" type="button"  id="btnExcelLaporanBendahara">
			<i class="fa fa-file-excel mr-1"></i>
			Laporan Bendahara Rekap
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
          	<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
		<thead><tr>
            <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:5%">Nomor Order</th>
			<th style="text-align:center; width:10%">Pelanggan</th>
			<th style="text-align:center; width:10%">Tanggal Pengajuan</th>
			<th style="text-align:center; width:10%">Jenis Pengujian</th>
			<th style="text-align:center; width:10%">Keterangan Uji</th>
			<th style="text-align:center; width:10%">Tgl Mulai</th>
			<th style="text-align:center; width:10%">Billing</th>
			<th style="text-align:center; width:10%">Nominal</th>
			<th style="text-align:center; width:10%">E-Billing</th>
			<th style="text-align:center; width:10%">Status Terakhir</th>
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
					    if($n->jns_pengujian=="Pengujian"){
						$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}else
						{
						$view = URL('DataPengajuan3/view/'.$n->id_pengajuan);	
						}
						}					  
                        else
                        {
						$status = $n->aktivitas;								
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


                        if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3)
						{
						 $st ="<div style='background-color:red;color:white;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
					   	}
						else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
						{
						$st ="<div style='background-color:yellow;color:red;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
						}

						else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
						{
						$st ="<div style='background-color:green;color:white;'>  ".$n->waktu."/".$lamakerja."-Jam</div>";
						}
                        else
						{
						$st ="<div> ".$n->waktu."/".$lamakerja."-Jam</div>";
						}

						if($n->jns_pengujian=="Pengujian"){
							$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
						 } else { 
							 $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
						 }
                       
                        $download = URL('BA/'.$n->file_billing);				
						$download2 = URL('BA/petunjuk_bayar_2020.pdf');
						$billing = URL('billing/'.$n->id_pengajuan.'/'.$n->no_billing);
					    $link2 = '<a href="'.$billing.'" target="_blank" download><i class="icon-download-alt"> </i> Download Billing Simponi </a>' ;
						$link = '<a href="'.$download.'" target="_blank" download><i class="icon-download-alt"> </i> '.$n->no_billing.' </a>' ;	

						$exp = DB::table('tbl_billing')->select('tgl_jam_expired_billing')->where('kode_billing',$n->no_billing)->orderBy('id','DESC')->first();
						
						if($exp == null && $n->lunas == null){
							$stat = 'Manual';
						}elseif ($exp != null && $n->lunas == null) {
							if(date("Y-m-d",strtotime($exp->tgl_jam_expired_billing)) <= date("Y-m-d")){
								$stat = "<div style='background-color:red;color:white;'> Expired</div>";
							}else{
								$stat = date("d-m-Y",strtotime($exp->tgl_jam_expired_billing));
							}
							
						}elseif($n->lunas != null){
							$stat = 'Lunas';
						}else{
							$stat = 'Lunas';
						}

						if($n->approval_by == AUTH::user()->id && $n->role_id == Session::get('_ROLEID')){
								$bg = 'style="background-color: #d1e7dd;"';
							}else{
								$bg = '';
							}

						echo '<tr '.$bg.'>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_kontak_pengusul.'</td>';
                        //echo '<td style="vertical-align: middle;">'.$n->created_at.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n->created_at_kalibrasi.'</td>';
						echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->start.'</td>';
						if($n->no_billing){ //cara_bayar
							if($n->cara_bayar == 1){
								echo '<td style="vertical-align: middle;">'.$n->no_billing.'<br>'.$link2.' </td>';
							}else
							{
								echo '<td style="vertical-align: middle;">'.$link.' </td>';  
							} 
						}else
						{								
							echo '<td style="vertical-align: middle;">Belum Ada Pembayaran</td>';	
						}
						echo '<td style="vertical-align: middle;">'.'Rp ' . number_format($n->total_bayar, 0, ',', '.').' </td>';
						echo '<td style="vertical-align: middle;">'.$stat.' </td>';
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
</div>
</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{ asset('assets/highcharts.js') }}"></script>
<script src="{{ asset('assets/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/solid-gauge.js') }}"></script>
<script src="{{ asset('assets/drilldown.js') }}"></script>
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

	$('#btnExcelLaporanBilling').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="laporan_billing" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

	$('#btnExcelLaporanBendahara').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="laporan_bendahara_rekap" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	
	$(function() {
		$('#example88').dataTable({responsive:true});
	});

    getJml1();
    getJml2();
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
        data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

          //  var rp = $.number(response,0, ',' );
		//	$("#totalbox2").text(rp);

			var pnbp = parseFloat(response)/1000000;
			var rp = new Intl.NumberFormat('id-ID').format(pnbp);
			//$('#pnbp').val(pnbp);
			$("#totalbox2").text(rp);
			//$("#tahun").text(tahun);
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
