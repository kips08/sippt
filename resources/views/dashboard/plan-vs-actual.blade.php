@extends('layouts/app')
@section('title','PNPB')
@section('judul_utama','Nilai')
@section('judul_sub','PNPB')
@section('isi')
<div class="card">    
    <div class="card-body" id="showtable">
        <div class="table-responsive">
            <table id="tblview" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" style="width:100%">
                <thead>             
                    <th style="text-align:center; width:4%">No.</th>
                    <th style="text-align:left; width:10%">Tahun</th>
                    <th style="text-align:left; width:40%">Satuan Kerja</th>
                    <th style="text-align:center; width:15%">Plan</th>	
                    <th style="text-align:center; width:15%">Actual</th>	                    		                        
                </thead>
                <tbody>
                    @foreach($DataUji as $item)                    
                        <tr>                            
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td style="text-align: left;">{{$item->tahun}}</td>
                            <td style="text-align: left;">{{$item->nama_satker}}</td>                            
                            <td style="text-align: right;">{{ number_format($item->plan, 2,",",".") }}</td>
                            <td style="text-align: right;">{{ number_format($item->actual, 2,",",".") }}</td>                                                                                                                               
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $("#tblview").dataTable({Response:true});
    })
</script>

@endsection