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
                    <th style="text-align:center; width:20%">No. Berita Acara</th>
                    <th style="text-align:center; width:20%">Total Bayar</th>	                    		    
                    <th style="text-align:center; width:20%">Sat. Kerja</th>                                      
                </thead>
                <tbody>
                    @foreach($kalibrasi as $item)                    
                        <tr>                            
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td>{{$item->no_berita_acara}}</td>
                            <td style="text-align: right;">{{ number_format($item->total_bayar, 2,",",".") }}</td>                            
                            <td>{{$item->nama_satker}}</td>                                                 
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        var groupColumn = 3;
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
                        '<tr class="group"><td colspan="3">'+group+'</td></tr>'
                    );
 
                    last = group;
                }
            } );
            }

        //     "columnDefs": [
        //     { "visible": false, "targets": 3 }
        // ],
        // "order": [[ 3, 'asc' ]],
        // "displayLength": 25,
        // "drawCallback": function ( settings ) {
        //     var api = this.api();
        //     var rows = api.rows( {page:'current'} ).nodes();
        //     var last=null;
        //     var subTotal = new Array();
        //     var groupID = -1;
        //     var aData = new Array();
        //     var index = 0;
            
        //     api.column(3, {page:'current'} ).data().each( function ( group, i ) {
            	
        //       // console.log(group+">>>"+i);
            
        //       var vals = api.row(api.row($(rows).eq(i)).index()).data();
        //       console.log(vals);
        //       var price = vals[2] ? parseFloat(parseNumberCustom(vals[2])) : 0;              
        //       console.log(price);
               
        //       if (typeof aData[group] == 'undefined') {
        //          aData[group] = new Array();
        //          aData[group].rows = [];
        //          aData[group].price = [];
        //       }
          
        //    		aData[group].rows.push(i); 
        // 			aData[group].price.push(price); 
                
        //     } );
    

        //     var idx= 0;

      
        //   	for(var satker in aData){
       
		// 			idx =  Math.max.apply(Math,aData[satker].rows);
      
        //            var sum = 0; 
        //            $.each(aData[satker].price,function(k,v){
        //                 sum = sum + v;
        //            });
  		// 		   console.log(aData[satker].price);

        //            $(rows).eq( idx ).before(
        //                 '<tr class="group"><td colspan="2">'+satker+'</td>'+
        //                 '<td style="text-align: right;">'+numberWithCommas(sum)+'</td></tr>'
        //             );
                    
        //     };

        // }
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