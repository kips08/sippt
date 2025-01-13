@extends('layouts/app')
@section('title','PNPB')
@section('judul_utama','Nilai')
@section('judul_sub','PNPB')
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
                    <th style="text-align:center; width:4%">No.</th>
                    <th style="text-align:center; width:20%">Satuan Kerja</th>				
                    <th style="text-align:center; width:20%">Total Bayar</th>	                    		    
                                                          
                </thead>
                <tbody>
                    @foreach($kalibrasi as $item)
                    @php	
                 
                    @endphp					
                        <tr>                            
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td>{{$item->nama_satker}}</td>							
                            <td style="text-align: right;">
							@foreach($item->total as $ttl)
							{{number_format($ttl->total_bayar, 2,",",".")}}
							@endforeach
							</td>                            
                                                                             
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){        
        $("#tblview").dataTable({            
             responsive : true   
        });
    })


    ///money format
    function numberWithCommas(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function parseNumberCustom(number_string) {       
        var newnumber = number_string.split(',');
        var rs = newnumber[0].replace(/\./g,'');
        // debugger;        
        console.log('Before==>' + number_string + ', After==>' + rs);
        return rs;
        
    }

</script>

@endsection