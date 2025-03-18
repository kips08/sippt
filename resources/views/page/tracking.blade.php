@extends('layouts.public')
@section('title', 'Tracking')
@section('isi')
    <div class="container-login100">
        <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 wrap-login100 p-l-50 p-r-50 p-t-10 p-b-5">
            <h3 style="color:#1a9ed6;margin-bottom:10px">
                Tracking
            </h3>
            <div class="tracking_box text-center">
                <div class="beranda-layanan-box">
                    <h4><strong>Cek No Order</strong></h4><br>
                    <div class="layanan-divider"></div>
                    {{ csrf_field() }}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ url('/trackingstore') }} " method="POST">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <input name="noorder" id="from" type="text" class="form-control"
                                placeholder="Nomor Order" maxlength="30" autocomplete="off" required>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" name="capcha"
                                                class="form-control <?= @$validation['capcha'] ? 'is-invalid' : '' ?>"
                                                placeholder="Kode Verifikasi">
                                            <div class="invalid-feedback"><?= @$validation['capcha'] ?></div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="imgCaptcha">
                                                <a href="javascript:void(0)" class="refreshCaptcha"
                                                    title="Klik untuk refresh">
                                                    <img src="{{ url('create-captcha') }}">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                                <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span> -->
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-block btn-primary btn-lg btn-flat"
                                    style="min-height: 75px"><i class="fa fa-search"></i> CEK</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php
            use Carbon\Carbon;
            ?>
            @if (!empty($result))
                <div class="tracking_box text-center" style="margin-top: 5px">
                    <div class="beranda-layanan-box">
                        <h4><strong>Rincian Order</strong></h4><br>
                        <dl>
                            <dt>No. Order</dt>
                            <dd>{{ $result->no_berita_acara }}</dd>
                            <dt>Tanggal Pengajuan</dt>
                            <dd>{{ Carbon::parse($result->created_at)->day . '-' . Carbon::parse($result->created_at)->locale('id')->shortMonthName . '-' . Carbon::parse($result->created_at)->year }}
                            </dd>
                            <dt>Status Pengajuan</dt>
                            <dd>{{ $result->output }}</dd>
                            <dt>Tanggal Bayar</dt>
                            <dd><?php
                            if ($result->tgl_bayar == null) {
                                echo 'Belum Bayar';
                            } else {
                                $tgl = date('Y-m-d', strtotime($result->tgl_bayar));
                                echo Carbon::parse($tgl)->day . '-' . Carbon::parse($tgl)->locale('id')->shortMonthName . '-' . Carbon::parse($tgl)->year;
                            }
                            ?></dd>
                            <dt>Estimasi Tanggal Selesai</dt>
                            <dd><?php
                            if ($result->tgl_bayar == null) {
                                echo 'Harus Melakukan Pembayaran Terlebih Dahulu';
                            } else {
                                $spm = '+' . $result->spm . ' days'; // pendefinisian tanggal awal
                                $tgl = date('Y-m-d', strtotime($spm, strtotime($result->tgl_bayar)));
                                echo Carbon::parse($tgl)->day . '-' . Carbon::parse($tgl)->locale('id')->shortMonthName . '-' . Carbon::parse($tgl)->year;
                            }
                            ?></dd>
                        </dl>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-lg-7 col-md-12 col-sm-12 col-xs-12 login100-more">
            @include('page.img_right')
        </div>
    </div>
    <script type="text/javascript">
        var url = "{{ url('create-captcha') }}";
        $(document).ready(function() {
            $(document).on('click', '.refreshCaptcha', function() {
                $('.imgCaptcha').empty();
                $('.imgCaptcha').html(
                    '<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh"><img src="' +
                    url + '"></a>');
            });

        });
    </script>
@endsection
