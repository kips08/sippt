@extends('layouts/app2')
@section('title','Kalibrasi')
@section('judul_utama','Kalibrasi')
@section('isi')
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
                            Deskripsi Pengujian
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
                            Pemilihan sample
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
                            Pemilihan Parameter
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
                            Persetujuan Order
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
					 </div>
					 </div>			
                     </div>


                     <div id="step-3">
                         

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
$(document).ready(function () {
  var stepCount = $('#smartwizard-1').find('li > a').length
  var left = (100 / (stepCount * 2))
  $('#smartwizard-1').find('.wizard-progressbar').css( {left: left+'%', right: left+'%'} )

  // enable wizard
  var selectedStep = 2
  $('#smartwizard-1').smartWizard({
    theme: 'circles',
    useURLhash: false,
    showStepURLhash: false,
    autoAdjustHeight: true,
    transitionSpeed: 150,

    //errorSteps: [0,1],
   // disabledSteps: [2,3],
    selected: selectedStep,
    toolbarSettings: {
      toolbarPosition: 'bottom', // none, top, bottom, both
      toolbarButtonPosition: 'right', // left, right
      showNextButton: false, // show/hide a Next button
      showPreviousButton: false, // show/hide a Previous button
      toolbarExtraButtons: [
      $('<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px"><i class="fa fa-arrow-left mr-15"></i> Sebelumnya </button>')
	  .on('click', function(){
	 		var id_pengajuansss = $('#id_pengajuan').val();	
           window.location = "{{ url('kalibrasi') }}"+"/"+id_pengajuansss;
     	}),

    $('<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>')
     .on('click', function(){	 
	var id_pengajuan = $('#id_pengajuan').val();
	_token = "{{ csrf_token() }}";
	//console.log(id_pengajuan);

  <?php 
		foreach ($val_lab1 as $row) { 
			$tam_lur = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_sample', $row->id_sample)->first();
	?>
		var cek_param_lur = <?php echo $tam_lur->count; ?>;
		if(cek_param_lur == 0 || cek_param_lur == '' || cek_param_lur == null){
			alert('Parameter tidak boleh kosong');
    		return false;
		}
	<?php } ?>	

	var ceksample = <?php echo $jml_sample;?>;
	if (ceksample == 0 || ceksample == '')
	{
	  alert('Sample tidak boleh kosong');
    return false
	}
	$("#submit").attr("disabled", true);
	//alert(id_pengajuan);	
	$.ajax({
		url:"{{ url('sample/submit') }}",
		method: "POST",
		data: {id_pengajuan:id_pengajuan, _token:_token },
		success:function(response){
		var form 			= '';
		var url 			= "{{ URL('parameteruji') }}/"+id_pengajuan;
		//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
		$("#submit").attr("disabled", false);
		window.open(url, '_self');

		
		},
	});
      }),		  

     $('<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>')
          .on('click', function(){
           alert('Finish');
     }),
      ]
    }
  })
  .removeClass('d-none')// initially it is hidden, and we show it after it is properly rendered
  .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
    // move the progress bar by increasing its size (width)
    var progress = parseInt((stepNumber + 1) * 100 / stepCount)
    var halfStepWidth = parseInt(100 / stepCount) / 2
    progress -= halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

    $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress+'%')

    // hide/show card toolbar buttons
    // if we are not in the first step, previous button should be enabled, otherwise disabled
    if (stepNumber > 0) {
      $('#wizard-1-prev').removeAttr('disabled')  
    }
    else {
      $('#wizard-1-prev').attr('disabled', '')     
    }

    // if we are in the last step, next button should be hidden, and finish button shown instead
    if (stepNumber == stepCount - 1) {
      $('#wizard-1-next').addClass('d-none')
      $('#wizard-1-finish').removeClass('d-none')
    }
    else {
      $('#wizard-1-next').removeClass('d-none')
      $('#wizard-1-finish').addClass('d-none')
    }
 })

});



</script>


@endsection


