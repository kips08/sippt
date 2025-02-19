@extends('layouts/app')
@section('title','Otorisasi Pengguna')
@section('judul_utama','Otorisasi')
@section('judul_sub','Pengguna')


@section('isi')

<div class="card">
    <div class="card-header">
        <button id="btnnew" class="btn btn-primary"><span class="fas fa-plus"></span></button>
    </div>
    <div id="showtable">
    </div>
</div>

<!--Test Modal using ajax-->
<div class="modal fade" id="modalid" aria-hidden="true" data-backdrop="static" data-keyboard="false" role="dialog" style="overflow:hidden;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>
            <div class="modal-body" id="modalcontent">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>

                <button type="button" class="btn btn-primary" id="saveBtn">
                    Save
                </button>
                <button type="button" class="btn btn-primary" id="updateBtn">
                    Save changes
                </button>
            </div>
        </div>
    </div>
</div>
<!--End modal-->

<input type="hidden" id="hiddenId" />
<script>
    $(document).ready(function() {

        read();

    });

    //###########CRUD######################

    //create
    $(document).on('click', "#btnnew", function() {

        $("#saveBtn").show();
        $("#updateBtn").hide();

        $.get("{{url('user-role-create')}}", {}, function(data, status) {

            //set content
            $("#modalcontent").html(data);
            //set title
            $("#modelHeading").text("Create User Role")
            //show modal
            $("#modalid").modal('show');

        });


    })

    //save
    $('#saveBtn').click(function(e) {
        e.preventDefault();
        
        if ($("#myForm").valid()) {
			$data = $('#myForm').serialize();
		      $.ajax({
                data: $('#myForm').serialize(),
                url: "{{url('user-role-store')}}",
                type: "POST",
                dataType: 'json',
                success: function(data) {
                    console.log(data);

                    $('#modalid').modal('hide');

                    read();
                    swal("success","berhasil disimpan","success");

                },
                error: function(data) {
                    console.log('Error:', data);
                    $('#saveBtn').html('Save Changes');
                }
            });
        }

        
    });

    //read
    function read() {

        $.get("{{url('user-role-read')}}", {}, function(data, status) {

            //set content
            $("#showtable").html(data);
        });

    }

    //update 
    function edit(id) {
        $("#saveBtn").hide();
        $("#updateBtn").show();
        $.get("{{url('user-role-edit')}}/" + id, {}, function(data, status) {

            //set content
            $("#modalcontent").html(data);
            //show modal
            $("#modalid").modal('show');

        });
    }

    $('#updateBtn').click(function(e) {        
        e.preventDefault();        
        // debugger;
        var id = $("#dataid").val();
        console.log(id);
        if ($("#myForm").valid()) {
            $.ajax({
                data: $('#myForm').serialize(),
                url: "{{url('user-role-update')}}/"+id,
                type: "POST",
                dataType: 'json',
                success: function(data) {
                    console.log(data);

                    $('#modalid').modal('hide');

                    read();
                    swal("success","berhasil diupdate","success");

                },
                error: function(data) {
                    console.log('Error:', data);
                    swal("error","error update data.er:"+data,"error");
                }
            });
        }
        
    });
    //..end Edit

    //confirm delete
    function destroy(id) {
        $("#hiddenId").val(id);
        //alert(id);

        $.ajax({
            url: "{{url('user-role-destroy')}}/" + id,
            type: "GET",
            dataType: 'json',
            success: function(data) {
                //console.log(data);
                read();
                swal("success", "data berhasil di delete", "success");


            },
            error: function(data) {
                console.log('Error:', data);
                swal("error", "error delete data.er:" + data, "error");
            }
        });       

    }
   

</script>

@endsection