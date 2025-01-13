@extends('layouts/app')
@section('title','Order Detail')
@section('judul_utama','Order')
@section('judul_sub','Detail')
@section('isi')
<style>
    tr.group,
    tr.group:hover {
        background-color: #ddd !important;
    }
</style>

<div class="card">
    <div class="card-body" id="showtable">
        <div class="table-responsive">
            <table id="tblview" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" style="width:100%">
                <thead>
                    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                    <th style="text-align:center; width:4%">No.</th>
                    <th style="text-align:center; width:5%">Nomor Order</th>
                    <th style="text-align:center; width:5%">Nama Pelanggan</th>
                    <th style="text-align:center; width:17%">Tanggal Order</th>
                    <!-- <th style="text-align:center; width:17%">Tanggal Selesai</th> -->
                    <th style="text-align:center; width:17%">Satker</th>
                    <th style="text-align:center; width:17%">Keterangan Pengujian</th>
                    <th style="text-align:center; width:17%">Uraian</th>                    
                    <th style="text-align:center; width:17%">Nilai</th>
                </thead>
                <tbody>
                    @foreach($dataReq as $item)                    
                        <tr>  
                            <td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>                         
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td>{{$item->no_berita_acara}}</td>
                            <td>{{$item->nama_pelanggan}}</td>
                            <td style="text-align:center">{{$item->tanggal}}</td>
                            <!-- <td>{{$item->tanggal_selesai}}</td> -->
                            <td>{{$item->nama_satker}}</td>                            
                            <td>{{$item->ket_pengujian}}</td>
                            <td>{{$item->uraian_pengujian}}</td>
                            <td style="text-align: right;">{{ number_format($item->total_bayar, 2,",",".") }}</td>                      
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){

        // $('#tblview').dataTable({
		// 	responsive: true
		// });

        //new
        var groupColumn = 5;
        $('#tblview').dataTable({
			responsive: true,
            "columnDefs": [
                { "visible": false, "targets": groupColumn }
            ],
            "order": [[ groupColumn, 'asc' ]],
            "displayLength": 25,
            "drawCallback": function ( settings ) {
                var api = this.api();
                var rows = api.rows( {page:'current'} ).nodes();
                var last=null;
    
                api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                    if ( last !== group ) {
                        $(rows).eq( i ).before(
                            '<tr class="group"><td colspan="9">'+group+'</td></tr>'
                        );
    
                        last = group;
                    }
                } );
            }
		});

    })
</script>

@endsection