@extends('layouts/app')
@section('title','Kontrak')
@section('judul_utama','Kontrak')
@section('judul_sub','Kontrak')

@section('isi')
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
<!-- Tempusdominus Bbootstrap 4 -->
<style>
    .select2-selection__rendered {
    line-height: 31px !important;
    }
    .select2-container .select2-selection--single {
        height: 35px !important;
    }
    .select2-selection__arrow {
        height: 34px !important;
    }   
</style>

    <div class="box box-success">
        <div class="box-header">
            <!-- <h4>Kontrak</h4> -->

            @if(substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan')
                <button class="btn btn-success form_kontrak" style="margin-top: 10px;">
                    <i class="fa fa-plus"></i> Tambah Kontrak
                </button>
            @endif

        </div>
        <div class="card-body">

            <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>

            <div class='alert alert-danger alert-dismissable' id="error-alert" style="display: none;">

                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text_error"><b>Welcome</b></div>
            </div>
            <div class="table-responsive">
            <table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" id="tbl_kontrak">
                <thead>
                    <tr>
                    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
                        <th>No.</th>
                        <th>Nomor Kontrak</th>
                        <th>Satuan Kerja</th>
                        <th>Pelanggan</th>
                        <th>Keterangan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Berakhir</th>
                        <th>Nilai</th>
                        <th>File</th>

                        @if(substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan')
                            <th>Status</th>
                            <th>Persetujuan Kepala Instansi</th>
                            <th>Action</th>
                        @endif

                        @if(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                            <th>Action</th>
                        @endif

                    </tr>
                </thead>
                <tbody>
                    <?php $x=1; ?>
                    @foreach ($ls_kontrak as $item)
                        <tr>
                            <td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>
                            <td>{{$x}}
                                {{-- {{$item->id_kontrak}} --}}
                            </td>
                            <td>{{$item->nomor_kontrak}}</td>
                            <td>{{$item->nama_satker}}</td>
                            <td>{{$item->nama_pelanggan}}</td>
                            <td>{{$item->Keterangan_kontrak}}</td>
                            <td>{{$item->tgl_mulai}}</td>
                            <td>{{$item->tgl_berakhir}}</td>
                            <td>{{ number_format((float) ($item->nilai ?? 0), 0, ",", ".") }}</td>
                            <td>{{$item->file}}</td>

                            @if(substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan')

                                {{-- <td>
                                    {{$item->status}}
                                </td> --}}

                                <td>
                                    @if($item->approve_kep_balai == 0)
                                        <span>
                                            Ditolak Kepala Balai
                                        </span>
                                    @endif

                                    @if($item->approve_kep_balai == 1)
                                        <span>
                                            Menunggu Persetujuan Kepala Instansi
                                        </span>
                                    @endif

                                    @if($item->approve_kep_balai == 2 && $daftar_total_bayar[$x-1]["total_kontrak_terbayar"] > 0)

                                        @if($daftar_total_bayar[$x-1]["total_bayar"] == $daftar_total_bayar[$x-1]["total_kontrak_terbayar"])
                                            Pembayaran Lunas
                                        @else
                                            Pembayaran {{$daftar_total_bayar[$x-1]["persentase_pembayaran"]}} %
                                        @endif

                                    @elseif($item->approve_kep_balai == 2)
                                        <span>
                                            Tersetujui Kepala Instansi
                                        </span>
                                    @endif

                                    {{-- {{$daftar_total_bayar[$x-1]["total_bayar"]}} vs {{$daftar_total_bayar[$x-1]["total_kontrak_terbayar"]}} --}}
                                    {{-- <br/> --}}
                                    {{-- {{$daftar_total_bayar[$x-1]["persentase_pembayaran"]}} --}}

                                </td>

                                <td>
                                    @if($item->approve_kep_balai == 2)
                                        <span class="bg-success" style="margin: 3x;">Diterima</span>
                                    @elseif($item->approve_kep_balai == 1)
                                        <span class="bg-warning" style="margin: 3x;">Menunggu Persetujuan</span>
                                    @elseif($item->approve_kep_balai == 0)
                                        <span class="bg-danger" style="margin: 3x;">Ditolak</span>
                                        <span>{{$item->ket_penolakan}}</span>
                                    @else

                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-warning show_form_edit" id='<?php echo json_encode((array)$item); ?>'>
                                        <i class="fa fa-edit"></i> Edit
                                    </button>

                                    <button class="btn btn-xs btn-danger show_kfm_delete" id="{{$item->id_kontrak}}">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>

                                    <button class="btn btn-xs btn-primary detail_monitoring" id="{{$item->id_kontrak}}">
                                        <i class="fa fa-info"></i> View
                                    </button>

                                    @if($item->approve_kep_balai == 0)
                                        <button class="btn btn-xs btn-success ajukan_kontrak" id="{{$item->id_kontrak}}">
                                            <i class="fa fa-arrow-right"></i> Ajukan
                                        </button>
                                    @endif

                                </td>
                            @endif

                            @if(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                                <td>
                                    <button class="btn btn-info btn-xs detail_order" id="{{$item->id_kontrak}}">
                                        <i class="fa fa-list"></i> Detail Order
                                    </button>
                                </td>
                            @endif

                        </tr>
                        <?php $x++; ?>
                    @endforeach
                </tbody>
            </table>
            </div>
            
        </div>
    </div>

    {{-- modal tambah kontrak --}}
    <div class="modal fade" id="modal_form_kontrak" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><p id="title_modal"></p></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_kontrak" autocomplete="off">
                    {{ csrf_field() }}

                    <input type="hidden" name="id_kontrak" id="id_kontrak" />

                    <div class="form-group">
                        <label for="nomor_kontrak">Nomor Kontrak</label>
                        <input name="nomor_kontrak" type="text" class="form-control" id="nomor_kontrak">
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>
	
                    <div class="form-group">
                        <label for="jenis_kemasan">Pelanggan</label>
                        <select name="kd_lg" id="kd_lg" class="form-control select2" style="width: 100%;">
                            <option value="0">Pilih Pelanggan</option>
                            @foreach ($ls_pelanggan as $item)
                                <option value="{{$item->id}}">{{$item->nama_pelanggan}}</option>
                            @endforeach
                        </select>
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

                    <div class="form-group">
                      <label for="jenis_kemasan">Keterangan Kontrak</label>
                      <input name="Keterangan_kontrak" type="text" class="form-control" id="Keterangan_kontrak">
                      <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kemasan">Tanggal Mulai</label>
                        <div class="input-group date" id="dt_tgl_mulai" data-target-input="nearest">
                            <input name="tgl_mulai" type="date" id="tgl_mulai" class="form-control datetimepicker-input" data-target="#dt_tgl_mulai" value="{{ date('Y-m-d') }}"/>
                            <div class="input-group-append" data-target="#dt_tgl_mulai" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kemasan">Tanggal Berakhir</label>
                        <div class="input-group date" id="dt_tgl_berakhir" data-target-input="nearest">
                            <input name="tgl_berakhir" type="date" id="tgl_berakhir" class="form-control datetimepicker-input" data-target="#dt_tgl_berakhir"/>
                            <div class="input-group-append" data-target="#dt_tgl_berakhir" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>


                    <div class="form-group">
                        <label for="jenis_kemasan">Nilai</label>
                        <input name="nilai" type="text" class="form-control" id="nilai">
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

                    <div class="form-group" style="display: none;" id="group_value_file">
                        <label for="jenis_kemasan">File</label>
                        <a id="value_file" href="#" style="color: blue;" class="unduh_file"></a>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kemasan"><p id="lb_file">File</p></label>
                        <input name="file" type="file" class="form-control" id="file" accept=".jpeg, .png, .jpg, .pdf">
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

                    <div class="form-group" style="display: none;">
                        <label for="jenis_kemasan">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="1">1</option>
                            <option value="0">0</option>
                        </select>
                        <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Keterangan Kontrak tidak boleh kosong</b></span>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary simpan">Save</button></a>
                </form>

                <form action="{{ url('kontrakv2/downloadFile') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input name="uri_file" id="uri_file" />
                    <button class="btn btn-xs btn-primary" id="download_file">
                        submit
                    </button>
                </form>

            </div>
        </div>
        </div>
    </div>

    <!-- modal confir delete -->
    <div class="modal fade" tabindex="-1" id="knfm_delete">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Konfirmasi Hapus</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Yakin Akan dihapus?</p>
              <input type="hidden" id="id_kontrak_delete">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_kontrak">Ya</button>
            </div>
          </div>
        </div>
    </div>

<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>

<script type="text/javascript">
    

</script>
<script>

    $(document).ready(function(){
        $("#kd_lg").select2({
    dropdownParent: $("#modal_form_kontrak")
  });
        $("#tbl_kontrak").dataTable({
            //"scrollX" : true
            responsive:true
        });
    })

    
    $('.select2').select2();
    //Date range picker
    // $('#dt_tgl_mulai').datetimepicker({
    //     format: 'YYYY-MM-DD'
    // });

    // $('#dt_tgl_berakhir').datetimepicker({
    //     format: 'YYYY-MM-DD'
    // });

    $(".form_kontrak").click(function(){

        $("#id_kontrak").val("");
        $("#kd_lg").val("0");
        $("#kd_lg").select2({
    dropdownParent: $("#modal_form_kontrak")
  }).trigger('change');
        $("#Keterangan_kontrak").val("");
        $("#tgl_mulai").val("")
        $("#tgl_berakhir").val("");
        $("#nilai").val("");
        $("#status").val("1");
        $("#nomor_kontrak").val("");
        $("#nomor_kontrak").attr('disabled',false);

        //document.querySelector('#file').files[0] = null;
        $("#title_modal").text("Tambah Kontrak");
        document.getElementById("file").value = "";

        $("#group_value_file").hide();
        $("#lb_file").text("File");

        $("#modal_form_kontrak").modal('show');
    });

    $('#nilai').keyup(function(event) {
    // format number
        $(this).val(function(index, value) {
            return value
            .replace(/\D/g, "")
            .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });

    $(".simpan").click(function(){

        var formData = new FormData();

        // var data = $("#form_kontrak").serialize();

        // console.log(data);

        var url = "{{ url('kontrakv2/simpan') }}";

        formData.append('nomor_kontrak',$("#nomor_kontrak").val());
        formData.append('id_kontrak',$("#id_kontrak").val());
        formData.append('kd_lg',$("#kd_lg").val());
        formData.append('Keterangan_kontrak',$("#Keterangan_kontrak").val());
        formData.append('tgl_mulai',$("#tgl_mulai").val());
        formData.append('tgl_berakhir',$("#tgl_berakhir").val());
        formData.append('nilai',$("#nilai").val());
        formData.append('status',$("#status").val());
        formData.append('file', document.querySelector('#file').files[0]);
        formData.append('_token', "{{ csrf_token() }}");

        $.ajax({
            data : formData,
            url : url,
            cache: false,
            contentType: false,
            processData: false,
            type : "POST",
            success : function(response){
                // console.log(response);
                if(response.status == 200){
                    // console.log(response.pesan);
                    // console.log("respons berhasil");
                    $('#modal_form_kontrak').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data berhasil disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    // console.log(response.status);
                    // console.log(response.pesan);
                    $('#modal_form_kontrak').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    $("#tbl_kontrak").on("click",'.show_form_edit',function(){

        var data = JSON.parse($(this).attr('id'));

        // console.log(data);

        $("#group_value_file").show();
        $("#lb_file").text("Edit File");

        var nilai = data.nilai;

        var	number_string = nilai.toString(),
            sisa 	= number_string.length % 3,
            rupiah 	= number_string.substr(0, sisa),
            ribuan 	= number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        $("#id_kontrak").val(data.id_kontrak);
        $("#nomor_kontrak").val(data.nomor_kontrak);
        $("#nomor_kontrak").attr('disabled',true);
        $("#kd_lg").val(data.kd_lg);
        $("#kd_lg").select2({
    dropdownParent: $("#modal_form_kontrak")
  }).trigger('change');
        $("#Keterangan_kontrak").val(data.Keterangan_kontrak);
        $("#tgl_mulai").val(data.tgl_mulai)
        $("#tgl_berakhir").val(data.tgl_berakhir);
        $("#nilai").val(rupiah);
        $("#status").val(data.status);
        //document.querySelector('#file').files[0] = null;

        $("#title_modal").text("Edit Kontrak");
        document.getElementById("file").value = "";

        //$("#value_file").attr("href","{{ url('file_kontrak/') }}"+data.file);
        $("#value_file").text(data.file);
        //$("#uri_file").val("{{ url('file_kontrak/') }}"+data.file);
        $("#uri_file").val("file_kontrak/"+data.file);

        $("#modal_form_kontrak").modal('show');

    });

    $("#tbl_kontrak").on("click",'.show_kfm_delete', function(){

        var idKontrak = $(this).attr('id');

        $("#id_kontrak_delete").val(idKontrak);
        $("#knfm_delete").modal('show');
    });

    $(".unduh_file").click(function(){
        $("#download_file").click();
    });

    $(".delete_kontrak").click(function(){

        var idKontrak = $("#id_kontrak_delete").val();

        var data = {
            id_kontrak : idKontrak,
            _token : "{{ csrf_token() }}"
        };
        var url = "{{ url('kontrakv2/hapus') }}";

        // console.log(data);

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                // console.log(response);
                if(response.status == 200){
                    // console.log(response.pesan);
                    // console.log("respons berhasil");
                    $('#knfm_delete').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data berhasil dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    // console.log(response.status);
                    // console.log(response.pesan);
                    $('#knfm_delete').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        //$("#knfm_delete").modal('hide');
        return false;
    });


    $("#tbl_kontrak").on("click",".ajukan_kontrak", function(){

        var idKontrak = $(this).attr('id');

        var data = {
            id_kontrak : idKontrak,
            _token : "{{ csrf_token() }}"
        };
        var url = "{{ url('kontrakv2/ajukan') }}";

        // console.log(data);

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                // console.log(response);
                if(response.status == 200){
                    // console.log(response.pesan);
                    // console.log("respons berhasil");
                    $('#knfm_delete').modal('hide');
                    $("#id_text").html('<b>Success, </b> Berhasil diajukan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    // console.log(response.status);
                    // console.log(response.pesan);
                    $('#knfm_delete').modal('hide');
                    $("#id_text_error").html('<b>Error, </b>'+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

    //$("#knfm_delete").modal('hide');
        return false;
    });


    $("#tbl_kontrak").on("click",".detail_order",function(){

        var id = $(this).attr('id');

        var url =  "{{url('kontrakv1')}}/"+id;
        window.location = url;

        return false;
    });

    $("#tbl_kontrak").on("click",".detail_monitoring",function(){

        var id = $(this).attr('id');

        var url =  "{{url('detailkontrak/')}}/"+id;
        window.location = url;

        return false;
    });
</script>

@endsection
