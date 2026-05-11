<?php

use Illuminate\Support\Facades\Response;

Route::get('/create-captcha', 'Auth\LoginController@createCaptcha');

Route::get('/email', 'EmailDemo@index')->name('email');
Route::get('/email_demo', 'EmailDemo@demo')->name('demo');
Route::post('/email/send', 'EmailDemo@send');
Route::get('search', 'AutoCompleteController@index');
Route::get('autocomplete', 'AutoCompleteController@search');
Route::get('autocomplete2', 'AutoCompleteController@autocomplete2');
Route::get('autocomplete3', 'AutoCompleteController@autocomplete3');
Route::get('getprop', 'DepanController@getprop');
Route::get('getchart1', 'DepanController@getchart1')->name('getchart1');
Route::get('getchart2', 'DepanController@getchart2')->name('getchart2');
Route::get('getchart3', 'DepanController@getchart3')->name('getchart3');
Route::get('getchart4', 'DepanController@getchart4')->name('getchart4');
Route::get('Upload/ktr/{id}', 'UploadController@KTR');

Route::post('/pengajuan/areafetch', 'PengajuanController@areaFetch')->name('area');

Route::get('/registrasipelanggan', 'RegistrasiPelangganController@register')->name('register.pelanggan');
Route::post('/registrasipelanggan/store', 'RegistrasiPelangganController@store');
Route::post('/pengajuan/fetchParam', 'ParameterUjiController@fetchParam');
Auth::routes();
Route::get('/welcome', 'PageController@index')->name('welcome');
Route::get('/sop', 'PageController@sop');
Route::get('/services', 'PageController@services');
Route::get('/kontak', 'PageController@kontak');
Route::post('/kontak-store', 'PageController@kontakstore');
Route::get('/tracking/{id}', 'PageController@tracking');
Route::post('/trackingstore', 'PageController@trackingstore');
// Route::get('/testmail', function () {
// $beautymail = app()->make(Snowfire\Beautymail\Beautymail::class);
// $beautymail->send('mail.welcome', [], function ($message) {
// $message
// ->from('noreply@kemenperin.go.id')
// // ->to('virgilistiandev613@gmail.com', 'John Smith')
// ->subject('Welcome!');
// });
// });


Route::get('/tte/verif/{id}/{sample}', 'VerifController@verif');
Route::get('/tte/verif-adendum/{id}/{sample}', 'VerifController@verif_adendum');
Route::get('/tte/pdf-viewer/{filename}', function ($filename) {
	$path = base_path() . '/public/LHU/sign/' . $filename;

	// if (!file_exists($path)) {
	//     abort(404);
	// }

	// return response()->file($path, [
	//     'Content-Type' => 'application/pdf',
	//     'Content-Disposition' => 'inline; filename="' . $filename . '"'
	// ]);
	if (!file_exists($path)) {
		abort(404);
	}

	$content = file_get_contents($path);
	return Response::make($content, 200, [
		'Content-Type' => 'application/pdf',
		'Content-Disposition' => 'inline; filename="' . $filename . '"'
	]);
});

Route::get('/preview/{filename}', 'CetakController@preview');
Route::get('/LHU/pdf-viewer/{filename}', function ($filename) {
	$path = base_path() . '/public/LHU/preview/' . $filename;

	if (!file_exists($path)) {
		abort(404);
	}

	$content = file_get_contents($path);
	return Response::make($content, 200, [
		'Content-Type' => 'application/pdf',
		'Content-Disposition' => 'inline; filename="' . $filename . '"'
	]);
});
Auth::routes(['verify' => true]);
Route::group(['middleware' => ['auth', 'web']], function () {
	Route::get('Upload/{id}', 'UploadController@index');
	Route::post('Upload/store', 'UploadController@StoreUploadFile')->name('Upload.store');
	Route::post('Upload/storesert', 'UploadController@StoreUploadsert')->name('Upload.storesert');
	Route::post('Upload/storesert2', 'UploadController@StoreUploadsert2')->name('Upload.storesert2');
	Route::post('Upload/storekontrak', 'UploadController@storekontrak')->name('Upload.storekontrak');
	Route::get('Upload/lhu/{id}', 'UploadController@lhu');
	Route::get('Upload2/lhu/{id}', 'UploadController@lhu2');
	Route::get('Upload3/lhu/{id}', 'UploadController@lhu3');
	Route::get('Upload/ttd/{id}', 'UploadController@ttd');
	Route::post('Upload/storettd', 'UploadController@StoreUploadFilettd');
	Route::get('Upload/adendum/{id}', 'UploadController@adendum');

	Route::post('Upload/store2', 'UploadController@StoreUploadFile2');
	Route::post('Upload/store21', 'UploadController@StoreUploadFile21');
	Route::post('Upload/store/adendum', 'UploadController@StoreUploadFileAdendum');
	Route::get('photo', 'UploadController@photo')->name('photo');
	Route::get('Upload/bb/{id}', 'UploadController@bb');
	Route::post('Upload/store3', 'UploadController@StoreUploadFile3')->name('Upload.store3');
	Route::post('Upload/store33', 'UploadController@StoreUploadFile33')->name('Upload.store33');
	Route::post('Upload/store4', 'UploadController@StoreUploadFile4')->name('Upload.store4');

	Route::post('Upload/store5', 'UploadController@StoreUploadFile5')->name('Upload.store5');
	Route::post('Upload/store6', 'UploadController@StoreUploadFile6')->name('Upload.store6');

	Route::post('Upload/store7', 'MigrasiController@upload')->name('Upload.store7');

	Route::post('/pengajuan/upload_bill', 'DataPengajuanController@upload_bill');

	Route::get('/', 'HomeController@index')->name('home');
	Route::get('notfound/', 'NotFoundController@index')->name('NotFound');
	Route::get('/logout', 'Auth\LoginController@logout');

	///Pengajuan Pengujian
	Route::get('/pengajuan', 'PengajuanController@index')->name('pengajuan');
	Route::post('/pengajuan/store', 'PengajuanController@simpan');
	Route::post('/pengujian/updatedata', 'PengajuanController@updatedata');
	Route::post('/pengujian/updatedata2', 'PengajuanController@updatedata2');
	Route::post('/pengujian/updatedata2adendum', 'PengajuanController@updatedataadendum');

	Route::post('/pengajuan/getcontrak', 'PengajuanController@kontrakPelanggan');
	Route::post('/pengajuan/layananfetch', 'PengajuanController@layananFetch')->name('layanan_fetch');
	Route::post('/pengajuan/layananfetch2', 'PengajuanController@layananFetch2')->name('layanan_fetch2');
	Route::post('/pengajuan/layananfetch3', 'PengajuanController@layananFetch3')->name('layanan_fetch3');
	Route::post('/pengajuan/kategorifetch', 'PengajuanController@kategoriFetch')->name('kategori_fetch');
	Route::post('/pengajuan/kategorifetch2', 'PengajuanController@kategoriFetchlvl2')->name('kategori_fetch2');
	Route::post('/pengajuan/kategorifetch2single', 'PengajuanController@kategoriFetchlvl2single')->name('kategori_fetch2single');
	Route::get('/getLayanan2/{val}/{id}', 'DataPengajuanController@getLayanan');
	Route::get('/getLayananAdendum/{val}/{id}', 'DataPengajuanController@getLayananAdendum');

	///Pengajuan kalibrasi
	Route::get('/kalibrasi', 'Pengajuan3Controller@index')->name('kalibrasi');
	Route::post('/kalibrasi/store', 'Pengajuan3Controller@simpan');


	///Sertifikasi
	Route::get('/Sni', 'Pengajuan4Controller@sni')->name('Sni');
	Route::get('/Individu', 'Pengajuan4Controller@individu')->name('individu');
	Route::get('/Mutu', 'Pengajuan4Controller@index')->name('Sertifikasi');
	Route::get('/Industri', 'Pengajuan4Controller@industri')->name('industri');
	Route::post('/Sertifikasi/store', 'Pengajuan4Controller@simpan');
	Route::post('/Sertifikasi/store3', 'Pengajuan4Controller@simpan3');

	///Pelatihan
	//Route::get('/NTD', 'Pengajuan5Controller@NTD')->name('NTD');
	Route::get('/IDV', 'Pengajuan5Controller@IDV')->name('IDV');
	Route::get('/CPT', 'Pengajuan5Controller@CPT')->name('CPT');
	//Route::get('/LLN', 'Pengajuan5Controller@LLN')->name('LLN');
	Route::get('/Pelatihan', 'Pengajuan5Controller@index')->name('Pelatihan');
	Route::post('/Pelatihan/store', 'Pengajuan5Controller@simpan');


	///Inspeksi
	Route::get('/Inspeksi', 'Pengajuan6Controller@index')->name('Inspeksi');
	Route::post('/Inspeksi/store', 'Pengajuan6Controller@simpan');


	///Teknologi
	Route::get('/rekayasa', 'Pengajuan7Controller@index')->name('rekayasa');
	Route::post('/rekayasa/store', 'Pengajuan7Controller@simpan');


	///Konsultasi
	Route::get('/Konsultasi', 'Pengajuan8Controller@index')->name('Konsultasi');
	Route::post('/Konsultasi/store', 'Pengajuan8Controller@simpan');


	///Inkubator
	Route::get('/Inkubator', 'Pengajuan9Controller@index')->name('Inkubator');
	Route::post('/Inkubator/store', 'Pengajuan9Controller@simpan');

	///rancangbangun
	Route::get('/rancangbangun', 'Pengajuan13Controller@index')->name('Rancangbangun');
	Route::post('/rancangbangun/store', 'Pengajuan13Controller@simpan');


	///TI
	Route::get('/ti', 'Pengajuan12Controller@index')->name('ti');
	Route::post('/ti/store', 'Pengajuan12Controller@simpan');


	///jasa lainnya
	Route::get('/LL', 'Pengajuan11Controller@index')->name('LL');
	Route::post('/LL/store', 'Pengajuan11Controller@simpan');


	// param pengujian 01
	Route::get('/parameteruji/{id}', 'ParameterUjiController@chooseParam');
	Route::get('/parameterujiedit/{id}', 'ParameterUjiController@chooseParamedit');
	Route::get('/parameteruji/{id}/{kat}/{sample}', 'ParameterUjiController@chooseParam2');
	Route::get('/getLayanan/{id}/{kat}', 'ParameterUjiController@getLayanan');
	Route::get('/getHasil/{id}/{param}', 'ParameterUjiController@getLayanan2');
	Route::get('/getLayanansimponi/{id}/{kat}', 'ParameterUjiController@getLayanansimponi');
	Route::post('/getLayanansimponiPaket', 'ParameterUjiController@getLayanansimponiPaket');
	Route::post('/getPaket', 'ParameterUjiController@getPaket');
	Route::post('/parameteruji/cs', 'ParameterUjiController@updateCS');


	// param kalibrasi
	Route::get('/parameteruji3/{id}', 'ParameterUjiController@chooseParam3');
	Route::get('/parameteruji3edit/{id}', 'ParameterUjiController@chooseParam3v1');

	Route::get('/parameteruji3/{id}/{kat}/{sample}', 'ParameterUjiController@chooseParam4');
	Route::post('/parameteruji3/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji3/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji3/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji3/update', 'ParameterUjiController@updateHasilUji');


	// param Sertifikasi
	Route::get('/parameteruji4/{id}', 'ParameterUjiController@chooseParam5');
	Route::get('/parameteruji4edit/{id}', 'ParameterUjiController@chooseParam5');
	Route::post('/parameteruji4/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji4/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji4/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji4/update', 'ParameterUjiController@updateHasilUji');


	// param pelatihan
	Route::get('/parameteruji5/{id}', 'ParameterUjiController@chooseParam6');
	Route::get('/parameteruji5edit/{id}', 'ParameterUjiController@chooseParam6');
	Route::post('/parameteruji5/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji5/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji5/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji5/update', 'ParameterUjiController@updateHasilUji');

	//Inspeksi
	Route::get('/parameteruji6/{id}', 'ParameterUjiController@chooseParam7');
	Route::get('/parameteruji6edit/{id}', 'ParameterUjiController@chooseParam7');
	Route::post('/parameteruji6/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji6/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji6/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji6/update', 'ParameterUjiController@updateHasilUji');

	//rekayasa -> teknologi proses dan mesin
	Route::get('/parameteruji7/{id}', 'ParameterUjiController@chooseParam8');
	Route::get('/parameteruji7edit/{id}', 'ParameterUjiController@chooseParam8');
	Route::post('/parameteruji7/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji7/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji7/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji7/update', 'ParameterUjiController@updateHasilUji');

	//Konsultasi
	Route::get('/parameteruji8/{id}', 'ParameterUjiController@chooseParam9');
	Route::get('/parameteruji8edit/{id}', 'ParameterUjiController@chooseParam9');
	Route::post('/parameteruji8/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji8/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji8/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji8/update', 'ParameterUjiController@updateHasilUji');


	//Inlubator
	Route::get('/parameteruji9/{id}', 'ParameterUjiController@chooseParam10');
	Route::post('/parameteruji9/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji9/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji9/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji9/update', 'ParameterUjiController@updateHasilUji');


	//Inlubator
	Route::get('/parameteruji12/{id}', 'ParameterUjiController@chooseParam13');
	Route::post('/parameteruji12/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji12/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji12/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji12/update', 'ParameterUjiController@updateHasilUji');


	//TI
	Route::get('/parameteruji10/{id}', 'ParameterUjiController@chooseParam11');
	Route::post('/parameteruji10/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji10/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji10/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/parameteruji10/update', 'ParameterUjiController@updateHasilUji');


	//jasa lainya
	Route::get('/parameteruji11/{id}', 'ParameterUjiController@chooseParam12');
	Route::get('/parameteruji11edit/{id}', 'ParameterUjiController@chooseParam12');
	Route::post('/parameteruji11/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji11/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji11/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/parameteruji11/update', 'ParameterUjiController@updateHasilUji');


	Route::post('/parameteruji/store', 'ParameterUjiController@storeSelectedParam');
	Route::post('/parameteruji/del', 'ParameterUjiController@delSelectedParam');
	Route::post('/parameteruji/submit', 'ParameterUjiController@submitPengajuan');
	Route::post('/ParameterUji/update', 'ParameterUjiController@updateHasilUji');
	Route::post('/parameterUji/deleteParamByIdParam', 'ParameterUjiController@deleteParamByIdParam');
	Route::post('/parameterUji/volumeParamByIdParam', 'ParameterUjiController@volumeParamByIdParam');
	Route::post('/analis/deleteParamByIdParam', 'ParameterUjiController@delanalis');
	Route::post('/analis/akreditasi', 'ParameterUjiController@akreditasi');
	Route::post('/analis/subkon', 'ParameterUjiController@subkon');
	Route::post('/analis/akreditasi_analis', 'ParameterUjiController@akreditasi_analis');
	Route::post('/analis/subkon_analis', 'ParameterUjiController@subkon_analis');
	Route::post('/parameteruji/storekontrak', 'ParameterUjiController@storekontrak');
	Route::post('/analis/deleteattach', 'ParameterUjiController@delattach');

	Route::get('/parameterujis', 'ParameterUjisController@chooseParam');
	Route::get('/parameterujis/{id}/{kat}/{sample}', 'ParameterUjiController@chooseParam2');
	Route::post('/parameterujis/store', 'ParameterUjisController@storeSelectedParam');
	Route::post('/parameterujis/del', 'ParameterUjisController@delSelectedParam');
	Route::post('/parameterUjis/deleteParamByIdParam', 'ParameterUjisController@deleteParamByIdParam');


	//last revisi amiiin 10000X
	Route::post('/DataPengajuan2/store2', 'DataPengajuan2Controller@storeSelectedParam2')->name('store2');
	Route::post('/DataPengajuan2/submit2', 'DataPengajuan2Controller@submitPengajuan2');
	Route::post('/DataPengajuan2/reset', 'DataPengajuan2Controller@reset')->name('reset');
	Route::post('/DataPengajuan2/batal', 'DataPengajuan2Controller@batal')->name('batal_DataPengajuan2');

	Route::get('file-upload', 'FileUploadController@index');
	Route::post('file-upload/upload', 'FileUploadController@upload')->name('upload');
	Route::post('/pengajuan/del_sample', 'DataPengajuanController@delSample');
	Route::get('/sample/{id}', 'SampleController@chooseParam');
	Route::post('/sample/store', 'SampleController@storeSelectedParam');
	Route::post('/sample/del', 'SampleController@delSelectedParam');
	Route::post('/sample/submit', 'SampleController@submitPengajuan');
	Route::post('/sample/edit', 'SampleController@editsample');
	Route::post('/sample/editstore2', 'SampleController@editsample2');
	Route::post('/sample/edit3', 'Sample2Controller@editsample');
	Route::post('/pengajuan/del', 'DataPengajuanController@del2');
	Route::post('/pengujian/editstore3', 'SampleController@editSelectedParam2');
	Route::post('/pengujian/editstore4', 'SampleController@editSelectedParam3');

	///kalibrasi
	Route::post('/pengajuan3/del_sample', 'DataPengajuan3Controller@delSample');
	Route::get('/kalibrasi/{id}', 'Sample2Controller@chooseParam');
	Route::post('/kalibrasi/store2', 'Sample2Controller@storeSelectedParam');
	Route::post('/kalibrasi/editstore2', 'Sample2Controller@editSelectedParam');
	Route::post('/kalibrasi/editstore3', 'Sample2Controller@editSelectedParam2');
	Route::post('/kalibrasi/editstore4', 'Sample2Controller@editSelectedParamKalibrasi');
	Route::post('/kalibrasi/del', 'Sample2Controller@delSelectedParam');
	Route::post('/kalibrasi/submit', 'Sample2Controller@submitPengajuan');
	Route::get('/lhumanage', 'DataPengajuanController@lhuManage')->name('lhuManage');

	//Sertifikasi
	Route::post('/pengajuan4/del_sample', 'DataPengajuan4Controller@delSample');
	Route::get('/Sertifikasi/{id}', 'Sample3Controller@chooseParam');
	Route::post('/Sertifikasi/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/Sertifikasi/del', 'Sample3Controller@delSelectedParam');
	Route::post('/Sertifikasi/submit', 'Sample3Controller@submitPengajuan');

	//Pelatihan
	Route::get('/sample5/{id}', 'Sample3Controller@chooseParam6');
	Route::post('/sample5/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample5/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample5/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample5/submit', 'Sample3Controller@submitPengajuan');

	//Inspeksi
	Route::get('/sample6/{id}', 'Sample3Controller@chooseParam7');
	Route::post('/sample6/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample6/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample6/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample6/submit', 'Sample3Controller@submitPengajuan');

	//Rekayasa
	Route::get('/sample7/{id}', 'Sample3Controller@chooseParam7');
	Route::post('/sample7/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample7/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample7/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample7/submit', 'Sample3Controller@submitPengajuan');

	//Konsultasi
	Route::get('/sample7/{id}', 'Sample3Controller@chooseParam8');
	Route::post('/sample7/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample7/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample7/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample7/submit', 'Sample3Controller@submitPengajuan');

	//i
	Route::get('/sample8/{id}', 'Sample3Controller@chooseParam9');
	Route::post('/sample8/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample8/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample8/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample8/submit', 'Sample3Controller@submitPengajuan');

	//inkubator
	Route::get('/sample9/{id}', 'Sample3Controller@chooseParam10');
	Route::post('/sample9/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample9/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample9/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample9/submit', 'Sample3Controller@submitPengajuan');


	//TI
	Route::get('/sample11/{id}', 'Sample3Controller@chooseParam11');
	Route::post('/sample11/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample11/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample11/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample11/submit', 'Sample3Controller@submitPengajuan');

	//Jasa Lainya
	Route::get('/sample13/{id}', 'Sample3Controller@chooseParam13');
	Route::post('/sample13/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample13/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample13/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample13/submit', 'Sample3Controller@submitPengajuan');

	//Jasa Lainya
	Route::get('/sample12/{id}', 'Sample3Controller@chooseParam12');
	Route::post('/sample12/del_sample', 'DataPengajuan4Controller@delSample');
	Route::post('/sample12/store2', 'Sample3Controller@storeSelectedParam');
	Route::post('/sample12/del', 'Sample3Controller@delSelectedParam');
	Route::post('/sample12/submit', 'Sample3Controller@submitPengajuan');


	Route::get('/sample', 'DataPengajuanController@sample');
	Route::get('/samplein', 'DataPengajuanController@samplein');
	Route::get('/sampleon', 'DataPengajuanController@sampleon');

	// Broadcast::routes();
	Route::get('/billing', 'MappingController@tarif');
	Route::get('/chekbill', 'MappingController@billing');
	Route::get('/sink', 'MappingController@sink');
	Route::get('/mapping/{ID}', 'MappingController@index');

	Route::get('/kontrak', 'KontrakController@index');
	Route::post('/kontrak/store', 'KontrakController@simpan');
	Route::post('/kontrak/hapus', 'KontrakController@del');

	Route::get('/home', 'HomeController@index')->name('home');
	Route::get('/home/demo', 'HomeController@demo');
	Route::get('/home/demo2', 'HomeController@demo2');
	Route::get('/home/demo3', 'HomeController@demo3');
	Route::get('/demo', 'DemoController@index')->name('demo');

	Route::get('/depan', 'DepanController@index')->name('depan');
	Route::get('/depan/show/{id}', 'DepanController@show');
	Route::get('/certs', 'DepanController@index')->name('certs');
	Route::get('/nasional', 'DepanController@depan_admin')->name('nasional');
	//pengujian
	Route::get('/non-transaksi/pengujian', 'DepanController@depan1')->name('non-transaksi.pengujian');
	//kalibrasi
	Route::get('/non-transaksi/kalibrasi', 'DepanController@depan2')->name('non-transaksi.kalibrasi');
	//sertifikasi
	Route::get('/non-transaksi/sertifikasi', 'DepanController@depan3')->name('non-transaksi.sertifikasi');
	//pelatihan
	Route::get('/non-transaksi/pelatihan', 'DepanController@depan4')->name('non-transaksi.pelatihan');
	//inspeksi teknis
	Route::get('/non-transaksi/inspeksi-teknis', 'DepanController@depan5')->name('non-transaksi.inspeksi-teknis');
	//teknologi proses dan mesin
	Route::get('/non-transaksi/teknologi-proses-dan-mesin', 'DepanController@depan6')->name('non-transaksi.teknologi-proses-dan-mesin');
	//konsultansi
	Route::get('/non-transaksi/konsultansi', 'DepanController@depan7')->name('non-transaksi.konsultansi');
	//inkubator bisnis
	Route::get('/non-transaksi/inkubator-bisnis', 'DepanController@depan8')->name('non-transaksi.inkubator-bisnis');
	//teknologi informasi
	Route::get('/non-transaksi/teknologi-informasi', 'DepanController@depan9')->name('non-transaksi.teknologi-informasi');
	//jasa lainnya
	Route::get('/non-transaksi/jasa-lainnya', 'DepanController@depan10')->name('non-transaksi.jasa-lainnya');
	//rancang bangun
	Route::get('/non-transaksi/rancang-bangun', 'DepanController@depan11')->name('non-transaksi.rancang-bangun');
	//verifikasi
	Route::get('/non-transaksi/verifikasi', 'DepanController@depan12')->name('non-transaksi.verifikasi');
	//halal
	Route::get('/non-transaksi/halal', 'DepanController@depan13')->name('non-transaksi.halal');
	//Penyelenggara Uji Profisiensi
	Route::get('/non-transaksi/penyelenggara-uji-profisiensi', 'DepanController@depan14')->name('non-transaksi.penyelenggara-uji-profisiensi');
	//Produsen Bahan Acuan
	Route::get('/non-transaksi/produsen-bahan-acuan', 'DepanController@depan15')->name('non-transaksi.produsen-bahan-acuan');
	//Proyeksi Penerimaan
	Route::get('/non-transaksi/proyeksi-penerimaan', 'DepanController@proyeksi_penerimaan')->name('non-transaksi.proyeksi-penerimaan');

	//Route::get('/penerimaan', 'PenerimaanController@index')->name('penerimaan');
	Route::get('/users', 'UsersController@index')->name('user');
	// Route::get('/user/create', 'UsersController@index')->name('pelanggan');

	Route::get('/user/pelanggan', 'UsersController@pelanggan')->name('pelanggan');
	Route::get('/User/Profile', 'UsersController@Profile')->name('Profile');
	Route::post('/user/store', 'UsersController@simpan');
	Route::post('/user/update', 'UsersController@update');
	Route::post('/user/store2', 'UsersController@simpan2');
	Route::post('/user/update2', 'UsersController@update2');
	Route::post('/user/hapus', 'UsersController@del');
	Route::get('/user/session', 'UsersController@show');

	Route::get('/user/editprofile', 'UsersController@editProfileView');
	Route::post('/user/editprofile/edit', 'UsersController@editprofile');

	Route::get('/user/log-activity', 'UsersController@logActivity');
	Route::get('/user/get-login-logs', 'UsersController@getLoginLogs');

	Route::get('/notification-list', 'NotificationController@adminList');
	Route::get('/notification-list/ajax', 'NotificationController@adminListAjax');

	Route::get('/user/pusat-bantuan', 'UsersController@pusatBantuan');
	Route::post('/user/pusat-bantuan', 'UsersController@storePusatBantuan');
	Route::post('/user/pusat-bantuan/hapus', 'UsersController@delPusatBantuan');
	Route::post('/user/pusat-bantuan/close', 'UsersController@closePusatBantuan');

	Route::get('/user/pusat-bantuan/{id}', 'UsersController@pusatBantuanDetail');
	Route::post('/user/pusat-bantuan-detail', 'UsersController@storePusatBantuanDetail');
	Route::post('/user/pusat-bantuan-detail/hapus', 'UsersController@delPusatBantuanDetail');

	Route::get('/level', 'LevelController@index')->name('level');
	Route::get('/level/add', 'LevelController@add');
	Route::get('/level/add/{id}', 'LevelController@add');
	Route::post('/level/store', 'LevelController@simpan');
	Route::post('/level/hapus', 'LevelController@del');

	Route::get('/negara', 'NegaraController@index')->name('negara');
	Route::post('/negara/store', 'NegaraController@simpan');
	Route::post('/negara/hapus', 'NegaraController@del');

	Route::get('/provinsi', 'NegaraController@provinsi')->name('provinsi');
	Route::post('/provinsi/store', 'NegaraController@simpan_provinsi');
	Route::post('/provinsi/hapus', 'NegaraController@del_provinsi');

	Route::get('/kabupaten', 'NegaraController@kab')->name('kabupaten');
	Route::post('/kabupaten/store', 'NegaraController@simpan_kabupaten');
	Route::post('/kabupaten/hapus', 'NegaraController@del_kabupaten');

	Route::get('/jenis_pelanggan', 'JenisPelangganController@index')->name('jenis_pelanggan');
	Route::post('/jenis_pelanggan/store', 'JenisPelangganController@simpan');
	Route::post('/jenis_pelanggan/hapus', 'JenisPelangganController@del');

	Route::get('/pelanggan', 'PelangganController@index')->name('pelanggan');
	Route::post('/pelanggan/store', 'PelangganController@simpan');
	Route::post('/pelanggan/hapus', 'PelangganController@del');

	Route::get('/laboratorium', 'LabController@index')->name('laboratorium');
	Route::post('/laboratorium/store', 'LabController@simpan');
	Route::post('/laboratorium/hapus', 'LabController@del');

	Route::get('/kop_surat', 'KopSuratController@index')->name('kop_surat');
	Route::get('/kop_surat/list', 'KopSuratController@getList');
	Route::post('/kop_surat/store', 'KopSuratController@simpan');
	Route::post('/kop_surat/hapus', 'KopSuratController@del');

	Route::get('/isi_surat', 'IsiSuratController@index')->name('isi_surat');
	Route::get('/isi_surat/list', 'IsiSuratController@getList');
	Route::post('/isi_surat/store', 'IsiSuratController@simpan');
	Route::post('/isi_surat/hapus', 'IsiSuratController@del');

	Route::get('/keterangan_surat', 'KeteranganSuratController@index')->name('keterangan_surat');
	Route::get('/keterangan_surat/list', 'KeteranganSuratController@getList');
	Route::post('/keterangan_surat/store', 'KeteranganSuratController@simpan');
	Route::post('/keterangan_surat/hapus', 'KeteranganSuratController@del');

	Route::get('/wm', 'WatermarkController@index')->name('wm');
	Route::post('/wm/store', 'WatermarkController@simpan');
	Route::post('/wm/hapus', 'WatermarkController@del');

	Route::get('/judul', 'JudulController@index')->name('judul');
	Route::post('/judul/store', 'JudulController@simpan');
	Route::post('/judul/hapus', 'JudulController@del');

	Route::get('/footers', 'FootersController@index')->name('footers');
	Route::post('/footers/store', 'FootersController@simpan');
	Route::post('/footers/hapus', 'FootersController@del');

	Route::get('/logos', 'LogoController@index')->name('logos');
	Route::post('/logos/store', 'LogoController@simpan');
	Route::post('/logos/hapus', 'LogoController@del');

	Route::get('/footnote', 'FootnoteController@index')->name('footnote');
	Route::get('/footnote/list', 'FootnoteController@getList');
	Route::post('/footnote/store', 'FootnoteController@simpan');
	Route::post('/footnote/hapus', 'FootnoteController@del');

	Route::get('/acuan', 'AcuanController@index')->name('acuan');
	Route::post('/acuan/store', 'AcuanController@simpan');
	Route::post('/acuan/hapus', 'AcuanController@del');
	Route::get('/acuan/list', 'AcuanController@getList');
	Route::get('/acuan/list-dokumen', 'AcuanController@getListDokumen');

	Route::get('/ketelusuran', 'KetelusuranController@index')->name('ketelusuran');
	Route::post('/ketelusuran/store', 'KetelusuranController@simpan');
	Route::post('/ketelusuran/hapus', 'KetelusuranController@del');

	Route::get('/nama_alat', 'NamaAlatController@index')->name('nama_alat');
	Route::post('/nama_alat/store', 'NamaAlatController@simpan');
	Route::post('/nama_alat/hapus', 'NamaAlatController@del');

	Route::get('/ttd', 'TtdController@index')->name('ttd');
	Route::get('/ttd/list', 'TtdController@getList');
	Route::post('/ttd/store', 'TtdController@simpan');
	Route::post('/ttd/hapus', 'TtdController@del');

	Route::get('/parameter', 'ParamController@index')->name('parameter');
	Route::post('/parameter/store', 'ParamController@simpan');
	Route::post('/parameter/hapus', 'ParamController@del');

	Route::get('/paket_param_analis', 'PaketParamAnalisController@index')->name('paket_param_analis');
	Route::post('/paket_param_analis/store', 'PaketParamAnalisController@simpan');
	Route::post('/paket_param_analis/hapus', 'PaketParamAnalisController@del');

	Route::get('/paket_params', 'PaketParamController@index')->name('paket_params');
	Route::get('/paket_params/add', 'PaketParamController@tambah');
	Route::get('/paket_params/show/{id}', 'PaketParamController@show');
	Route::post('/paket_params/create_paket', 'PaketParamController@simpanPaket');
	Route::post('/paket_params/store', 'PaketParamController@simpan');
	Route::post('/paket_params/show', 'PaketParamController@getPaket');
	Route::post('/paket_params/hapus', 'PaketParamController@del');
	Route::post('/paket_params/hapus_param', 'PaketParamController@del_param');

	Route::get('/tarif_kemenkeu', 'TarifKemenkeuController@index')->name('tarif_kemenkeu');
	Route::post('/tarif_kemenkeu/store', 'TarifKemenkeuController@simpan');
	Route::post('/tarif_kemenkeu/hapus', 'TarifKemenkeuController@del');

	Route::get('/satuankerja', 'SatuanKerjaController@index')->name('satuankerja');
	Route::post('/satuankerja/store', 'SatuanKerjaController@simpan');
	Route::post('/satuankerja/hapus', 'SatuanKerjaController@del');
	Route::post('/satuankerja/update/survey', 'SatuanKerjaController@update_survey');

	Route::get('/survey/', 'SurveyController@index')->name('survey');
	Route::get('/isisurvey/{id}/{idpg}', 'SurveyController@isisurvey')->name('isisurvey');
	Route::post('/survey/store', 'SurveyController@simpan');
	Route::post('/survey/hapus', 'SurveyController@del');

	Route::get('/tte', 'TteController@index')->name('tte');
	Route::post('/tte/store', 'TteController@simpan');
	Route::post('/tte/store_adendum', 'TteController@simpan_adendum');
	Route::post('/tte/store_kwitansi', 'TteController@simpan_kwitansi');
	Route::post('/tte/hapus', 'TteController@del');

	Route::get('/simbol', 'SimbolController@index')->name('simbol');
	Route::post('/simbol/store', 'SimbolController@simpan');
	Route::post('/simbol/hapus', 'SimbolController@del');

	Route::get('/tembusan', 'TembusanController@index')->name('tembusan');
	Route::get('/tembusan/list', 'TembusanController@getList');
	Route::post('/tembusan/store', 'TembusanController@simpan');
	Route::post('/tembusan/hapus', 'TembusanController@del');

	Route::get('/isisurvey2/{id}/{idpg}', 'SurveyController@isisurvey2')->name('isisurvey2');
	Route::get('/isisurvey3/{id}/{idpg}', 'SurveyController@isisurvey3')->name('isisurvey2');

	Route::get('/survey-hasil', 'SurveyController@hasilSurvey');
	Route::get('/survey-hasil/{id}', 'SurveyController@hasilSurveyDetail');
	Route::get('/survey-hasil-cetak', 'SurveyController@cetakSurvey');

	Route::get('/question/{id}', 'SurveyController@question')->name('question');
	Route::post('/question/store', 'SurveyController@simpan_question');
	Route::post('/question/hapus', 'SurveyController@del_question');

	Route::get('/survey-preview/{id}', 'SurveyController@preview')->name('preview');
	Route::post('/simpan_answer', 'SurveyController@simpan_answer');

	Route::get('/choice/{id}', 'SurveyController@choice')->name('choice');
	Route::post('/choice/store', 'SurveyController@simpan_choice');
	Route::post('/choice/hapus', 'SurveyController@del_choice');

	Route::get('/kategori_km', 'KMController@kategori')->name('kategori_km');
	Route::post('/kategori_km/store_kat', 'KMController@simpan_kat')->name('kategori_km');
	Route::post('/kategori_km/hapus_kat', 'KMController@del_kat')->name('kategori_km');

	Route::get('/knowledge_management', 'KMController@index')->name('knowledge_management');
	Route::get('/knowledge_management/add', 'KMController@add');
	Route::get('/knowledge_management/add/{id}', 'KMController@add');
	Route::post('/knowledge_management/hapus', 'KMController@del');
	Route::post('/knowledge_management/hapus_img', 'KMController@del_img');
	Route::post('/knowledge_management/store', 'KMController@simpan');

	Route::get('/layanan', 'LayananController@index')->name('layanan');
	Route::post('/layanan/store', 'LayananController@simpan');
	Route::post('/layanan/hapus', 'LayananController@del');
	//untukview  pengujian 1
	Route::get('/DataPengajuan/all', 'DataPengajuanController@allindex')->name('DataPengajuan');
	Route::get('/DataPengajuan', 'DataPengajuanController@index')->name('DataPengajuan1');
	Route::get('/DataPengajuan/view/{id}', 'DataPengajuanController@view');
	Route::post('/DataPengajuan/deleteParamByIdParam', 'DataPengajuanController@deleteParamByIdParam');

	Route::post('/DataPengajuan/resetlhu', 'DataPengajuanController@resetlhu');
	Route::post('/DataPengajuan/resetlhuelektronik', 'DataPengajuanController@resetlhuelektronik');
	Route::post('/DataPengajuan/resetlhuadendum', 'DataPengajuanController@resetlhuadendum');
	Route::post('/DataPengajuan/resetlhuadendumelektronik', 'DataPengajuanController@resetlhuadendumelektronik');
	Route::post('/DataPengajuan/resetkwitansi', 'DataPengajuanController@resetkwitansi');

	//untuk view sampling 2
	Route::get('/DataPengajuan2', 'DataPengajuan2Controller@index')->name('DataPengajuan2');
	Route::get('/DataPengajuan2/lunas', 'DataPengajuan2Controller@lunas')->name('lunas');
	Route::get('/DataPengajuan2/belum', 'DataPengajuan2Controller@belum')->name('belum');
	Route::get('/DataPengajuan2/all', 'DataPengajuan2Controller@all')->name('all');
	Route::get('/DataPengajuan2/view/{id}', 'DataPengajuan2Controller@view');
	//untuk view  kalibrasi 3
	Route::get('/DataPengajuan3', 'DataPengajuan3Controller@index')->name('DataPengajuan3');
	Route::get('/DataPengajuan3/view/{id}', 'DataPengajuan3Controller@view');

	//untuk view  Sertifikasi 4
	Route::get('/DataPengajuan4', 'DataPengajuan4Controller@index')->name('DataPengajuan4');
	Route::get('/DataPengajuan4/view/{id}', 'DataPengajuan4Controller@view');

	//untuk view  pelatihan
	Route::get('/DataPengajuan5', 'DataPengajuan5Controller@index')->name('DataPengajuan5');
	Route::get('/DataPengajuan5/view/{id}', 'DataPengajuan5Controller@view');

	//untuk view  Inspeksi
	Route::get('/DataPengajuan6', 'DataPengajuan6Controller@index')->name('DataPengajuan6');
	Route::get('/DataPengajuan6/view/{id}', 'DataPengajuan6Controller@view');

	//untuk view  Teknologi Proses dan Mesin
	Route::get('/DataPengajuan7', 'DataPengajuan7Controller@index')->name('DataPengajuan7');
	Route::get('/DataPengajuan7/view/{id}', 'DataPengajuan7Controller@view');

	//untuk view  konsultasi
	Route::get('/DataPengajuan8', 'DataPengajuan8Controller@index')->name('DataPengajuan8');
	Route::get('/DataPengajuan8/view/{id}', 'DataPengajuan8Controller@view');

	//untuk view inkubator
	Route::get('/DataPengajuan9', 'DataPengajuan9Controller@index')->name('DataPengajuan9');
	Route::get('/DataPengajuan9/view/{id}', 'DataPengajuan9Controller@view');

	//untuk view Teknologi Informasi
	Route::get('/DataPengajuan10', 'DataPengajuan10Controller@index')->name('DataPengajuan10');
	Route::get('/DataPengajuan10/view/{id}', 'DataPengajuan10Controller@view');

	//untuk view Rancang Bangun
	Route::get('/DataPengajuan11', 'DataPengajuan11Controller@index')->name('DataPengajuan11');
	Route::get('/DataPengajuan11/view/{id}', 'DataPengajuan11Controller@view');

	//untuk view Jasa Lainya
	Route::get('/DataPengajuan12', 'DataPengajuan12Controller@index')->name('DataPengajuan12');
	Route::get('/DataPengajuan12/view/{id}', 'DataPengajuan12Controller@view');

	//untuk view litbangyasa
	Route::get('/DataPengajuan13', 'DataPengajuan13Controller@index')->name('DataPengajuan13');
	Route::get('/DataPengajuan13/view/{id}', 'DataPengajuan13Controller@view');

	//untuk view rbpi
	Route::get('/DataPengajuan14', 'DataPengajuan14Controller@index')->name('DataPengajuan14');
	Route::get('/DataPengajuan14/view/{id}', 'DataPengajuan14Controller@view');

	//untuk view Halal
	Route::get('/halal/biaya', 'DataPengajuan15Controller@view_biaya');
	Route::get('/halal/biaya/detail/{id}', 'DataPengajuan15Controller@view_biaya_detail');
	Route::post('/halal/biaya', 'DataPengajuan15Controller@store_biaya');
	Route::get('/halal/biaya/delete/{id}', 'DataPengajuan15Controller@delete_biaya');

	Route::post('/halal/ajuan', 'DataPengajuan15Controller@update_ajuan');

	Route::get('/halal/audit', 'DataPengajuan15Controller@view_audit');
	Route::get('/halal/audit/detail/{id}', 'DataPengajuan15Controller@view_audit_detail');
	Route::post('/halal/audit', 'DataPengajuan15Controller@store_jadwal_audit');
	Route::get('/halal/audit/delete/{id}', 'DataPengajuan15Controller@delete_jadwal_audit');

	Route::get('/halal/laporan', 'DataPengajuan15Controller@view_laporan');
	Route::get('/halal/laporan/detail/{id}', 'DataPengajuan15Controller@view_laporan_detail');
	Route::post('/halal/laporan', 'DataPengajuan15Controller@store_laporan');

	Route::get('/halal/invoice', 'DataPengajuan15Controller@view_invoice');
	Route::get('/halal/arsip', 'DataPengajuan15Controller@view_arsip');

	Route::get('/DataPengajuan/download/{file}/{nama_file}', 'DataPengajuanController@download');

	Route::post('/pengajuan/upd_status', 'DataPengajuanController@upd_status');
	Route::post('/pengajuan/upd_status_adendum', 'DataPengajuanController@upd_status_adendum');
	Route::post('/pengajuan4/upd_status', 'DataPengajuan4Controller@upd_status');

	Route::post('/pengajuan/upd_bayar', 'DataPengajuanController@updateBayar');
	Route::post('/pengajuan/updateBA', 'DataPengajuanController@updateBA');
	Route::post('/pengajuan/updateLAB', 'DataPengajuanController@updateLAB');
	Route::post('/pengajuan/updateLAB2', 'DataPengajuanController@updateLAB2');
	Route::post('/pengajuan/updateLABALL', 'DataPengajuanController@updateLABALL');
	Route::post('/pengajuan/updatePPC', 'DataPengajuanController@updatePPC');
	Route::post('/pengajuan/updatePPC2', 'DataPengajuanController@updatePPC2');
	Route::post('/pengajuan/insertJDW', 'DataPengajuanController@insertJDW');
	Route::post('/pengajuan/insertJDWRPT', 'DataPengajuanController@insertJDWRPT');
	Route::post('/pengajuan/updateRKW', 'DataPengajuanController@updateRKW');
	Route::post('/pengajuan/updateSERT', 'DataPengajuanController@updateST');
	Route::post('/pengajuan/updateKOOR', 'DataPengajuanController@updateKR');
	Route::post('/pengajuan/DLTPPC', 'DataPengajuanController@DLTPPC');
	Route::post('/pengajuan/CEKPPC', 'DataPengajuanController@CEKPPC');
	Route::post('/pengajuan/HASIL', 'DataPengajuanController@HASIL');
	Route::post('/pengajuan/HASIL2', 'DataPengajuanController@HASIL2');
	Route::post('/pengajuan/updateSPM', 'DataPengajuanController@updateSPM');
	Route::post('/pengajuan/updatenamattdpenawarang', 'DataPengajuanController@updateNamaTtdPenawaran');
	Route::post('/pengajuan/updateRekomendasiAlat', 'DataPengajuanController@updateRekomendasiAlat');
	Route::post('/pengajuan/unduhOrderExcel', 'DataPengajuanController@unduhOrderExcell');
	Route::post('/kalibrasi/unduhOrderExcel', 'DataPengajuanController@unduhOrderExcell2');
	Route::post('/sertifikasi/unduhOrderExcel', 'DataPengajuanController@unduhOrderExcell4');
	Route::post('/pengajuan/ttdlhu', 'DataPengajuanController@ttdlhu');



	Route::post('/pengajuan4/HASIL3', 'DataPengajuan4Controller@HASIL3');
	Route::post('/pengajuan3/HASIL3', 'DataPengajuan3Controller@HASIL3');
	Route::post('/pengajuan3/HASIL31', 'DataPengajuan3Controller@HASIL31');
	Route::post('/pengajuan3/HASIL32', 'DataPengajuan3Controller@HASIL32');
	//Route::post('/pengajuan3/HASIL32', 'DataPengajuan3Controller@HASIL32')
	Route::post('/pengajuan/HASIL3', 'DataPengajuanController@HASIL3');
	Route::post('/pengajuan/HASIL32', 'DataPengajuanController@HASIL32');
	Route::post('/pengajuan/HASIL33', 'DataPengajuanController@HASIL33');
	Route::post('/pengajuan/HASIL_keterangan', 'DataPengajuanController@HASIL_keterangan');
	Route::post('/pengajuan/HASILADENDUM', 'DataPengajuanController@HASILADENDUM');
	Route::post('/pengajuan/HASILALLADENDUM', 'DataPengajuanController@HASILALLADENDUM');
	Route::post('/pengajuan/HASILSAMPLEADENDUM', 'DataPengajuanController@HASILSAMPLEADENDUM');
	Route::post('/pengajuan/HASILSAMPLEALLADENDUM', 'DataPengajuanController@HASILSAMPLEALLADENDUM');
	//DLTPPC HSL
	//DLTPPC HSL

	Route::post('/pengajuan10/HASIL32', 'DataPengajuan10Controller@HASIL32');

	Route::get('/DataPengajuan/baru', 'DataPengajuanController@baru');
	Route::get('/DataPengajuan/pending', 'DataPengajuanController@pending');
	Route::get('/DataPengajuan/selesai', 'DataPengajuanController@selesai');
	Route::get('/DataPengajuan/tolak', 'DataPengajuanController@tolak');
	Route::get('/DataPengajuan/cert', 'DataPengajuanController@certs');


	Route::get('/DataPengajuan/sample', 'DataPengajuanController@sample');
	Route::get('/DataPengajuan/sampleon', 'DataPengajuanController@sampleon');
	Route::get('/DataPengajuan/samplein', 'DataPengajuanController@samplein');


	Route::get('/DataPengajuan/dataorder', 'DataPengajuanController@dataorder');


	Route::post('/pengajuan/gen_sample', 'DataPengajuanController@gensample');
	Route::post('/pengajuan/gen_sample_all', 'DataPengajuanController@gensampleall');

	Route::post('/pengajuan/gen_lhu', 'DataPengajuanController@genlhu2');
	Route::post('/kalibrasi/gen_lhu', 'DataPengajuan3Controller@genlhu2');
	Route::get('/jns_uji', 'DataPengajuanController@jns_uji')->name('jns_uji');
	Route::get('/jns_uji2', 'DataPengajuanController@jns_uji2')->name('jns_uji2');
	Route::post('/jns_uji/store', 'DataPengajuanController@simpan');
	Route::post('/jns_uji/hapus', 'DataPengajuanController@del');
	Route::post('/jns_uji/storetarget', 'DataPengajuanController@storetarget');
	Route::get('/jns_uji/listtarget/{id}', 'DataPengajuanController@listtarget');


	Route::get('/approval/{id}', 'DataPengajuanController@approval')->name('approval');
	Route::post('/approval/store', 'DataPengajuanController@simpan_appr');
	Route::post('/approval/store2', 'DataPengajuanController@simpan_appr2');
	Route::post('/approval/hapus', 'DataPengajuanController@del_appr');

	Route::post('/pengajuan/submission', 'DepanController@getDataRequest')->name('data_request');
	Route::post('/pengajuan/submission2', 'Depan2Controller@getDataRequest')->name('data_request2');
	Route::post('/pengajuan/submission3', 'DepanController@getDataRequest3')->name('data_request3');
	Route::post('/pengajuan/submission4', 'DepanController@getDataRequest4')->name('data_request4');
	Route::post('/pengajuan/submission_dashboard', 'DepanController@getDataRequestDashboardTotal')->name('data_request_dashboard_total');
	Route::post('/pengajuan/submission_dashboard_selesai', 'DepanController@getDataRequestDashboardTotalSelesai')->name('data_request_dashboard_total_selesai');
	Route::post('/pengajuan/submission_dashboard_sertifikat', 'DepanController@getDataRequestDashboardTotalSertifikat')->name('data_request_dashboard_total_sertifikat');
	Route::post('/pengajuan/submission_dashboard_sample', 'DepanController@getDataRequestDashboardTotalSample')->name('data_request_dashboard_total_sample');


	Route::post('/layanan/fetchLab', 'LayananController@fetchLab')->name('fetchLab');

	Route::get('/parameter_uji', 'ParameterUjiController@index')->name('parameter_uji');
	Route::post('/parameter_uji', 'ParameterUjiController@store');
	Route::post('/parameter_uji/delete', 'ParameterUjiController@delete');

	Route::get('/pengajuan/list', 'PengajuanController@listPengajuan');
	Route::get('/pengajuan/inputhasil/{id}', 'ParameterUjiController@getSelectedParam');

	Route::post('/pengajuan/inputhasil/store', 'ParameterUjiController@saveHasilUji');
	Route::post('/pengajuan/inputhasil/proses', 'ParameterUjiController@prosesHasilUji');

	Route::post('/pengajuan/inputhasil/update', 'ParameterUjiController@updateHasilUji');
	//Route::post('/pengajuan/inputhasil/update1', 'ParameterUjiController@updateHasilUji1');
	Route::post('/pengajuan/inputhasil/update2', 'ParameterUjiController@updateHasilUji2');

	Route::post('/pengajuan/updateanalis', 'ParameterUjiController@updateanalis');

	Route::post('/pengajuan/add/analis_param', 'ParameterUjiController@add_analis_param');
	Route::post('/pengajuan/reorder', 'ParameterUjiController@reorder');
	Route::post('/pengajuan/resetreorder', 'ParameterUjiController@resetreorder');
	Route::post('/pengajuan4/updateanalis', 'ParameterUjiController@updateaudit');
	Route::post('/pengajuan5/updateanalis', 'ParameterUjiController@updateauditPelatihan');
	Route::post('/pengajuan5/HASIL2', 'DataPengajuan5Controller@HASIL3');
	Route::post('/pengajuan11/HASIL3', 'DataPengajuan11Controller@HASIL3');

	Route::get('/cetak/barcode/{id}', 'CetakController@barcode');
	Route::post('/cetak/surat_penawaran', 'CetakController@surat_penawaran');
	Route::post('/cetak/kwitansi', 'CetakController@kwitansi');
	Route::get('/billing/{id2}/{id}', 'CetakController@billing');

	Route::post('simpan/preview', 'CetakController@Simpanpreview');

	Route::get('/form2/{id}/{jml}', 'CetakController@cetak');
	Route::get('/form3/cetakall/{id}/{jml}', 'CetakController@cetakall');
	Route::get('/form/{form_type}/{id}', 'CetakController@index');
	Route::get('/form4/{form_type}/{id}/{temp}', 'CetakController@GENT2');
	Route::get('/form3/{form_type}/{id}/{temp}', 'CetakController@GENT');
	Route::get('/form_adendum/{form_type}/{id}/{temp}', 'CetakController@GENTADENDUM');

	Route::get('/form5/{form_type}/{id}', 'Cetak2Controller@index');
	Route::get('/gabunganform51/{form_type}/{id}/{temp}', 'Cetak2Controller@gabunganGENT');
	Route::get('/gabunganform52/{form_type}/{id}/{temp}', 'Cetak2Controller@gabunganGENT2');
	Route::get('/form51/{form_type}/{id}/{temp}', 'Cetak2Controller@GENT');
	Route::get('/form52/{form_type}/{id}/{temp}', 'Cetak2Controller@GENT2');
	Route::get('/form53/{form_type}/{id}/{temp}', 'Cetak2Controller@GENT2');


	//sertifikasi
	Route::get('/form6/{form_type}/{id}', 'Cetak3Controller@index');
	Route::get('/form7/{form_type}/{id}', 'Cetak3Controller@GENT');
	//Route::get('/form/{form_type}/{id}/{kd', 'CetakController@genPDF')->name('pdf_download');
	Route::get('/form8/{form_type}/{id}', 'Cetak4Controller@index');
	Route::get('/form9/{form_type}/{id}', 'Cetak4Controller@GENT');


	Route::get('/kelola-biaya', 'BiayaController@index')->name('biaya_idx');
	Route::post('/kelola-biaya', 'BiayaController@store');
	Route::post('/kelola-biaya/delete', 'BiayaController@delete');

	Route::get('/kelola-target', 'TargetController@index')->name('biaya_idx');
	Route::post('/kelola-target', 'TargetController@store');
	Route::post('/kelola-target/delete', 'TargetController@delete');

	Route::get('/data-LSPro', 'LSProController@index')->name('data-LSPro');
	Route::post('/data-LSPro/update', 'LSProController@update');

	Route::get('/list-LSPro', 'LSProController@list')->name('list-LSPro');
	Route::post('/list-LSPro', 'LSProController@store2');
	Route::post('/list-LSPro/delete', 'LSProController@delete2');

	Route::get('/list-materi', 'MPelatihanController@index')->name('list-materi');
	Route::post('/list-materi', 'MPelatihanController@store2');
	Route::post('/list-materi/delete', 'MPelatihanController@delete2');

	Route::get('/list-pengajar', 'MPelatihanController@pengajar')->name('list-pengajar');
	Route::post('/list-pengajar', 'MPelatihanController@store2');
	Route::post('/update-pengajar', 'MPelatihanController@store2');
	Route::post('/list-pengajar/delete', 'MPelatihanController@delete2');

	Route::get('/pages', 'PagesController@index');
	Route::get('/pages/list', 'PagesController@list');
	Route::get('/pages/detail', 'PagesController@detail');
	Route::post('/pages/store', 'PagesController@store');
	Route::post('/pages/destroy', 'PagesController@destroy');
	Route::post('/pages/upload', 'PagesController@upload');

	Route::get('/manage-sop', 'SopController@index');
	Route::get('/manage-sop/list', 'SopController@list');
	Route::get('/manage-sop/detail', 'SopController@detail');
	Route::post('/manage-sop/store', 'SopController@store');
	Route::post('/manage-sop/destroy', 'SopController@destroy');
	Route::post('/manage-sop/upload', 'SopController@upload');

	Route::get('/tarif', "TarifsController@index");
	Route::post('/tarif/create', "TarifsController@create");
	Route::post('/tarif/delete', "TarifsController@delete");
	Route::post('/tarif/edit', "TarifsController@edit");
	Route::post('/tarif/edit_simponi', "TarifsController@edit_simponi");

	Route::get('/jenis_kimia', "JenisBahanKimiaController@index");
	Route::post('/jenis_kimia/create', "JenisBahanKimiaController@create");
	Route::post('/jenis_kimia/delete', "JenisBahanKimiaController@delete");
	Route::post('/jenis_kimia/update', "JenisBahanKimiaController@update");

	Route::get('/bahan_kimia', 'BahanKimiaController@index');
	Route::post('/bahan_kimia/create', 'BahanKimiaController@create');
	Route::post('/bahan_kimia/delete', 'BahanKimiaController@delete');
	Route::post('/bahan_kimia/edit', 'BahanKimiaController@edit');

	Route::get('/transaksi_bahan', "TransaksiBahanController@index");
	Route::post('/transaksi_bahan/create', "TransaksiBahanController@create");
	Route::post('/transaksi_bahan/delete', "TransaksiBahanController@delete");
	Route::post('/transaksi_bahan/edit', "TransaksiBahanController@edit");

	Route::get('/jenis_alat_dan_mesin', "JenisAlatDanMesinController@index");
	Route::post('/jenis_alat_dan_mesin/create', "JenisAlatDanMesinController@create");
	Route::post('/jenis_alat_dan_mesin/delete', "JenisAlatDanMesinController@delete");
	Route::post('/jenis_alat_dan_mesin/edit', "JenisAlatDanMesinController@edit");

	Route::get('/persediaan_alat_dan_mesin', 'PersediaanAlatDanMesinController@index');
	Route::post('/persediaan_alat_dan_mesin/create', 'PersediaanAlatDanMesinController@create');
	Route::post('/persediaan_alat_dan_mesin/delete', 'PersediaanAlatDanMesinController@delete');
	Route::post('/persediaan_alat_dan_mesin/edit', 'PersediaanAlatDanMesinController@edit');

	Route::get("/pemakaian_bahan", "TransaksiPemakaianBahanController@index");
	Route::post("/pemakaian_bahan/create", "TransaksiPemakaianBahanController@create");
	Route::post("/pemakaian_bahan/createv2", "TransaksiPemakaianBahanController@createv2");

	Route::get("/transaksi_alat_mesin", "TransaksiAlatDanMesinController@index");
	Route::post("/transaksi_alat_mesin/create", "TransaksiAlatDanMesinController@create");
	Route::post("/transaksi_alat_mesin/get_detail_alat", "TransaksiAlatDanMesinController@getDetailAlatDanMesin");

	Route::get("/laporan_transaksi_bahan_kimia", "LaporanTransaksiBahanController@index");
	Route::post("/laporan_transaksi_bahan_kimia/getreport", "LaporanTransaksiBahanController@getReport");
	Route::get("/laporan_transaksi_bahan_kimia/unduh_laporan", "LaporanTransaksiBahanController@unduhLaporan");
	Route::post("/laporan_transaksi_bahan_kimia/unduh_laporan_v2", "LaporanTransaksiBahanController@unduhLaporanv2");
	Route::post("/laporan_transaksi_bahan_kimia/unduh_laporan_v3", "LaporanTransaksiBahanController@unduhLaporanv3");


	Route::get("/jenis_tarif", "JenisTarifController@index");
	Route::post("/jenis_tarif/create", "JenisTarifController@create");
	Route::post("/jenis_tarif/delete", "JenisTarifController@delete");
	Route::post("/jenis_tarif/update", "JenisTarifController@update");

	Route::get("/transaksi_alat_mesin_v2", "TransaksiAlatDanMesinV2Controller@index");
	Route::post("/transaksi_alat_mesin_v2/create", "TransaksiAlatDanMesinV2Controller@create");
	Route::post("/transaksi_alat_mesin_v2/get_detail_alat", "TransaksiAlatDanMesinV2Controller@getDetailAlatDanMesin");

	Route::get("/transaksi_alat_mesin_v3", "TransaksiAlatDanMesinV3Controller@index");
	Route::post("/transaksi_alat_mesin_v3/create", "TransaksiAlatDanMesinV3Controller@create");
	Route::post("/transaksi_alat_mesin_v3/get_detail_alat", "TransaksiAlatDanMesinV3Controller@getDetailAlatDanMesin");
	Route::post("/transaksi_alat_mesin_v3/cek_keter_sediaan_alat", "TransaksiAlatDanMesinV3Controller@cekKeterSediaanAlat");

	Route::get("/transaksi_alat_mesin_v4", "TransaksiAlatDanMesinV4Controller@index");
	Route::get("/transaksi_alat_mesin_v4/order/{idPengajuan}", "TransaksiAlatDanMesinV4Controller@indexDgnOtomatisNomerOrder");
	Route::get("/transaksi_alat_mesin_v4/pengembalian/order/{idPengajuan}", "TransaksiAlatDanMesinV4Controller@indexDgnOtomatisNomerOrderPengembalian");
	Route::post("/transaksi_alat_mesin_v4/create", "TransaksiAlatDanMesinV4Controller@create");
	Route::post("/transaksi_alat_mesin_v4/get_detail_alat", "TransaksiAlatDanMesinV4Controller@getDetailAlatDanMesin");
	Route::post("/transaksi_alat_mesin_v4/cek_keter_sediaan_alat", "TransaksiAlatDanMesinV4Controller@cekKeterSediaanAlat");
	Route::post("/transaksi_alat_mesin_v4/daftar_alat_berdasarkan_tanggal", "TransaksiAlatDanMesinV4Controller@daftarAlatTanggaldanTanggalPengembalian");

	Route::get("/laporan_persediaan_peralatan", "LaporanPersediaanPeralatan@index");
	Route::post("/unduh_laporan_persediaan_peralatan", "LaporanPersediaanPeralatan@unduhLaporanPersediaan");

	Route::get("/laporan_persediaan_peralatan_v2", "LaporanPersediaanPeralatanV2@index");
	Route::post("/unduh_laporan_persediaan_peralatan_v2", "LaporanPersediaanPeralatanV2@unduhLaporanPersediaan");

	Route::get("/ketersediaan_ppc", "KetersediaanPpcController@index");
	Route::post("/ketersediaan_ppc/cari", "KetersediaanPpcController@cariKetersediaanPpc");

	Route::get("/cari_alat", "CariAlatDgnTanggaldanJenisController@index");
	Route::post("/cari_alat/get_ketersediaan", "CariAlatDgnTanggaldanJenisController@getKetersediaalAlat");

	Route::get("/cari_alat/tanggal/{tanggal}/{tanggalAkhir}", "CariAlatDgnTanggaldanJenisOtotmatisTanggalController@index");
	Route::post("/cari_alat/tanggal/get_ketersediaan", "CariAlatDgnTanggaldanJenisOtotmatisTanggalController@getKetersediaalAlat");

	Route::get("/cari_alat/tanggal/{tanggal}/{tanggalAkhir}/order/{no_order}", "CariAlatDgnTanggaldanJenisOtotmatisTanggalDanNoOrderController@index");
	Route::post("/cari_alat/tanggal/get_ketersediaan/order", "CariAlatDgnTanggaldanJenisOtotmatisTanggalDanNoOrderController@getKetersediaalAlat");

	Route::post("/import_tarif", "ImportDataTarifController@importDataTarifv2");

	Route::post("/pengajuan_tarif/create", "PengajuanTarifController@create");
	Route::post("/pengajuan_tarif/delete", "PengajuanTarifController@delete");
	Route::post("/pengajuan_tarif/edit", "PengajuanTarifController@edit");

	Route::get("/persetujuan_tarif", "PersetujuanTarifController@index");
	Route::post("/persetujuan_tarif/tolak", "PersetujuanTarifController@tolak");
	Route::post("/persetujuan_tarif/terima", "PersetujuanTarifController@terima");

	Route::get("/halaman_utama_alat", "DasboardAlatDanMesinController@index");

	Route::get('/kontrakv1', 'Depan2Controller@index');
	Route::get('/kontrakv1/{id_kontrak}', 'Depan2Controller@indexByKontrak');
	Route::post("/kontrakv1/simpan", "Depan2Controller@simpan");
	Route::post("/kontrakv1/approvebyr", "Depan2Controller@approvebyr");
	Route::post("/kontrakv1/downloadFile", "Depan2Controller@downloadFile");
	Route::post("/kontrakv1/ajukan", "Depan2Controller@ajukan");


	Route::get('/kontrakv2', 'KontrakControllerV2@index');
	Route::post("/kontrakv2/simpan", "KontrakControllerV2@simpan");
	Route::post("/kontrakv2/hapus", "KontrakControllerV2@hapus");
	Route::post("/kontrakv2/downloadFile", "KontrakControllerV2@downloadFile");
	Route::post("/kontrakv2/ajukan", "KontrakControllerV2@ajukan");

	Route::get("/pengajuan_kontrak", "PersetujuanKontrakController@index");
	Route::get("/pengajuan_kontrak/detail/{id_kontrak}", "PersetujuanKontrakController@detail");
	Route::post("/pengajuan_kontrak/approve", "PersetujuanKontrakController@approve");
	Route::post("/pengajuan_kontrak/cancel", "PersetujuanKontrakController@cancel");

	Route::get("/detailkontrak/{id_kontrak}", "DetailMonitoringKontrakController@index");
	Route::get("/detailkontrak/order/{id_pengajuan}", "DetailMonitoringKontrakController@detailOrder");

	Route::get("/logs", "LogController@index");

	Route::get("/adendum-lhu", "DepanController@adendum");
	Route::get('/DataPengajuan/adendum/{id}', 'DataPengajuanController@adendum');
	Route::post('/adendum-lhu/delete/{id}', 'DataPengajuanController@adendum_delete');
	Route::post('/adendum-lhu/sample/delete/{id}', 'DataPengajuanController@adendum_sample_delete');
	Route::post('/adendum/upload_ba_adendum', 'DataPengajuanController@upload_ba_adendum');

	Route::get("/lhus", "DepanController@lhu");

	Route::post('/dokumen/deleteById', 'UploadController@delDokumen');

	Route::patch('/notifications/{id}/read', 'NotificationController@readById');
	Route::get('/notifications/get_counts', 'NotificationController@getNotifCounts');
	Route::patch('/notifications/read_all', 'NotificationController@readAll');
	Route::get('/notifications', 'NotificationController@index');

	Route::put('/grk/verifikasi/{id}/insert-price', 'VerifikasiGrkController@insertPrice');
	Route::post('/grk/verifikasi/{id}/generate-ba-peninjau', 'VerifikasiGrkController@generateBaPeninjau');
	Route::post('/grk/verifikasi/{id}/upload-laporan-vv', 'VerifikasiGrkController@uploadLaporanVV');
	Route::post('/grk/verifikasi/{id}/upload-pernyataan-vv', 'VerifikasiGrkController@uploadPernyatanVV');
	Route::post('/grk/verifikasi/{id}/upload-tinjauan-mandiri', 'VerifikasiGrkController@uploadTinjauanMandiriDokumen');
	Route::post('/grk/verifikasi/{id}/insert-peninjau', 'VerifikasiGrkController@insertPeninjau');
	Route::get('/grk/verifikasi/{id}/remove-peninjau', 'VerifikasiGrkController@removePeninjau');
	Route::post('/grk/verifikasi/{id}/insert-verifikator', 'VerifikasiGrkController@insertVerifikator');
	Route::get('/grk/verifikasi/{id}/set-ketua-verifikator', 'VerifikasiGrkController@setKetuaVerifikator');
	Route::put('/grk/verifikasi/{id}/set-role-verificator', 'VerifikasiGrkController@setRoleVerificator');
	Route::post('/grk/verifikasi/{id}/add-witness', 'VerifikasiGrkController@addWitness');
	Route::get('/grk/verifikasi/{id}/surat-penugasan-verificator', 'VerifikasiGrkController@generateSuratTugasVerificator');
	Route::put('/grk/verifikasi/{id}/update-terms-verification', 'VerifikasiGrkController@updateTermsVerification');
	Route::get('/grk/verifikasi/{id}/remove-document', 'VerifikasiGrkController@removeDocument');
	Route::get('/grk/verifikasi/{id}/set-ketua-peninjau', 'VerifikasiGrkController@setKetuaPeninjau');
	Route::post('/grk/verifikasi/{id}/upload-request-perbaikan', 'VerifikasiGrkController@uploadReqPerbaikan');
	Route::post('/grk/verifikasi/{id}/upload-perbaikan', 'VerifikasiGrkController@uploadPerbaikanUser');
	Route::put('/grk/verifikasi/{id}/update-approval', 'VerifikasiGrkController@updateApproval');
	Route::post('/grk/verifikasi/{id}/generate-surat-tugas-peninjauan', 'VerifikasiGrkController@generateSuratPeninjau');
	Route::post('/grk/verifikasi/{id}/generate-surat-tugas', 'VerifikasiGrkController@generateSuratTugas');
	Route::post('/grk/verifikasi/{id}/verificator', 'VerifikasiGrkController@insertVerificator');
	Route::post('/grk/verifikasi/{id}/upload-sph-spk', 'VerifikasiGrkController@uploadSPKSPH');
	Route::post('/grk/verifikasi/{id}/update-urutan', 'VerifikasiGrkController@updateUrutan');
	Route::post('/grk/verifikasi/{id}/upload-documents', 'VerifikasiGrkController@uploadDocument');
	Route::get('/grk/verifikasi/{id}/export', 'VerifikasiGrkController@exportVerifikasiForm');
	Route::get('/grk/verifikasi', 'VerifikasiGrkController@index');
	Route::post('/grk/verifikasi', 'VerifikasiGrkController@store');
	Route::get('/grk/validasi', 'VerifikasiGrkController@indexValidasi');
	Route::post('/grk/validasi', 'VerifikasiGrkController@storeValidasi');

	Route::post('/grk/upd-status', 'GrkController@upd_status');
	Route::get('grk/view/{id}', 'GrkController@view');

	Route::post('analis/getLamp', 'DataPengajuan3Controller@getLamp');

	Route::get('/setting/lhu-kalibrasi', 'SettingController@settingLHUKalibrasi');
	Route::post('/setting/save-lhu-kalibrasi', 'SettingController@save_settingLHUKalibrasi');

	Route::get('/setting/survey-balai', 'SettingController@settingSurveyBalai');
	Route::post('/setting/save-survey-balai', 'SettingController@save_settingSurveyBalai');

	//for dashboard detail sample
	Route::get("/dashboard/sample-list", "DashboardDetailController@sample");
	Route::get("/dashboard/order-list", "DashboardDetailController@order");
	Route::get("/dashboard/pelanggan-list", "DashboardDetailController@Pelanggan");
	Route::get("/dashboard/nilai-pnbp/{kode}", "DashboardDetailController@NilaiPNBP");
	Route::get("/dashboard/plan-vs-actual", "DashboardDetailController@PlanVsActual");
	Route::get("/dashboard/sum-plan-vs-actual", "DashboardDetailController@SummaryPlanVsActual");
	Route::get("/dashboard/get-pnbp/{idsatker}", "DashboardDetailController@GetPNBP");
	Route::get("/dashboard/nilai-pnpb-by-satker/{idsatker}", "DashboardDetailController@NilaiPNBPbySatker");
	Route::get("/destroy-rpt-kalibrasi/{id}", "DashboardDetailController@destroy");
	Route::get("/order-detail/{kode}", "DashboardDetailController@OrderDetail");
	Route::get("/plg-detail/{kode}", "DashboardDetailController@OrderDetail3");
	Route::get("/order-detail", "DashboardDetailController@OrderDetail2");
	Route::post("/delete-data-api", "DashboardDetailController@delete_data_api");

	Route::get("/data-aplikasi", "DashboardDetailController@DataAplikasi");
	Route::post("/data-aplikasi-ajax", "DashboardDetailController@DataAplikasiAjax");
	Route::post("/data-aplikasi/send-to-api", "DashboardDetailController@sendToApi");

	// Proyeksi Penerimaan
	Route::get("/proyeksi-penerimaan", "DashboardDetailController@ProyeksiPenerimaan");
	Route::post("/proyeksi-penerimaan-ajax", "DashboardDetailController@ProyeksiPenerimaanAjax");
	Route::post("/proyeksi-penerimaan/send-to-api", "DashboardDetailController@sendToApiProyeksi");

	// API for filters
	Route::get("/api/get-satker", "DashboardDetailController@getApiSatker");
	Route::get("/api/get-jenis-pengujian", "DashboardDetailController@getApiJenisPengujian");

	//Master User Role
	Route::get("/user-role", "UserRoleController@index");
	Route::get("/user-role-create", "UserRoleController@create");
	Route::post("/user-role-store", "UserRoleController@store");
	Route::get("/user-role-read", "UserRoleController@read");
	Route::get("/user-role-edit/{id}", "UserRoleController@edit");
	Route::post("/user-role-update/{id}", "UserRoleController@update");
	Route::get("/user-role-destroy/{id}", "UserRoleController@destroy");
	//for SSO
	Route::get("/user-role-list/{userid}", "UserRoleController@GetUserRoleList");
	Route::get("/do-sso", "UserRoleController@ChangeRole");
	//end user role

	Route::post('/DataPengajuan5/setdiskon', 'DataPengajuan5Controller@set_diskon');
	Route::post('/DataPengajuan5/sethasilevaluasi', 'DataPengajuan5Controller@set_hasil_evaluasi');

	// Added by Asmud (temporary)
	Route::get('/mtarif', 'TarifController@index');
	Route::get('/mtarif/datatables', 'TarifController@Tarifdatatable');
	Route::get('/mtarifs', 'TarifController@simponi');
	Route::get('/mtarifall', 'TarifController@allsippt');
	Route::get('/mtarifaktivasi', 'TarifController@sipptaktivasi');
	Route::get('/mtarif/status/{id}', 'TarifController@status');
	Route::post('/mtarif/status', 'TarifController@statuspp');
	Route::post('/mtarif/update', 'TarifController@update');
	Route::post('/mtarif/store', 'TarifController@store');
	Route::post('/mtarif/delete', 'TarifController@delete');
	Route::post('/mtarif/import_xls', 'TarifController@import_xls');
	Route::get('/mtarif/activate/{ket}', 'TarifController@activate_tarif');

	Route::get('/mtarif2', 'AsTarifController@index');
	Route::post('/mtarif2/update', 'AsTarifController@update');
	Route::post('/mtarif2/store', 'AsTarifController@store');
	Route::post('/mtarif2/delete', 'AsTarifController@delete');
	Route::post('/mtarif2/import_xls', 'AsTarifController@import_xls');
	Route::get('/mtarif2/activate/{ket}', 'AsTarifController@activate_tarif');

	Route::get('/import-tarif/data', 'BluTarifController@getData');
	Route::get('/import-tarif', 'BluTarifController@index');
	Route::post('/import-tarif', 'BluTarifController@import');


	Route::post('/DataPengajuan5/setmateri', 'DataPengajuan5Controller@set_materi');
	Route::post('/DataPengajuan5/deletemateri', 'DataPengajuan5Controller@delete_materi');
	Route::post('/DataPengajuan5/setrundown', 'DataPengajuan5Controller@set_rundown');
	Route::post('/DataPengajuan5/deleterundown', 'DataPengajuan5Controller@delete_rundown');
	Route::post('/DataPengajuan5/setdokpelaksanaan', 'DataPengajuan5Controller@set_dok_pelaksanaan');
	Route::post('/DataPengajuan5/deletedokpelaksanaan', 'DataPengajuan5Controller@delete_dok_pelaksanaan');
	Route::post('/DataPengajuan5/uploadhasilevaluasi', 'DataPengajuan5Controller@upload_hasil_evaluasi');
	Route::post('/DataPengajuan5/uploadhasilevaluasi2', 'DataPengajuan5Controller@upload_hasil_evaluasi_2');
	Route::post('/DataPengajuan5/previewsertifikat', 'DataPengajuan5Controller@preview_sertifikat');

	Route::post('/DataPengajuan6/setdokpelaksanaan', 'DataPengajuan6Controller@set_dok_pelaksanaan');
	Route::post('/DataPengajuan7/setdokpelaksanaan', 'DataPengajuan7Controller@set_dok_pelaksanaan');

	Route::post('/DataPengajuan8/uploadhasilkonsultasi', 'DataPengajuan8Controller@upload_hasil_konsultasi');
	Route::post('/DataPengajuan8/uploadhasilkonsultasi2', 'DataPengajuan8Controller@upload_hasil_konsultasi_2');
	Route::post('/DataPengajuan5/cxstorepengajar', 'DataPengajuan5Controller@cx_store_pengajar');
	Route::post('/pengajuan/upd_status_kalab', 'DataPengajuanController@upd_status_kalab');
	Route::get('/setting/sertifikat-pelatihan/{id}', 'SettingController@sertifikat_pelatihan');
	Route::post('/setting/save-sertifikat-pelatihan', 'SettingController@save_sertifikat_pelatihan');
	Route::get('/certificate', 'PageController@check_certificate');
	Route::post('/DataPengajuan5/cxupdatetipepengajar', 'DataPengajuan5Controller@cx_update_tipe_pengajar');
	Route::post('/pengajuan/unduhOrderExcelKonsultasi', 'DataPengajuanController@unduhOrderExcell');

	Route::post('/list-materi/store-dok', 'MPelatihanController@store_dok');
	Route::get('/list-materi/get-dok', 'MPelatihanController@get_dok');
	Route::post('/list-materi/delete-dok', 'MPelatihanController@delete_dok');
	Route::post('/list-materi/delete-materi', 'MPelatihanController@delete_materi');

	Route::post('Upload/simponi', 'UploadController@Storesimponi')->name('Upload.simponi');
	Route::post('cek/simponi', 'UploadController@Checksimponi')->name('Cek.simponi');
	Route::get('/cetak/pelanggan', 'UsersController@Cetakpelanggan')->name('cetak.pelanggan');

	Route::get('/metode/{id}/show', 'MetodeController@show');
	Route::delete('/metode/{id}/delete', 'MetodeController@destroy');
	Route::get('/metode/{type}/data', 'MetodeController@getData');
	Route::get('/metode/list', 'MetodeController@getList');
	Route::put('/metode/{id}', 'MetodeController@update');
	Route::post('/metode/{type}', 'MetodeController@store');
	Route::get('/metode/{type}', 'MetodeController@index');

    Route::get("persyaratan-dokumen-sertifikasi", "PersyaratanDokumenSertifikasiController@index" );
    Route::get("persyaratan-dokumen-sertifikasi/data", "PersyaratanDokumenSertifikasiController@getData" );
    Route::post("persyaratan-dokumen-sertifikasi", "PersyaratanDokumenSertifikasiController@store" );
    Route::delete("persyaratan-dokumen-sertifikasi/{id}", "PersyaratanDokumenSertifikasiController@destroy");
    Route::get("persyaratan-dokumen-sertifikasi/{id}", "PersyaratanDokumenSertifikasiController@show");
    Route::put("persyaratan-dokumen-sertifikasi/{id}", "PersyaratanDokumenSertifikasiController@update");

});

Route::get("/forgetpassword", 'ForgotPasswordController@index');
Route::post("/forgetpassword", 'ForgotPasswordController@postEmail');
Route::get("/resetpassword/{token}", "ResetPasswordController@index");
Route::post("/resetpassword", "ResetPasswordController@updatePassword");
