<?php $i =1 ; ?>
@foreach($file_hasil as $p)
    <?php
        if($pengajuan->tarif_baru == 'tidak'){
            $param2 = explode('->', $p->kriteria_uji);
        }else{

            $param2 = explode('|', $p->kriteria_uji);
        }
        $jml = count($param2);

        if($jml == 4){
            $param = $param2[2].'->'.$param2[3];
        }elseif($jml == 3){
            $param = $param2[1].'->'.$param2[2];
        }elseif($jml == 2)
        {
            $param = $param2[0].'->'.$param2[1];	
        }else{
            $param = $param2[3].'->'.$param2[4];
        }		
                
        $info1 = $p->id; 					
        $download = '';
        $file = URL('UJI/'.$p->file_name.'');	
    ?>
    <tr>
        <td>{{ $i++ }}</td>
        <td>{{ $param }}</td>
        <td>{{ $p->file_name }}</td>
        <td>
            <a href="{{ $file }}" target="_blank" >									
                <button type="button" class="btn btn-danger pull-left"><i class="fa fa-download fa-md-3" aria-hidden="true"></i></i></button>
            </a>
            @if($role != 'cs')
                <button type="button" id="{{ $info1 }}" class="btn btn-danger pull-left btn_delete_attach"><i class="fa fa-trash fa-md-3" aria-hidden="true"></i></i></button>
            @endif
        </td>
    </tr>
@endforeach

<script>
    $(".btn_delete_attach").click(function(){
        var id = $(this).attr('id');
        if(confirm('Apakah anda yakin akan menghapus data ini?')){
            //alert(id);
            
            var url = "{{ url('analis/deleteattach') }}";
            $.ajax({
                data : {id : id, _token : "{{ csrf_token() }}"},
                url : url,
                type : "POST",
                success : function(response){
                    if(response.status == 200){
                        window.location.reload();
                    
                    }else{                
                        window.location.reload();
                        
                    }
                }
            });
        }
    });
        //alert(id);
</script>