@extends('layouts.public')
@section('title','Kontak')
@section('isi')
<div class="container-login100">
    <div class="wrap-login100 p-l-50 p-r-50 p-t-72 p-b-50">
        <h3 style="color:#1a9ed6;">
            {{ $pages ? $pages->title : 'Hubungi Kami' }}
        </h3>
        <br>
        {!! $pages ? $pages->content : '' !!}
        <br><br>
        <form method="post" action="{{ url('/kontak-store') }}">
            {{ csrf_field() }}
            @if ( session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            @if ( $errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="wrap-input100 validate-input" data-validate="Name is required">
                <span class="label-input100">Nama Lengkap *</span>
                <input class="input100 {{ $errors->has('fullname') ? 'is-invalid' : ''}}" type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Nama...">
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="Email is required">
                <span class="label-input100">Email *</span>
                <input class="input100" type="text" name="email" value="{{ old('email') }}" placeholder="Email...">
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
                <span class="label-input100">No. Handphone *</span>
                <input class="input100" type="text" name="hp" value="{{ old('hp') }}" placeholder="No. Handphone...">
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="Judul Pesan is required">
                <span class="label-input100">Judul Pesan *</span>
                <input class="input100" type="text" name="subject" value="{{ old('subject') }}" placeholder="Judul Pesan...">
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="Pesan is required">
                <span class="label-input100">Pesan</span><br><br>
                <textarea name="message" id="pesan" class="{{ $errors->has('message') ? 'is-invalid' : ''}}" placeholder="Isi Pesan..." cols="50" rows="5">{{ old('message') }}</textarea>
                <span class="focus-input100"></span>
            </div>
            <!-- <div class="container-login100-form-btn1">
            <div class="wrap-login100-form-btn1">
                <div class="login100-form-bgbtn"></div>
                <button type="submit" class="login100-form-btn1" style="color: white;">Submit</button>
                <a href="{{ url('/') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div> -->
            <div class="container-login100-form-btn1">
            <div class="contact100-form-checkbox mx-auto d-block">
                <div class="form-group">
					<div class="row">
						<div class="col-lg-6">
							<input type="text" name="capcha" class="form-control <?= (@$validation['capcha']) ? 'is-invalid' : '' ?>" placeholder="Kode Verifikasi">
							<div class="invalid-feedback"><?= @$validation['capcha']; ?></div>
						</div>
						<div class="col-lg-6">
							<div class="imgCaptcha">
								<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh">
									<img src="{{ url('create-captcha') }}" >
								</a>
							</div>
						</div>
					</div>
				</div>
            <!-- {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
            <span class="text-danger col-lg-3 col-form-label">{{ $errors->first('g-recaptcha-response') }}</span> -->
			</div>
                <div class="wrap-login100-form-btn1">
                    <div class="login100-form-bgbtn"></div>
                    <a class="login100-form-btn1" href="#" style="color: white;">Submit</a>
                </div>
                <div class="wrap-login100-form-btn1" style="border: 1px solid #afafaf;">
                    <div class="login100-form-bgbtn" style="background-color: white !important;"></div>
                    <a class="login100-form-btn1" href="#" style="color: grey;">Batal</a>
                </div>
            </div>
        </form>
    </div>
    <div class="login100-more">
        @include('page.img_right')
    </div>
</div>

<script type="text/javascript">
	var url = "{{ url('create-captcha') }}";
	$(document).ready(function(){
        $(document).on('click','.refreshCaptcha', function(){
			$('.imgCaptcha').empty();
			$('.imgCaptcha').html('<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh"><img src="'+url+'"></a>');
        });

    });
</script>
@endsection