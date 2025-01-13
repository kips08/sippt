@extends('layouts/app')
@section('title','Kontrak')
@section('judul_utama','Kontrak')
@section('judul_sub','Kontrak')
@section('isi')
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
	<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	<div id="id_text"><b>Welcome</b></div>
</div>
<div class="row">
    <div class="box box-success">
        <div class="box-header">
            <h4>Pengajuan Kontrak</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="tbl_kontrak">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Kontrak</th>
                        <th>Satuan Kerja</th>
                        <th>Pelanggan</th>
                        <th>Keterangan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Berakhir</th>
                        <th>Nilai</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Persetujuan Kepala Instansi</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $x=1; ?>
                    @foreach ($ls_kontrak as $item)
                        <tr>
                            <td>{{$x}}</td>
                            <td>{{$item->nomor_kontrak}}</td>
                            <td>{{$item->nama_satker}}</td>
                            <td>{{$item->nama_pelanggan}}</td>
                            <td>{{$item->Keterangan_kontrak}}</td>
                            <td>{{$item->tgl_mulai}}</td>
                            <td>{{$item->tgl_berakhir}}</td>
                            <td>{{number_format($item->nilai,0,",",".")}}</td>
                            <td>{{$item->file}}</td>
                            <td>{{$item->status}}</td>
                            <td>
                                @if($item->approve_kep_balai == 2)
                                    <span class="bg-success" style="margin: 3x;">Diterima</span>
                                @elseif($item->approve_kep_balai == 1)
                                    <span class="bg-warning" style="margin: 3x;">Menunggu Persetujuan</span>
                                @elseif($item->approve_kep_balai == 0)
                                    <span class="bg-danger" style="margin: 3x;">Ditolak</span>
                                    {{-- <span>{{$item->ket_penolakan}}</span> --}}
                                @else

                                @endif
                            </td>
                            <td>

                                <button class="btn btn-xs btn-info periksa" id="{{$item->id_kontrak}}">
                                    <i class="fa fa-info"></i> Periksa
                                </button>

                            </td>
                        </tr>
                        <?php $x++; ?>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
    // $("#tbl_kontrak").DataTable({
        // 'scrollX' : true
    // });
    $("#tbl_kontrak").on('click',".periksa", function(){

        var id = $(this).attr('id');
        var uri = "{{ url('pengajuan_kontrak/detail') }}/"+id;

        console.log(id);

        window.location = uri;

        return false;
    });
</script>
@endsection