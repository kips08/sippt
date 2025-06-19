@extends('layouts.app')
@section('title','Pelanggan')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')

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

<div class="card-body">
<div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-blue">
            <div class="inner">
             <h3><label id="totalbox1"></label></h3>
              <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

              <p>Total Request</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
			<div class="small-box-footer"><br></div>
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><a href="{{ route('DataPengajuan') }}/selesai" id="totalbox2"></a></h3>

              <p>Request Disetujui </p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
			<div class="small-box-footer"><br></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <!-- <h3><label id="totalbox4"></label><sup style="font-size: 20px"></sup></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}/pending" id="totalbox4"></a></h3>

              <p>Request Menunggu Approval</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/pending" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
			<div class="small-box-footer"><br></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <!-- <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}/tolak" id="totalbox3"></a></h3>

              <p>Request Ditolak</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <!-- <a href="{{ route('DataPengajuan') }}/tolak" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a> -->
			<div class="small-box-footer"><br></div>
          </div>
        </div>
</div>
 <div class="box box-success">
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
<div id="id_text"><b>Welcome</b></div>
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
                <label for="tgl1" class="mb-0">
                  Tanggal Pengajuan
                </label>
            </div>
            <div class="col-md-4">
              <div class="input-group">
                <input class="form-control tgl datepicker" name="tgl1" id="tgl1" placeholder="Tgl Mulai"  type="text" value="{{$tgl1}}" > 
                <span class="input-group-text">s/d</span>
                <input class="form-control tgl datepicker" name="tgl2" id="tgl2" placeholder="Tgl Selesai"  type="text"  value="{{$tgl2}}" > 
              </div>
            </div>
			<div class="col-md-3">
				<button class="btn btn-outline-primary" type="button" id="btnFilter">
				<i class="fa fa-search mr-1"></i>
				Filter
				</button>
				<button class="btn btn-outline-secondary" type="button"  id="btnExcel">
					<i class="fa fa-file-excel mr-1"></i> Excel
				</button>
				<button class="btn btn-outline-secondary" type="button"  id="btnPdf">
					<i class="fa fa-file-pdf mr-1"></i> PDF
				</button>
			</div>
          </div>
          
          </form>
		</div>
	</div>
  <div class="table-responsive">
  <table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
		<thead><tr>
    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>   
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:20%">Nomor Order</th>
			<th style="text-align:center; width:20%">Tgl Pengajuan</th>
          <th style="text-align:center; width:17%">Jenis Pengujian</th>
			<th style="text-align:center; width:17%">Keterangan Uji</th>
         <th style="text-align:center; width:17%">Jenis Tarif</th>
	         <th style="text-align:center; width:10%">Billing</th>
			<th style="text-align:center; width:10%">E-Billing</th>
			<th style="text-align:center; width:20%">Status Pengajuan</th>
			<th style="text-align:center; width:7%">Detail</th>
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;
				if(!empty($draft)){
					foreach($draft as $n1){
						$info = '';
						$view = '';
			
						      $status = "<div style='background-color:red;color:white; padding: 2px;'>Draft</div>";
                              $status2 = "<span class='btn btn-xs btn-danger mb-1' style='border-radius: 0px !important; cursor: none !important;'>Draft</span>";						

								if($n1->jns_pengujian=="Pengujian"){						   
								$view = URL('sample/'.$n1->id_pengajuan);		
								} 
								elseif($n1->jns_pengujian=="Sampling dan Pengujian")
								{
								$view = URL('sample2/'.$n1->id_pengajuan);;
								}
								elseif($n1->jns_pengujian=="Kalibrasi")
								{
								$view = URL('kalibrasi/'.$n1->id_pengajuan);	
								}
								elseif($n1->jns_pengujian=="Sertifikasi")
								{
								$view = URL('Sertifikasi/'.$n1->id_pengajuan);	
								}
								elseif($n1->jns_pengujian=="Pelatihan")
								{
								$view = URL('sample5/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Inspeksi Teknis")
								{
								$view = URL('sample6/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Teknologi Proses dan Mesin")
								{
								$view = URL('sample7/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Konsultasi")
								{
								$view = URL('sample8/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Inkubator Bisnis")
								{
								$view = URL('sample9/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Teknologi Informasi")
								{
								$view = URL('sample11/'.$n1->id_pengajuan);
								}
								elseif($n1->jns_pengujian=="Rancang Bangun")
								{
								$view = URL('sample13/'.$n1->id_pengajuan);
								}
                                elseif($n1->jns_pengujian=="Produk Teknologi Proses")
								{
								$view = URL('sample13/'.$n1->id_pengajuan);
								}								
								else { ///Jasa lainya  Produk Teknologi Proses
								$view = URL('sample12/'.$n1->id_pengajuan);			
								}						

                        if($n1->jns_pengujian=="Pengujian"){
							$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n1->jns_pengujian . "</div>";
						 } else { 
							 $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n1->jns_pengujian . "</div>";
						 }	 
						 

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
								<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n1->no_berita_acara.'</td>';
						echo '<td style="vertical-align: middle;">'.$n1->created_at.'</td>';
						echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
						echo '<td style="vertical-align: middle;">'.$n1->uraian_pengujian.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n1->jns_tarif.'</td>';
						echo '<td style="vertical-align: middle;">'.$link.' </td>';
						echo '<td style="vertical-align: middle;">'.$status.' </td>';

						echo '<td style="vertical-align: middle;"> '.$status2.'<a href="#" title="Delete" id="'.$n1->id_pengajuan.'" class="del_user"><button class="btn btn-xs btn-warning"><i class="fa fa-trash-o"></i> Delete</button> 
						
						</td>';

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

						if ($n->state == 4)
						{
						$status ="<div style='background-color:green;color:white; padding: 2px;'>Sudah Selesai</div>";
					    $view = URL('DataPengajuan/view/'.$n->id_pengajuan);
						}
                        else
                        {
						$status = $n->output;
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
                                elseif($n1->jns_pengujian=="Produk Teknologi Proses")
								{
								$view = URL('sample13/'.$n1->id_pengajuan);
								}									
                                elseif($n->jns_pengujian=="GRK")
								{
								$view = URL('grk/view/'.$n->id_pengajuan);
								}									
								else { ///Jasa lainya
								$view = URL('DataPengajuan12/view/'.$n->id_pengajuan);			
								}

							if($n->jns_pengujian=="Pengujian"){						   
						   $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
							} else { 
							$jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
							}
							$billing = URL('billing/'.$n->id_pengajuan.'/'.$n->no_billing);
							
							$download = URL('BA/'.$n->file_billing);		
                            $download2 = URL('BA/petunjuk_bayar_2020.pdf');
					    	$link2 = '<a href="'.$billing.'" target="_blank" download><i class="icon-download-alt"> </i> Download Billing Simponi </a>' ;
							$link = '<a href="'.$download.'" target="_blank" download><i class="icon-download-alt"> </i> '.$n->no_billing.' </a>' ;							
							$petunjuk = '<a href="'.$download2.'" target="_blank" ><i class="icon-download-alt"> </i> Petunjuk Bayar </a>' ;	
							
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
							
									echo '<tr>';
									echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->created.'</td>';
									echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
									echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';
									
									echo '<td style="vertical-align: middle;">'.$n->jns_tarif.'</td>';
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
								
									echo '<td style="vertical-align: middle;">'.$stat.' </td>';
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
        data: {dataRequest:'appr', _token: "{{ csrf_token() }}",},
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
        data: {dataRequest:'wait', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

            $("#totalbox4").text(response);
        }
    });
}

function getJml4(){
    var url = "{{ route('data_request') }}";

    $.ajax({
        data: {dataRequest:'rjct', _token: "{{ csrf_token() }}",},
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

$('.del_user').click(function(){
	var id = $(this).get(0).id;
	var url = "{{ URL('pengajuan/del') }}";	
	$.ajax({
		data : {id_pengajuan: id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){						
			location.reload();
		
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});
</script>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");
$(function() {
    $('#example88').dataTable({responsive:true});
});
</script>

@endsection
