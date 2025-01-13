@extends('layouts/app')
@section('title','Sample Uji')
@section('judul_utama','Sample')
@section('judul_sub','list')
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
                    <!-- <th style="text-align:center; width:4%">No.</th> -->
                    <th style="text-align:center; width:20%">Kode Sample</th>
                    <th style="text-align:center; width:20%">Jenis Sample</th>	
                    <th style="text-align:center; width:20%">Keterangan Sample</th>			
                    <th style="text-align:center; width:17%">Satuan</th>		    
                    <th style="text-align:center; width:20%">Sat. Kerja</th>
                    <th style="text-align:center; width:7%">Action</th>                           
                </thead>
                <tbody>
                    @foreach($sampleList as $item)                    
                        <tr>                            
                            <!-- <td style="text-align: center;">{{ $loop->iteration }}</td> -->
                            <td>{{$item->kode_sample}}</td>
                            <td>{{$item->nama_bahan}}</td>
                            <td>{{$item->ket_sample}}</td>
                            <td>{{$item->satuan}}</td>
                            <td>{{$item->nama_satker}}</td>
                            <td style="text-align: center;">
                                <a href="{{url('DataPengajuan/view',$item->id_pengajuan)}}" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i></a>
                            </td>                        
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        var groupColumn = 4;
        var no=0;
        $("#tblview").dataTable({
            "columnDefs": [
                { "visible": false, "targets": groupColumn }
            ],
            "order": [[ groupColumn, 'asc' ]],
            "displayLength": 10,
            "drawCallback": function ( settings ) {
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;
 
            api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                if ( last !== group ) {
                    $(rows).eq( i ).before(
                        '<tr class="group"><td colspan="6">'+group+'</td></tr>'
                    );
 
                    last = group;
                }
            } );
        }
        });

    });
</script>

@endsection