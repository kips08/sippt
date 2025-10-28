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
				<thead>
					<tr>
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
					@foreach ($pengajuan as $i => $n)
						<tr style="{{ $n->row_style }}">
							<td class="td-toggle-details pos-rel">
								<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
							</td>
							<td align="center">{{ $i + 1 }}.</td>
							<td>{{ $n->no_berita_acara }}</td>
							<td>{{ $n->nama_kontak_pengusul }}</td>
							<td>{{ $n->created_at_kalibrasi }}</td>
							<td>{!! $n->jenis_html !!}</td>
							<td>{{ $n->uraian_pengujian }}</td>
							<td>{{ $n->start }}</td>
							<td>
								@if($n->no_billing)
									{!! $n->cara_bayar == 1 
										? $n->no_billing . '<br><a href="'.url('billing/'.$n->id_pengajuan.'/'.$n->no_billing).'" target="_blank"><i class="icon-download-alt"></i> Download Billing</a>'
										: '<a href="'.url('BA/'.$n->file_billing).'" target="_blank"><i class="icon-download-alt"></i> '.$n->no_billing.'</a>' !!}
								@else
									Belum Ada Pembayaran
								@endif
							</td>
							<td>Rp {{ number_format($n->total_bayar, 0, ',', '.') }}</td>
							<td>{!! $n->billing_status !!}</td>
							<td>{!! $n->status_html !!}</td>
							<td><div style="{{ $n->sla_style }}">{{ $n->waktu }} / {{ $n->sla_text }}</div></td>
							<td align="center">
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
