@extends('layouts.public')
@section('title','Registrasi')
@section('isi')
<form class="kt-form kt-form--label-right" method="post" action="{{ url('registrasipelanggan/store') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="kt-portlet__body">
        @if ( $errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="wrap-input100 validate-input" data-validate="kategori is required">
            <span class="label-input100">Kategori *</span><br>
            <label for="" class="label1"><input type="radio" name="type" value="01">Industri</label>
            <label for="" class="label1"><input type="radio" name="type" value="02">Pemerintah</label>
            <label for="" class="label1"><input type="radio" name="type" value="03">Mahasiswa</label>
            <label for="" class="label1"><input type="radio" name="type" value="04">Wni/Peorangan</label>
            <label for="" class="label1"><input type="radio" name="type" value="05">Lain-lain</label>
        </div>
        <div class="wrap-input100 validate-input" data-validate="NIK is required">
            <span class="label-input100 nik"></span>
            <input id="nik" type="number" name="nik" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="NIK">
            <input id="npwp" style="display:none" type="text" name="npwp" data-mask="00.000.000.0-000.000" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="NPWP">
            <input id="kartu" style="display:none" type="text" name="kartu" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="Kartu Mahasiswa" maxlength="16">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Name is required">
            <span class="label-input100">Nama Lengkap *</span>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="input100 {{ $errors->has('nama_pelanggan') ? 'is-invalid' : ''}}" placeholder="Nama Lengkap">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100">No. Handphone *</span>
            <input type="number" name="hp" class="input100 {{ $errors->has('hp') ? 'is-invalid' : ''}}" value="{{ old('hp') }}" placeholder="Masukkan No Handphone" maxlength="16" onchange="return hanyaAngka(event)">
            <span class="focus-input100"></span>
        </div>
        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100 p-b-20">Negara *</span><br>
            <select name="negara" id="negara" class="m-t-5 m-b-10 area {{ $errors->has('negara') ? 'is-invalid' : ''}}" data-dependent="provinsi">
                <option value="" disabled selected>Pilih Negara</option>
                @if(!empty($negara))
                @foreach ($negara as $n)
                <option value="{{$n->id_negara}}">{{$n->nama_negara}}</option>
                @endforeach
                @endif
            </select>
            <span class="focus-input100"></span>
        </div>


        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100 p-b-20">Provinsi *</span><br>
            <select name="provinsi" id="provinsi" class="m-t-5 m-b-10 area {{ $errors->has('provinsi') ? 'is-invalid' : ''}}" data-dependent="kabupaten">
                <option value="" disabled selected>Pilih Provinsi</option>
            </select>
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100 p-b-20">Kabupaten/Kota *</span><br>
            <select name="kabupaten" id="kabupaten" class="m-t-5 m-b-10 area {{ $errors->has('kabupaten') ? 'is-invalid' : ''}}">
                <option value="" disabled selected>Pilih Kabupaten/Kota</option>
            </select>
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Alamat is required">
            <span class="label-input100 p-b-20">Alamat *</span><br>
            <textarea id="alamat" name="alamat" class="input100 {{ $errors->has('alamat') ? 'is-invalid' : ''}}" rows="3" placeholder="Masukkan Alamat Lengkap">{{ old('alamat') }}</textarea>
            <span class="focus-input100"></span>
        </div>
        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100 p-b-20">Berkas KTP *</span><br>
            <input type="file" name="file_ktp" id="filektp" accept=".jpeg, .png, .jpg">
            <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 1 MB</small>
            <span class="focus-input100"></span>
        </div>
        <span class="p-b-25 p-t-25" style="width: 100%;font-size: 20px; border-top: 2px dashed rgb(163, 163, 163);">
            2. Narahubung :
        </span>
        <div class="wrap-input100 validate-input" data-validate="Name is required">
            <span class="label-input100">Nama Lengkap *</span>
            <input type="text" name="kontak_person" class="input100 {{ $errors->has('kontak_person') ? 'is-invalid' : ''}}" value="{{ old('kontak_person') }}" placeholder="Nama Narahubung">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
            <span class="label-input100">No. Handphone *</span>
            <input type="number" name="hp_kontak_person" class="input100 {{ $errors->has('hp_kontak_person') ? 'is-invalid' : ''}}" value="{{ old('hp_kontak_person') }}" placeholder="HP Narahubung">
            <span class="focus-input100"></span>
        </div>
        <span class="p-b-25 p-t-25" style="width: 100%;font-size: 20px; border-top: 2px dashed rgb(163, 163, 163);">
            3. Akun :
        </span>
        <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
            <span class="label-input100">Email *</span>
            <input type="email" name="emails" class="input100 {{ $errors->has('emails') ? 'is-invalid' : ''}}" value="{{ old('emails') }}" placeholder="Masukkan Email Valid">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Password is required">
            <span class="label-input100">Password *</span>
            <input type="password" name="password" class="input100 {{ $errors->has('password') ? 'is-invalid' : ''}}" placeholder="Masukkan Password">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Ulangi Password is required">
            <span class="label-input100">Ulangi Password *</span>
            <input type="password" name="password_confirmation" class="input100 {{ $errors->has('password_confirmation') ? 'is-invalid' : ''}}" placeholder="Ulangi Password">
            <span class="focus-input100"></span>
        </div>


        {!! NoCaptcha::renderJs() !!}
        {!! NoCaptcha::display() !!}
        <span class="text-danger col-lg-3 col-form-label">{{ $errors->first('g-recaptcha-response') }}</span>
    </div>
    <div class="kt-portlet__foot">
        <div class="kt-form__actions">
            <div class="row">
                <div class="col-lg-3"></div>
                <div class="col-lg-6">
                    <input type="submit" class="btn btn-success" value="Submit">
                    <a href="{{ url('/') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="{{url('assets/js/jquery.mask.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".nik").text('NIK *');
        $(".file_ktp").text('Berkas KTP *');
        $("input[name='type']").on('click', function() {
            var cat = $(this).val();
            if (cat == '01') {

                $("#kartu").val('').prop('required', false).hide();
                $("#nik").val('').prop('required', false).hide();
                $(".nik").text('NPWP *');
                $(".file_ktp").text('Berkas NPWP *');
                $("#npwp").show().prop('required', true);
                //hanyaAngka();
            } else if (cat == '02') {
                $("#kartu").val('').prop('required', false).hide();
                $("#nik").val('').prop('required', false).hide();
                $(".nik").text('NPWP *');
                $(".file_ktp").text('Berkas NPWP *');
                $("#npwp").show().prop('required', true);
                //hanyaAngka();
            } else if (cat == '03') {
                //hanyaAngka();
                $("#nik").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('Kartu Mahasiswa *');
                $(".file_ktp").text('Berkas Kartu Mahasiswa *');
                $("#kartu").show().prop('required', true);
            } else if (cat == '04') {
                //hanyaAngka();
                $("#kartu").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('NIK *');
                $(".file_ktp").text('Berkas KTP *');
                $("#nik").show().prop('required', true);
            } else {
                $("#kartu").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('NIK *');
                $(".file_ktp").text('Berkas KTP *');
                $("#nik").show().prop('required', true);
            }
        });
        //negara-prov-kota selector
        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;
            return true;
        }
        $('.area').change(function() {
            if ($(this).val() != '') {
                var select = $(this).attr('id');
                var value = $(this).val();
                var dependent = $(this).data('dependent');
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: "{{ route('area') }}",
                    method: "POST",
                    data: {
                        select: select,
                        value: value,
                        dependent: dependent,
                        _token: _token
                    },
                    success: function(result) {
                        console.log('#' + dependent);
                        $('#' + dependent).html(result);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        console.log(XMLHttpRequest);
                    }
                });
            }
        });
        $('#negara').change(function() {
            //alert('sarwo');
            $('#provinsi').val(' ');
            $('#kota').val(' ');
        });

        $('#provinsi').change(function() {
            $('#kota').val(' ');
        });
    });
</script>
@endsection