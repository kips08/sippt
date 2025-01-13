@extends('layouts/app2')
@section('title','Konsultansi')
@section('judul_utama','Konsultansi')
@section('isi')
<style>
  * {
    box-sizing: border-box;
  }

  .utama {
    width: 1200px;
    padding: 0 20px;
  }

  @media only screen and (max-width: 620px) {
    .utama {
      width: 100%;
    }
  }
</style>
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
<?php
$ceksample = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->first();
$jml_sample = $ceksample->count;
?>
<div role="main" class="main-content">
  <div class="row mt-3">
    <div class="col-12">
      <div class="card dcard">
        <div class="card-body px-1 px-md-3">

          <div class="card-body">
            <div id="smartwizard-1" class="d-none mx-n3 mx-sm-auto">
              <ul class="mx-auto">
                <li class="wizard-progressbar"></li><!-- the progress line connecting wizard steps -->

                <li>
                  <a href="#step-1">
                    <span class="step-title">
                      1
                    </span>

                    <span class="step-title-done">
                      <i class="fa fa-check text-success"></i>
                    </span>
                  </a>

                  <span class="step-description">
                    Deskripsi Konsultansi
                  </span>
                </li>


                <li>
                  <a href="#step-2">
                    <span class="step-title">
                      2
                    </span>
                    <span class="step-title-done">
                      <i class="fa fa-check text-success"></i>
                    </span>
                  </a>

                  <span class="step-description">
                    Produk Konsultansi
                  </span>
                </li>


                <li>
                  <a href="#step-3">
                    <span class="step-title">
                      3
                    </span>

                    <span class="step-title-done">
                      <i class="fa fa-check text-success"></i>
                    </span>
                  </a>

                  <span class="step-description">
                    Metode Konsultansi
                  </span>
                </li>


                <li>
                  <a href="#step-4">
                    <span class="step-title">
                      4
                    </span>

                    <span class="step-title-done">
                      <i class="fa fa-check text-success"></i>
                    </span>
                  </a>

                  <span class="step-description">
                    Proses Order
                  </span>
                </li>
              </ul>


              <div class="px-2 py-2 mb-12">
                <div id="step-1">
                  <div class="row">
                    <div class="col-12">
                    </div>
                  </div>

                </div>
                <div id="step-2">
                  <div class="row">
                    <div class="col-12">

                      <div class="card" style="display: none;">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-lg-6">
                            </div>
                          </div> <!-- wizard container -->
                        </div> <!-- wizard container -->
                      </div>
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-lg-12">
                              <label> Acuan Peraturan :</label>
                              <input type="text" class="form-control" name="acuan" id="acuan" value="{{$pengajuan->acuan}}" disabled>
                            </div>
                          </div>
                        </div>
                      </div>
                      <br>
                      <div class="card utama">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-lg-12">

                              <form role="form" id="form_users">
                                {{ csrf_field() }}
                                <!-- text input -->
                                <input type="hidden" name="periode" id="periode" value="{{$pengajuan->periode}}">
                                <input type="hidden" name="titik" id="titik" value="{{$pengajuan->qty_pengujian}}">
                                <input type="hidden" name="acuan" id="acuan" value="{{$pengajuan->acuan}}">
                                <input type="hidden" name="id_jenis" id="id_jenis" value="{{$pengajuan->kode_uji}}">

                                <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
                                <span class="label label-danger pull-right al_prs_error"></span>

                                <div class="row align-items-center">
                                  <div class="col-4">
                                    <label>Jenis Konsultansi</label><span class="label label-danger pull-right total_tarif_error"></span>
                                  </div>
                                  <div class="col-8">
                                    <select id="nama_bahan" name="nama_bahan" class="form-control">
                                      <option value="" disabled>Jenis Konsultansi</option>
                                      <option value="awal">Konsultansi Awal</option>
                                      <option value="ulang">Konsultansi Ulang</option>
                                      <option value="lanjut">Konsultansi Lanjutan</option>
                                      <!-- <option value="tambah">Penambahan Ruang Lingkup</option> -->
                                    </select>
                                  </div>
                                </div>

                                <div class="row align-items-center" style="margin-top: 20px;">
                                  <div class="col-4">
                                    <label>Keterangan Konsultansi</label><span class="label label-danger pull-right total_tarif_error"></span>
                                  </div>
                                  <div class="col-8">
                                    <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                                  </div>
                                </div>

                                <input type="hidden" name="sample_satker" id="sample_satker" value="{{$satker}}">
                                <span class="label label-danger pull-right al_prs_error"></span>
                            </div>
                            <div class="col-lg-1" style="display: none;">
                              <div class="row align-items-center">
                                <div class="col-4">

                                  <label>Jumlah Titik <span style="color:red;font-weight:none;font-size:11px"> (* Khusus Modul Sampling)</span></label><span class="label label-danger pull-right total_tarif_error"></span>
                                </div>
                                <div class="col-8">
                                  <input type="number" id="qty" name="qty" class="form-control">
                                </div>
                              </div>

                              <div class="row align-items-center" style="margin-top: 20px;">
                                <div class="col-4">
                                  <label>Lokasi <span style="color:red;font-weight:none;font-size:11px"> (* Khusus Modul Sampling)</span> </label><span class="label label-danger pull-right total_tarif_error"></span>
                                </div>
                                <div class="col-8">
                                  <input type="text" id="lokasi" name="lokasi" class="form-control">
                                </div>
                              </div>

                              <div class="row align-items-center" style="margin-top: 20px;">
                                <div class="col-4">
                                  <label>Koordinat <span style="color:red;font-weight:none;font-size:11px"> (* Khusus Modul Sampling)</span></label><span class="label label-danger pull-right total_tarif_error"></span>
                                </div>
                                <div class="col-8">
                                  <input type="text" id="latlot" name="latlot" class="form-control">
                                </div>
                              </div>
                            </div>
                            <div class="mb-2 mb-sm-0">
                              <button type="button" class="btn btn-primary text-95 radius-round border-2 brc-black-tp10 yes_save" id="yes_save"><i class="fa fa-plus"></i>Tambah Konsultansi</button>


                            </div>

                            </form>
                          </div>
                        </div>
                        <!-- /.col-md-6 -->
                      </div>

                      <div class="card-body">
                        <div class="row">
                          <!-- list parameter yang sudah dipilih -->
                          <div class="col-md-12">
                            <table id="example88" class="table table-bordered table-striped">
                              <thead>
                                <tr>
                                  <th style="text-align:center; width:4%">No.</th>
                                  <th style="text-align:center; width:20%">Jenis Konsultansi</th>
                                  <th style="text-align:center; width:20%">Produk Konsultansi</th>
                                  <?php if ($pengajuan->id_jenis_pengujian == 9) {
                                  ?>
                                    <th style="text-align:center; width:12%">Koordinat </th>
                                    <th style="text-align:center; width:10%">Acuan</th>
                                  <?php
                                  }
                                  ?>
                                  <th style="text-align:center; width:20%">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                                $i = 1;
                                $total = 0;
                                if (!empty($param)) {
                                  foreach ($param as $n) {

                                    $info = '';

                                    $info = $n->id_sample . 'Þ' . $n->id_pengajuan . 'Þ' . $n->kode_sample . 'Þ' . $n->nama_bahan . 'Þ' . $n->qty;
                                    echo '<tr>';
                                    echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                    echo '<td style="vertical-align: middle;">' . $n->nama_bahan . '</td>';
                                    echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
                                    if ($pengajuan->id_jenis_pengujian == 9) {
                                      echo '<td style="vertical-align: middle;">' . $n->latlot . '</td>';
                                      echo '<td style="vertical-align: middle;">' . $n->acuan . '</td>';
                                    }
                                    echo '<td align="center" style="vertical-align: middle;">
													<a href="#" title="Delete" id="' . $n->id_sample . '" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
                                    echo '</tr>';
                                  }
                                }
                                ?>
                              </tbody>
                            </table>



                          </div>
                        </div>
                      </div>


                    </div>
                  </div>
                </div>


                <div id="step-3" class="text-center">
                  <h3 class="font-light text-primary my-4">
                    Select Payment Method
                  </h3>

                </div>


                <div id="step-4" class="text-center">
                  <h3 class="text-400 text-success mt-4"> Congrats! </h3>
                  Your product is ready to ship! Click finish to continue!
                </div>
              </div>
            </div><!-- /#smartwizard-1 -->
          </div><!-- /.card-body -->


        </div><!-- /.card-body -->
      </div><!-- /.card -->
    </div><!-- /.col -->
  </div><!-- /.row -->
</div><!-- /.col -->
</div><!-- /.row -->

<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
<link href="{{url('css/select2.min.css')}}" rel="stylesheet" type="text/css" />
<script>
  $(document).ready(function() {
    var stepCount = $('#smartwizard-1').find('li > a').length
    var left = (100 / (stepCount * 2))
    $('#smartwizard-1').find('.wizard-progressbar').css({
      left: left + '%',
      right: left + '%'
    })

    // enable wizard
    var selectedStep = 1
    $('#smartwizard-1').smartWizard({
        theme: 'circles',
        useURLhash: false,
        showStepURLhash: false,
        autoAdjustHeight: true,
        transitionSpeed: 150,
        selected: selectedStep,
        anchorSettings: {
          anchorClickable: false,
          enableAllAnchors: false,
        },
        keyNavigation: false,
        toolbarSettings: {
          toolbarPosition: 'bottom', // none, top, bottom, both
          toolbarButtonPosition: 'right', // left, right
          showNextButton: false, // show/hide a Next button
          showPreviousButton: false, // show/hide a Previous button
          toolbarExtraButtons: [
            $('<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px" disabled><i class="fa fa-arrow-left mr-15" ></i> Sebelumnya </button>'),

            $('<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>')
            .on('click', function() {
              var id_pengajuan = $('#id_pengajuan').val();
              _token = "{{ csrf_token() }}";
              //console.log(id_pengajuan);
              var ceksample = <?php echo $jml_sample; ?>;
              if (ceksample == 0 || ceksample == '') {
                alert('Sample tidak boleh kosong');
                return false
              }
              $("#submit").attr("disabled", true);
              //alert(id_pengajuan);	
              $.ajax({
                url: "{{ url('sample/submit') }}",
                method: "POST",
                data: {
                  id_pengajuan: id_pengajuan,
                  _token: _token
                },
                success: function(response) {
                  var form = '';
                  var url = "{{ URL('parameteruji8') }}/" + id_pengajuan;
                  //var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
                  $("#submit").attr("disabled", false);
                  window.open(url, '_self');


                },
              });
            }),

            $('<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>')
            .on('click', function() {
              alert('Finish');
            }),
          ]
        }
      })
      .removeClass('d-none') // initially it is hidden, and we show it after it is properly rendered
      .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
        // move the progress bar by increasing its size (width)
        var progress = parseInt((stepNumber + 1) * 100 / stepCount)
        var halfStepWidth = parseInt(100 / stepCount) / 2
        progress -= halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

        $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress + '%')

        // hide/show card toolbar buttons
        // if we are not in the first step, previous button should be enabled, otherwise disabled
        if (stepNumber > 0) {
          $('#wizard-1-prev').removeAttr('disabled')
        } else {
          $('#wizard-1-prev').attr('disabled', '')
        }

        // if we are in the last step, next button should be hidden, and finish button shown instead
        if (stepNumber == stepCount - 1) {
          $('#wizard-1-next').addClass('d-none')
          $('#wizard-1-finish').removeClass('d-none')
        } else {
          $('#wizard-1-next').removeClass('d-none')
          $('#wizard-1-finish').addClass('d-none')
        }
      })

    $("#success-alert").hide();
    $('.del_user').click(function() {
      var val = $(this).get(0).id;
      $('#del_id').val(val);
      $('#confirm_del').modal({
        backdrop: 'static',
        keyboard: false
      });
      $("#confirm_del").modal('show');
    });


    $('.yes_del').click(function() {
      var id = $('#del_id').val();
      //alert(id);
      var url = "{{ URL('sample/del') }}";
      var id_pengajuan = $('#id_pengajuan').val();
      $.ajax({
        data: {
          id_pengajuan: id_pengajuan,
          id_param: id,
          _token: "{{ csrf_token() }}",
        },
        url: url,
        type: "POST",
        success: function(response) {
          $('#confirm_del').modal('hide');
          location.reload();

        },
        error: function(XMLHttpRequest) {
          console.log(XMLHttpRequest);
        }
      });
    });
    $('.yes_save').click(function() {
      var dt = $('#form_users').serialize();
      var id_pengajuan = $('#id_pengajuan').val();
      var nama_bahan = $('#nama_bahan').val();
      var ket_sample = $('#ket_sample').val();

      var titik = $('#titik').val();
      var periode = $('#periode').val();
      var id_jenis = $('#id_jenis').val();
      var ceksample = <?php echo $jml_sample; ?>;
      var qty = 1;
      var latlot = $('#latlot').val();
      var lokasi = $('#lokasi').val();

      if (nama_bahan == '') {
        alert('Pilih Sample');
        return false
      }

      if (ket_sample == '') {
        alert('Isikan Keterangan Pengujian yang di inginkan');
        return false
      }
      var url = "{{ URL('sample8/store2') }}";
      $("#yes_save").attr("disabled", true);
      $.ajax({
        data: dt,
        type: 'POST',
        url: url,
        error: function(XMLHttpRequest) {
          console.log(XMLHttpRequest)
        },
        success: function(response) {
          if (response != 'taken') {
            location.reload();
            $("#yes_save").attr("disabled", false);

          }
        }
      })


    });
    $(function() {
      $('#example88').dataTable({
        "scrollX": true
      });
    });

    $("#ket_sample2").autocomplete({
      source: function(request, response) {
        $.ajax({
          url: "{{url('autocomplete3')}}",
          data: {
            term: request.term
          },
          dataType: "json",
          success: function(data) {
            var resp = $.map(data, function(obj) {
              $('#ket_sample').val(obj.kriteria_uji);
              return obj.kriteria_uji;
            });

            response(resp);
          }
        });
      },
      minLength: 1
    });


    // $( "#nama_bahan2" ).autocomplete({
    // source: function(request, response) {
    // $.ajax({
    // url: "{{url('autocomplete2')}}",
    // data: {
    // term : request.term
    // },
    // dataType: "json",
    // success: function(data){
    // var resp = $.map(data,function(obj){
    // $('#nama_bahan').val(obj.nama_bahan);
    // return obj.nama_bahan;
    // });

    // response(resp);
    // }
    // });
    // },
    // minLength: 1
    // });

    $('#draft').click(function() {
      url = "{{ url('depan') }}";
      window.location.replace(url);
    });

  });
</script>


@endsection