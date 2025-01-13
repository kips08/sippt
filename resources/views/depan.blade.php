@extends('layouts.app')
@section('title','Home')
@section('judul_utama','Home')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <!-- <h3><label id="totalbox1"></label></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>

              <p>Total Request</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>

              <p>Request di Setujui </p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <!-- <h3><label id="totalbox4"></label><sup style="font-size: 20px"></sup></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3>

              <p>Request Menunggu Approval</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <!-- <h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3> -->
              <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>

              <p>Request di Tolak</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <i class="fa fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>            
</div>
      
		
	
</div>
</div>
<script type="text/javascript">

// $(document).ready(function (){

    // var d = new Date();
    // var currentyear = d.getFullYear();
    // var a = parseInt(currentyear)-5;

    // for(var i=parseInt(currentyear);i>a;i--){
    //     if(i==currentyear){
    //         $("#tahun").append("<option value='"+i+"' selected>"+i+"</option>")    
    //     }else{
    //         $("#tahun").append("<option value='"+i+"'>"+i+"</option>")
    //     }        
    // }

    getJml1();
    getJml2();
    getJml3();
    getJml4();
  
//box1 (total request)
function getJml1(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'all', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            $("#totalbox1").text(response);
        }
    });
}

// box 2 (request disetujui)
function getJml2(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'appr', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox2").text(response);
			//$("#tahun").text(tahun);
        }
    });
}

//box 4 (waiting)
function getJml3(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'wait', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox4").text(response);
        }
    });
}

function getJml4(){
    var url = "{{ route('data_request') }}";       

    $.ajax({
        data: {dataRequest:'rjct', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
           
            $("#totalbox3").text(response);
        }
    });
}
// function getJml3(){
//     var url = '';       

//     $.ajax({
//         url:url,
//         dataType:'json',
//         error:function(){
//             alert("error occured!!!");
//         },
//         success:function(data){
           
//             $("#totalbox8").text(data[0].Total);
// 			//$("#tahun").text(tahun);
//         }
//     });
// }
</script>

<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
@endsection
