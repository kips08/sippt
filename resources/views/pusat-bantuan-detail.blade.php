@extends('layouts/app')
@section('title','Pusat Bantuan Detail')
@section('judul_utama','Pusat Bantuan Detail')
@section('judul_sub','List')
@section('isi')
<!-- Select2 -->
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
<div class="modal fade" role="dialog" id="confirm_del">
    <div class="modal-dialog" style="width:400px">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>

            </div>

            <div class="modal-body">
                <h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>
                {{ csrf_field() }}
                <input type="hidden" id="del_id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_del">Delete</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="confirm_close">
    <div class="modal-dialog" style="width:400px">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>

            </div>

            <div class="modal-body">
                <h4 class="text-center">Apakah anda yakin untuk aksi ? </h4>
                {{ csrf_field() }}
                <input type="hidden" id="close_id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_close">Yes</button>
                <button type="button" class="btn btn-success yes_close">Yes</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="frm_user">
    <div class="modal-dialog" style="width:600px">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <p id="title_frm"></p>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span></button>

            </div>

            <form action="{{ URL('user/pusat-bantuan-detail') }}" method="post" role="form" id="form_users" autocomplete="off" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="id_bantuan" id="id_bantuan" value="{{ $pembuat->id}}">

                    <div class="modal-body" style="padding-bottom:2px;">
                        <!-- text input -->
                        <div class="row">
                            <div class="col-md-12">

                                @if(substr(Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' )
                                    <div class="form-group">
                                        <label>Jawaban</label><span
                                            class="label label-danger pull-right jawaban_error"></span>
                                        <input type="text" class="form-control" name="jawaban" id="jawaban" value=""
                                            placeholder="Jawaban" autocomplete="off" />
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label>Tanggapan</label><span
                                            class="label label-danger pull-right tanggapan_error"></span>
                                        <input type="text" class="form-control" name="tanggapan" id="tanggapan" value=""
                                            placeholder="Tanggapan" autocomplete="off" />
                                    </div>
                                @endif

                                    <div class="form-group">
                                        <label>File</label><span
                                            class="label label-danger pull-right file_error"></span>
                                        <input type="file" class="form-control" name="file" id="file" accept=".jpeg, .png, .jpg, .pdf" />
                                    </div>

                            </div>

                        </div>
                    </div>
                    <div class="modal-footer" style="margin-top:1px;">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success ">Save</button>
                        <!-- <button type="submit" class="btn btn-success yes_save">Save</button> -->
                    </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<!-- style="" -->
<div class="card-body">
    <div class="box-header">
        <center>
        <h1>{{$pembuat->klasifikasi}}</h1>
        <h2>{{$pembuat->judul}}</h2>
        </center>
		@if($pembuat->created_by == $user_id && $pembuat->status == 'open')
        	<a href="#"><button class="btn btn-success add_bantuan"><i class="fa fa-plus"></i> Tambah Tanggapan</button></a>
		@endif

        @if(substr(Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
            @if($pembuat->status == 'open')
                <a href="#"><button class="btn btn-success add_bantuan"><i class="fa fa-plus"></i> Tambah Jawaban</button></a> 
                <a href="#"><button class="btn btn-primary close_bantuan"> Close</button></a>
            @else
                <a href="#"><button class="btn btn-primary close_bantuan"> Open</button></a>
            @endif
		@endif
    </div>

    <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
        <div id="id_text"><b>Welcome</b></div>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
            <thead>
                <tr>
                    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
                    <th style="text-align:center; width:4%">No.</th>
                    <th style="text-align:center; width:14%">Jawaban</th>
                    <th style="text-align:center; width:20%">Tanggapan</th>
                    <th style="text-align:center; width:20%">File</th>
                    <th style="text-align:center; width:20%">Waktu</th>
                    <th style="text-align:center; width:35%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
			   
				$i =1;
					if(!empty($bantuan)){
						foreach($bantuan as $row){
							$info = $row->id.'Þ'.$row->jawaban.'Þ'.$row->tanggapan;

							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>';
							echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
							echo '<td style="vertical-align: middle;">'.$row->jawaban.'</td>';
							echo '<td style="vertical-align: middle;">'.$row->tanggapan.'</td>';
							echo '<td style="vertical-align: middle;"><a href="'.url("Bantuan/$row->file").'" target="_blank">'.$row->file.'</a></td>';
							echo '<td style="vertical-align: middle;">'.$row->created_at.'</td>';

                            echo '<td align="center" style="vertical-align: middle;">';
							
                                if($user_id == $row->created_by && $pembuat->status == 'open'){
                                    echo '<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
                                    <a href="#" title="Delete" id="'.$row->id.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a>';
                                }
							
							echo '</td> </tr>';
						}
					}
				?>
            </tbody>

        </table>
    </div>
</div>

<!-- Select2 -->
<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script type="text/javascript">

    $(document).ready(function () {
        $('#example1').dataTable({ responsive: true });
    })

    //set select 2
    $(".select2").select2();
    $('.edit_user').click(function () {
        //alert('demo');
        $('.jawaban_error').text('');
        $('.tanggapan_error').text('');
        $('#form_users').find("input[type=text], select").val("");

        var val = $(this).get(0).id;
        var dt = val.split('Þ');
        $('#id').val(dt[0]);
        $('#jawaban').val(dt[1]);
        $('#tanggapan').val(dt[2]);
        
        $('#frm_user2').modal({
            backdrop: 'static',
            keyboard: false
        });

        
        $("#title_frm").text("Edit Bantuan");
        $('#frm_user').modal('show');
    });

    // $("#example1").DataTable();
    // $('#example2').DataTable({
    //       "paging": true,
    //       "lengthChange": false,
    //       "searching": false,
    //       "ordering": true,
    //       "info": true,
    //       "autoWidth": false,
    //     });

    $("#success-alert").hide();
    $("input").attr("autocomplete", "off");

    // $('.del_user').click(function(){
    // 	var val = $(this).get(0).id;
    // 	$('#del_id').val(val);
    // 	$('#confirm_del').modal({
    // 		backdrop: 'static',
    // 		keyboard: false
    // 	});
    // 	$("#confirm_del").modal('show');
    // });

    $("#example1").on('click', '.del_user', function () {
        var val = $(this).get(0).id;
        $('#del_id').val(val);
        $('#confirm_del').modal({
            backdrop: 'static',
            keyboard: false
        });
        $("#confirm_del").modal('show');
    });

    $('.yes_del').click(function () {
        var id = $('#del_id').val();
        var url = "{{ URL('user/pusat-bantuan-detail/hapus') }}";
        $.ajax({
            data: { id: id, _token: "{{ csrf_token() }}", },
            url: url,
            type: "POST",
            success: function (response) {
                $('#confirm_del').modal('hide');
                $("#id_text").html('<b>Success,</b> Data telah dihapus');
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function () {
                    $("#success-alert").alert('close');
                    location.reload();
                });
            }
        });

    });

    $(".close_bantuan").on('click', function () {
        $('#confirm_close').modal({
            backdrop: 'static',
            keyboard: false
        });
        $("#confirm_close").modal('show');
    });

    $('.yes_close').click(function () {
        var id = '<?= $pembuat->id ?>';
        var status = '<?= $pembuat->status ?>';
        var url = "{{ URL('user/pusat-bantuan/close') }}";
        $.ajax({
            data: { id: id, status: status, _token: "{{ csrf_token() }}", },
            url: url,
            type: "POST",
            success: function (response) {
                $('#confirm_del').modal('hide');
                $("#id_text").html('<b>Success,</b>');
                $("#success-alert").fadeTo(2000, 500).slideUp(500, function () {
                    $("#success-alert").alert('close');
                    location.reload();
                });
            }
        });

    });

    

    function validateEmail(email) {
        var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(email);
    }

    $('.yes_save').click(function () {
        var id = $('#id').val();
        var jawaban = $('#jawaban').val();
        var tanggapan = $('#tanggapan').val();
        
        $('.jawaban_error').text('');
        $('.tanggapan_error').text('');

        if (jawaban <= 0 || jawaban == '') {
            $('.jawaban_error').text('jawaban harus diisi');
            return false;
        }
        if (tanggapan <= 0 || tanggapan == '') {
            $('.tanggapan_error').text('tanggapan harus diisi');
            return false;
        }

        var dt = $('#form_users').serialize();
        var url = "{{ URL('user/pusat-bantuan-detail') }}";

        $.ajax({
            data: dt,
            type: 'POST',
            url: url,
            success: function (response) {
                // if (response == 'taken') {
                //     $('.username_error').text('Username sudah digunakan');
                //     return false;
                // }
                if (response > 0) {
                    console.log(response);
                    $('#frm_user').modal('hide');
                    $("#id_text").html('<b>Success,</b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function () {
                        $("#success-alert").alert('close');
                        location.reload();
                    });
                }
            }
        })
    });

    $('.add_bantuan').click(function () {
        $('.jawaban_error').text('');
        $('.tanggapan_error').text('');
        $('#id').val('');
        $('#form_users').find("input[type=text], select").val("");
        $('#frm_user').modal({
            backdrop: 'static',
            keyboard: false
        });
        $("#title_frm").text("Bantuan");
         $('#frm_user').modal('show');
    });
</script>
@endsection