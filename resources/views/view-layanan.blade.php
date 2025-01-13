<table id="example89" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
    <thead>
        <th style="text-align:center; width:1%">No.</th>
        <th style="text-align:center; width:1%">Pilih</th>
        <th style="text-align:center; width:50%">Parameter</th>
        <th style="text-align:center; width:15%">Satuan </th>		
		<th style="text-align:center; width:10%">Simponi</th>
		<th style="text-align:center; width:10%">Jenis</th>
        <th style="text-align:center; width:20%">Tarif SIPPT</th>

    </thead>
    <tbody>      
        @foreach($layanan as $item)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td style="vertical-align: middle;"><input type="checkbox" class="indi_chk" id="parameter" name="parameter[]" value="{{$item->id}}Þ{{$item->uraian}}Þ{{$item->harga_tarif}}Þ{{$item->TRF}}"></td>
            <td style="vertical-align: middle;">{{$item->uraian}}</td>
            <td style="vertical-align: middle;">{{$item->satuan}}<br>SIPPT :{{$item->TRF2}}</td>
			<td style="vertical-align: middle;">Kode:{{$item->TRF}}<br>Parameter :{{$item->TURAIAN}}<br>Harga : Rp. {{ number_format($item->JMLTARIF, 0,",",".") }} </td>
			<td style="vertical-align: middle;">{{$item->jns_tarif}}</td>
            <td style="text-align: right;">Rp. {{ number_format($item->harga_tarif, 0,",",".") }}</td>
        </tr>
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