@extends('layouts/app')
@section('title','Log')
@section('judul_utama','Log')
@section('judul_sub','Log')

@section('isi')
{{-- css tambahan --}}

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
        <!-- <div class="box-header">
            <h4>Log</h4>
        </div> -->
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
            <table class="table table-bordered" id="table_log">
                <thead>
                    <tr>
                    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
                        <th>No</th>
                        <th style="width: 10%;">User Name</th>
                        <th style="width: 15%;">Satuan Kerja</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 20%;">Aktivitas</th>
                        <th style="width: 35%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $x=1; ?>
                    @foreach ($log as $lg)
                        <tr>
                        <td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>
                            <td>{{$x}}</td>
                            <td>{{$lg->user_name}}</td>
                            <td>
                                {{-- {{$lg->id_satker}} --}}
                                {{$lg->nama_satker}}
                            </td>
                            <td>{{$lg->tanggal}}</td>
                            <td>{{$lg->activity}}</td>
                            <td>{{$lg->keterangan}}</td>
                        </tr>
                        <?php $x++; ?>
                    @endforeach
                </tbody>
            </table>
            </div>
            

        </div>
    </div>

{{-- script tambahan --}}

<script>
    $(document).ready(function(){
        $("#table_log").dataTable({responsive: true});
    })
    
</script>

@endsection
