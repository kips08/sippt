@extends('layouts/app')
@section('title','Jenis Bahan Kimia')
@section('judul_utama','Bahan Kimia')
@section('judul_sub','List')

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

    <div class="box box-success">
        <div class="box-header">
            <h4>Ketersediaan PPC</h4>
        </div>
        <div class="card-body">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Awal</label>
                                <input name="tanggal_awal" type="datetime-local" id="input_tanggal_awal" class="form-control event_ubah_tanggal_cek_ppc"/>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Akhir</label>
                                <input name="tanggal_akhir" type="datetime-local" id="input_tanggal_akhir" class="form-control event_ubah_tanggal_cek_ppc"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table" id="table_ketersediaan_ppc">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Nama</td>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script>
    $("#table_ketersediaan_ppc").DataTable({
        "lengthMenu" : [5,10],
        "pageLength" : 5,
    });

    //cari berdasarkan tanggal
    $(".event_ubah_tanggal_cek_ppc").on("change",function(){
        var tanggal = $(this).val();
        var tanggalAwalKegiatan = $("#input_tanggal_awal").val();
        var tanggalAkhirKegiatan = $("#input_tanggal_akhir").val();
        console.log(tanggal);
        if(tanggalAwalKegiatan != "" && tanggalAkhirKegiatan != ""){
            // console.log("tanggal awal");
            // console.log(tanggalAwalKegiatan);
            // console.log("tanggal akhir");
            // console.log(tanggalAkhirKegiatan);
            var url = "{{ url('ketersediaan_ppc/cari') }}";
            var data = {
                tanggal_awal : tanggalAwalKegiatan,
                tanggal_akhir : tanggalAkhirKegiatan,
                _token : "{{ csrf_token() }}"
            };

            $.ajax({
                data : data,
                url : url,
                type : "POST",
                success : function(response){
                    console.log("response : ");
                    console.log(response);

                    $('#table_ketersediaan_ppc').DataTable().clear().draw();
                    console.log("masukan row");
                    var listPpc = response.data;
                    for(var x=0; x<listPpc.length ; x++){
                        var nomer = x+1;
                        $('#table_ketersediaan_ppc').dataTable().fnAddData([
                            nomer,
                            listPpc[x].name
                        ]);
                        nomer++;
                    }
                }
            });

        }
    });
</script>

@endsection
