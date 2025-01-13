<table id="example89" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
    <thead>
        <th style="text-align:left; width:10%">Kode Sample</th>
		<th style="text-align:left; width:20%">Parameter Uji</th>
		<th style="text-align:left; min-width:130px">Keterangan</th>
		<th style="text-align:left; min-width:130px">Hasil Uji</th>
		<th style="text-align:left; width:10%">Persyaratan/Baku Mutu</th>
		<th style="text-align:left; width:10%">Satuan</th>
		<th style="text-align:left; width:10%">Analis</th>

    </thead>
    <tbody>      
		@foreach($selected_param as $s)
										<?php
										if($s->tipe == 1){
											$st = "Insitu";
										}else{
											$st = "Laboratorium";
										}
                                        $idsampee = $s->id_sample;
										$idparam = $s->id_parameter_uji;
										$stu = DB::table('tbl_uji_sample')
										->where('id_sample',$idsampee)->first();
										 $pra = DB::table('tbl_uji_parameter')
										->where('id',$idparam)->first();
										$kodesamp =  !empty($stu->kode_sample) ? $stu->kode_sample : 0;
										$catatan_analis =  !empty($s->catatan_analis) ? $s->catatan_analis : 0;
										$baku_mutu =  !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;

										if($s->st == 2)
										{
										$status = "Approve";
										}
										else if($s->st == 3)
										{
										$status = "Reject";
										}
										else
                                        {
										$status = "Update Analis";
										}


										?>

										<tr>

										<?php

										$info = $s->id_tr.'Þ'.$s->hasil_analisa.'Þ'.$s->standart.'Þ'.$s->bakumutu.'Þ'. $s->satuan.'Þ'.$s->metode_uji;
										//echo $info; $catatan_analis
										//$param = explode('->', $s->kriteria_uji);
										// $param2 = explode('->', $s->kriteria_uji);
										if($pengajuan->tarif_baru == 'tidak'){
											$param2 = explode('->', $s->kriteria_uji);
										}else{
		
											$param2 = explode('|', $s->kriteria_uji);
										}
											if($param2[3] == ''){
												$param = $param2[2];
											}else{
												$param = $param2[3];
											}

										?>										
										<td width="10%" class="form-control-label"><div style="word-wrap: break-word; width: 90px;"><b>{{$kodesamp}} </b></div></td>
										<td width="10%" class="form-control-label"><label>{{$param}} </label></td>
										<td width="10%" class="form-control-label"><label>{{$catatan_analis}} </label></td>
										<td width="15%" class="form-control-label">
										<label>{{$s->hasil_analisa}} </label>					
										</td>										
										<td width="20%" class="form-control-label"><label>{{$s->standart}} </label></td>
										<td width="20%" class="form-control-label"><label>{{$s->satuan}} </label></td>
										<td width="20%" class="form-control-label"><label>{{$s->name}}</label>										
										 </td>
        @endforeach
    </tbody>
</table>
<script>
    var dataTable;
    $(document).ready(function() {

        dataTable = $("#example89").dataTable({
            Response: true,
            'columnDefs': [{
			 'targets': 0,
			 'searchable':false,
			 'orderable':false,
			 'width':'1%',
             'pagingType': "full_numbers"

		    }]
        });

    });
</script>