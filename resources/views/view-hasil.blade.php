   <input type="hidden" class="form-control" id="id_tr2" name="id_tr2" value="{{$id_param}}">
   <div class="form-gr">
     <label>Keterangan:</label>
     <textarea style="height: 110px;" class="form-control" id="catatan_analis3" name="catatan_analis3" rows="1" cols="10">
     {{$layanan->catatan_analis}}
     </textarea>  
     <span class="input-group-btn">
      <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="catatan_analis3">Simbol</button>
     </span>
   </div>
   <div class="form-group">
     <label>Satuan :</label>
     <input type="text" id="satuan3" name="satuan3" class="form-control" value="{{$layanan->satuan}}">
     <span class="input-group-btn">
      <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="satuan3">Simbol</button>
     </span>
   </div>
   <div class="form-group">
     <label>Persyaratan/Baku Mutu</label>
     <textarea style="height: 110px;" class="form-control" id="standart" name="standart" rows="1" cols="10">
     {{$layanan->standart}}
     </textarea> 
     <!-- <input type="text" class="form-control" id="standart" name="standart" value="{{$layanan->standart}}" autocomplete="on"> -->

     <span class="input-group-btn">
     <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="standart">Simbol</button>
    </span>
   </div>
   
    <label>Metode Uji</label>
    <input type="text" class="form-control" id="metode_uji" name="metode_uji" value="{{$layanan->metode_uji}}" autocomplete="on">
  <script>
    // tinymce.init({
    //   selector: 'textarea',
    //   plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    //   toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    // });
  </script>