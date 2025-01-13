@extends('layouts/app')
@section('title','Tarif')
@section('judul_utama','Kelola Tarif')
@section('judul_sub','List')

@section('isi')
<!-- Select2 -->
<link rel="stylesheet" href=" {{url('lte/plugins/select2/css/select2.min.css')}} ">
<link rel="stylesheet" href=" {{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}} ">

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
    padding: 10px 20px 10px 10px;
    position: relative;
  }
  .breadcrumb{
    float:right;
    background:transparent;
  }
</style>

<div class="box box-success">
    <div class="box-header">
        <div class="float-right">
          <a href="#">
              @if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan')
                  <button class="btn btn-success tambah">
                          <i class="fa fa-plus"></i> Tambah Tarif - BLU
                  </button>
              @endif
          </a>
          <a href="javascript:{}" onclick="$('#importExcel').modal('show');">
              <button class="btn btn-success show_modal_import">
                  <i class="fa fa-upload"></i> Import Tarif
              </button>
          </a>
        </div>
        <br class="clear"/>
    </div>
    <div class="card-body">
      @if ($sukses = Session::get('sukses'))
        <div class='alert alert-info alert-dismissable' id="success-alert">
            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
            <div id="id_text">{{ $sukses }}</div>
        </div>
      @endif

        <?php if (!empty($acuan_tarif)) { ?>
        <div class="card">
            <div class="card-header">
                 <h4>Acuan Tarif</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Acuan Tarif</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($acuan_tarif as $a) { ?>
                        <tr>
                          <td><?php echo $a->Ket_trf; ?></td>
                          <td><?php echo intval($a->status) === 1 ? 'Aktif' : 'Tidak Aktif'; ?></td>
                          <td><?php echo intval($a->status) === 0 ? '<a href="'.url('/mtarif/activate/'.base64_encode($a->Ket_trf)).'" class="btn btn-danger" onclick="return confirm(\'Yakin mengaktifkan Acuan Tarif ini?\'); ">Aktifkan</a>' : ''; ?></td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
            </div>
        </div>
        <br/>
        <?php } ?>

        <div class="card">
            <div class="card-header">
                 <h4>Tarif</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                  <div style="margin:5px 0; background-color: #f5f5f5;">
                    Saring berdasarkan acuan tarif:                     
                    <select id="table-filter">
                      <option>Pilih Salah Satu...</option>
                      <?php 
                      if (!empty($acuan_tarif)) {
                        foreach ($acuan_tarif as $at) {
                          echo '<option value="'.$at->Ket_trf.'">'.$at->Ket_trf.'</option>';
                        }
                      } 
                      ?>
                    </select>
                  </div>
                  <table class="table table-bordered table-sm table-striped" id="datatables">
                    <thead>
                      <tr>
                        <th>Id</th>
                        <th>Kode Parameter Uji</th>
                        <th>Uraian</th>
                        <th>Satuan</th>
                        <th>Harga Tarif</th>
                        <th>Acuan Tarif</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                  </table>
                </div>                    
            </div>
        </div>
    </div>
</div>
<!-- boostrap company model -->
<div class="modal fade" id="mtarif-modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="MTarifModal"></h4>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0)" id="MTarifForm" name="MTarifForm" class="form-horizontal" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id" id="id">
          <div class="form-group">
            <label for="name" class="col-sm-2 control-label">Kode Parameter Uji</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" id="id_kode_parameter_uji" name="id_kode_parameter_uji" placeholder="Kode Parameter Uji">
            </div>
          </div>  
          <div class="form-group">
          <label for="uraian" class="col-sm-2 control-label">Uraian</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" id="uraian" name="uraian" placeholder="Uraian" maxlength="255" required="">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">Satuan</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Satuan" >
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">Harga Tarif</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" id="harga_tarif" name="harga_tarif" placeholder="Harga Tarif" >
            </div>
          </div>
          <div class="col-sm-offset-2 col-sm-10">
            <button type="submit" class="btn btn-primary" id="btn-save"> Simpan </button>
          </div>
        </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
<!-- end bootstrap model -->
<!-- Import Excel -->
<div class="modal fade" id="importExcel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="post" action="/mtarif/import_xls" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Import Excel Tarif</h4>
        </div>
        <div class="modal-body">

          {{ csrf_field() }}

          <label>Pilih file excel</label>
          <div class="form-group">
            <input type="file" name="file" required="required" accept=".csv, .xls, .xlsx">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Import</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Select2 -->
<script src=" {{url('lte/plugins/select2/js/select2.full.min.js')}} "></script>
<script src="{{url('lte/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script type="text/javascript">
$(document).ready( function () {
  $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  //alert('01');
  var table = $('#datatables').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ url('/mtarif') }}",
    columns: [
      { data: 'id', name: 'id' },
      { data: 'id_kode_parameter_uji', name: 'id_kode_parameter_uji' },
      { data: 'uraian', name: 'uraian' },
      { data: 'satuan', name: 'satuan' },
      { data: 'harga_tarif', name: 'harga_tarif' },
      { data: 'Ket_trf', name: 'Ket_trf' },
      { data: 'action', name: 'action', orderable: false},
    ]
  });

  $('#table-filter').on('change', function(){
    //table.search(this.value).draw();
    table.columns(5).search(this.value).draw();
  }); 

});

function editFunc(id){
  $.ajax({
    type:"POST",
    url: "{{ url('/mtarif/update') }}",
    data: { id: id },
    dataType: 'json',
    success: function(res){
      $('#MTarifModal').html("Edit Tarif");
      $('#mtarif-modal').modal('show');
      $('#id').val(res.id);
      $('#uraian').val(res.uraian);
      $('#satuan').val(res.satuan);
      $('#harga_tarif').val(res.harga_tarif);
      $('#id_kode_parameter_uji').val(res.id_kode_parameter_uji);
    }
  });
}

function activate_tarif(id){
  var con = confirm('Yakin mengaktifkan Acuan Tarif ini?');
  if (con) {
    $.ajax({
      type:"POST",
      url: "{{ url('/mtarif/activate') }}",
      data: { id: id },
      dataType: 'json'
    });
  }
}

$('#MTarifForm').submit(function(e) {
  e.preventDefault();
  var formData = new FormData(this);
  $.ajax({
    type:'POST',
    url: "{{ url('/mtarif/store')}}",
    data: formData,
    cache:false,
    contentType: false,
    processData: false,
    success: (data) => {
      $("#mtarif-modal").modal('hide');
      var oTable = $('#ajax-crud-datatable').dataTable();
      oTable.fnDraw(false);
      $("#btn-save").html('Submit');
      $("#btn-save"). attr("disabled", false);
    },
    error: function(data){
      console.log(data);
    }
  });
});
</script>
@endsection
