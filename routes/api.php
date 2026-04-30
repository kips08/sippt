<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('login', 'Api2Controller@login');

Route::post("/bayar","Api2Controller@post_bayar");

Route::group(['middleware' => ['auth:api']], function () {
    //kebutuhab
    Route::get('/list_satker', 'Api2Controller@get_satker2');
    Route::get('/list_negara', 'Api2Controller@get_negara2');
    Route::get('/list_provinsi', 'Api2Controller@get_provinsi2');
    Route::get('/list_kabupaten_kota/{id}', 'Api2Controller@get_kabupaten2');

    //kondisi
    Route::get('redundan', 'Api2Controller@redundan');
    Route::get('cek_simponi_100', 'Api2Controller@cek_simponi_100');
    Route::get('test/{id}', 'Api2Controller@test');
    Route::post("/cek_api","Api2Controller@cek_api");

    //01
    Route::get("/pengujian/{id}","Api2Controller@get_all_pengujian2");
    Route::post("/pengujian/insert/{id}","Api2Controller@post_pengujian2");
    Route::post("/pengujian/non_aktif/{id}","Api2Controller@post_nonaktif_pengujian2");

    //02 -> sampling dan pengujian

    //03
    Route::get("/kalibrasi/{id}","Api2Controller@get_all_kalibrasi2");
    Route::post("/kalibrasi/insert/{id}","Api2Controller@post_kalibrasi2");
    Route::post("/kalibrasi/non_aktif/{id}","Api2Controller@post_nonaktif_kalibrasi2");

    //04 -> sampling dan kalibrasi

    //05
    Route::get("/sertifikasi/{id}","Api2Controller@get_all_sertifikasi2");
    Route::post("/sertifikasi/insert/{id}","Api2Controller@post_sertifikasi2");
    Route::post("/sertifikasi/non_aktif/{id}","Api2Controller@post_nonaktif_sertifikasi2");

    //06
    Route::get("/pelatihan/{id}","Api2Controller@get_all_pelatihan2");
    Route::post("/pelatihan/insert/{id}","Api2Controller@post_pelatihan2");
    Route::post("/pelatihan/non_aktif/{id}","Api2Controller@post_nonaktif_pelatihan2");

    //07
    Route::get("/inspeksi/{id}","Api2Controller@get_all_inspeksiteknis2");
    Route::post("/inspeksi/insert/{id}","Api2Controller@post_inspeksiteknis2");
    Route::post("/inspeksi/non_aktif/{id}","Api2Controller@post_nonaktif_inspeksiteknis2");

    //08
    Route::get("/teknologiproses/{id}","Api2Controller@get_all_teknologiproses2");
    Route::post("/teknologiproses/insert/{id}","Api2Controller@post_teknologiproses2");
    Route::post("/teknologiproses/non_aktif/{id}","Api2Controller@post_nonaktif_teknologiproses2");

    //09
    Route::get("/konsultasi/{id}","Api2Controller@get_all_konsultasi2");
    Route::post("/konsultasi/insert/{id}","Api2Controller@post_konsultasi2");
    Route::post("/konsultasi/non_aktif/{id}","Api2Controller@post_nonaktif_konsultasi2");

    //10
    Route::get("/inkubasi/{id}","Api2Controller@get_all_inkubator2");
    Route::post("/inkubasi/insert/{id}","Api2Controller@post_inkubator2");
    Route::post("/inkubasi/non_aktif/{id}","Api2Controller@post_nonaktif_inkubator2");

    //11
    Route::get("/ti/{id}","Api2Controller@get_all_ti2");
    Route::post("/ti/insert/{id}","Api2Controller@post_ti2");
    Route::post("/ti/non_aktif/{id}","Api2Controller@post_nonaktif_ti2");

    //12
    Route::get("/lainnya/{id}","Api2Controller@get_all_lainnya2");
    Route::post("/lainnya/insert/{id}","Api2Controller@post_jasalainnya2");
    Route::post("/lainnya/non_aktif/{id}","Api2Controller@post_nonaktif_jasalainnya2");

    //13 -> litbangyasa

    //14 -> rbpi
    
    //15 = rancang bangun
    Route::get("/rbpi/{id}","Api2Controller@get_all_rbpi2");
    Route::post("/rbpi/insert/{id}","Api2Controller@post_rbpi2");
    Route::post("/rbpi/non_aktif/{id}","Api2Controller@post_nonaktif_rbpi2");

    //16 = penyelenggara uji Profisiensi
    Route::get("/uji_profisiensi/{id}","Api2Controller@get_all_ujip2");
    Route::post("/uji_profisiensi/insert/{id}","Api2Controller@post_ujip2");
    Route::post("/uji_profisiensi/non_aktif/{id}","Api2Controller@post_nonaktif_ujip2");
    
    //17 = produsen bahan acuan
    Route::get("/produsen_bahan_acuan/{id}","Api2Controller@get_all_pba2");
    Route::post("/produsen_bahan_acuan/insert/{id}","Api2Controller@post_pba2");
    Route::post("/produsen_bahan_acuan/non_aktif/{id}","Api2Controller@post_nonaktif_pba2");
    
    // //18 = sertifikasi mutu
    // Route::get("/sertifikasi_mutu/{id}","Api2Controller@get_all_smutu2");
    // Route::post("/sertifikasi_mutu/insert/{id}","Api2Controller@post_smutu2");
    // Route::post("/sertifikasi_mutu/non_aktif/{id}","Api2Controller@post_nonaktif_smutu2");
    
    // //19 = sertifikasi hijau
    // Route::get("/sertifikasi_hijau/{id}","Api2Controller@get_all_shijau2");
    // Route::post("/sertifikasi_hijau/insert/{id}","Api2Controller@post_shijau2");
    // Route::post("/sertifikasi_hijau/non_aktif/{id}","Api2Controller@post_nonaktif_shijau2");
    
    // //20 = sertifikasi profesi
    // Route::get("/sertifikasi_profesi/{id}","Api2Controller@get_all_sprofesi2");
    // Route::post("/sertifikasi_profesi/insert/{id}","Api2Controller@post_sprofesi2");
    // Route::post("/sertifikasi_profesi/non_aktif/{id}","Api2Controller@post_nonaktif_sprofesi2");
    
    // //21 = sertifikasi ekolabel
    // Route::get("/sertifikasi_ekolabel/{id}","Api2Controller@get_all_sekolabel2");
    // Route::post("/sertifikasi_ekolabel/insert/{id}","Api2Controller@post_sekolabel2");
    // Route::post("/sertifikasi_ekolabel/non_aktif/{id}","Api2Controller@post_nonaktif_sekolabel2");
    
    // //22 = sertifikasi skem
    // Route::get("/sertifikasi_skem/{id}","Api2Controller@get_all_skem2");
    // Route::post("/sertifikasi_skem/insert/{id}","Api2Controller@post_skem2");
    // Route::post("/sertifikasi_skem/non_aktif/{id}","Api2Controller@post_nonaktif_skem2");
    
    // //23 = sertifikasi haccp
    // Route::get("/sertifikasi_haccp/{id}","Api2Controller@get_all_shaccp2");
    // Route::post("/sertifikasi_haccp/insert/{id}","Api2Controller@post_shaccp2");
    // Route::post("/sertifikasi_haccp/non_aktif/{id}","Api2Controller@post_nonaktif_shaccp2");
    
    // //24 = sertifikasi k3
    // Route::get("/sertifikasi_k3/{id}","Api2Controller@get_all_sk32");
    // Route::post("/sertifikasi_k3/insert/{id}","Api2Controller@post_sk32");
    // Route::post("/sertifikasi_k3/non_aktif/{id}","Api2Controller@post_nonaktif_sk32");
    
    // //25 = sertifikasi lingkungan
    // Route::get("/sertifikasi_lingkungan/{id}","Api2Controller@get_all_slingkungan2");
    // Route::post("/sertifikasi_lingkungan/insert/{id}","Api2Controller@post_slingkungan2");
    // Route::post("/sertifikasi_lingkungan/non_aktif/{id}","Api2Controller@post_nonaktif_slingkungan2");
    
    // //26 = sertifikasi keamanan pangan
    // Route::get("/sertifikasi_keamanan_pangan/{id}","Api2Controller@get_all_skp2");
    // Route::post("/sertifikasi_keamanan_pangan/insert/{id}","Api2Controller@post_skp2");
    // Route::post("/sertifikasi_keamanan_pangan/non_aktif/{id}","Api2Controller@post_nonaktif_skp2");
    
    //27 = verifikasi tkdn ====> 18
    Route::get("/verifikasi/{id}","Api2Controller@get_all_vtkdn2");
    Route::post("/verifikasi/insert/{id}","Api2Controller@post_vtkdn2");
    Route::post("/verifikasi/non_aktif/{id}","Api2Controller@post_nonaktif_vtkdn2");
    
    // //28 = verifikasi grk
    // Route::get("/verifikasi_grk_nek/{id}","Api2Controller@get_all_vgrk2");
    // Route::post("/verifikasi_grk_nek/insert/{id}","Api2Controller@post_vgrk2");
    // Route::post("/verifikasi_grk_nek/non_aktif/{id}","Api2Controller@post_nonaktif_vgrk2");
    
    // //29 = verifikasi ekolabel
    // Route::get("/verifikasi_ekolabel/{id}","Api2Controller@get_all_vekolabel2");
    // Route::post("/verifikasi_ekolabel/insert/{id}","Api2Controller@post_vekolabel2");
    // Route::post("/verifikasi_ekolabel/non_aktif/{id}","Api2Controller@post_nonaktif_vekolabel2");
    
    //30 = halal ====> 19
    Route::get("/halal/{id}","Api2Controller@get_all_halal2");
    Route::post("/halal/insert/{id}","Api2Controller@post_halal2");
    Route::post("/halal/non_aktif/{id}","Api2Controller@post_nonaktif_halal2");

    //proyeksi penerimaan
    Route::post("/proyeksi_penerimaan/insert/{id}","Api2Controller@post_proyeksi_penerimaan");

});

// Cronjob: kirim data tbl_uji_kalibrasi (transaksi) ke API dashboard BSKJI
Route::get("/send-to-dashboard-transaksi", "Api2Controller@sendToApiTbl");
// Cronjob: kirim data rpt_uji_kalibrasi (api/upload) ke API dashboard BSKJI
Route::get("/send-to-dashboard-non-transaksi", "Api2Controller@sendToApiRpt");


//Route::post("/import_tarif","ImportDataTarifController@importDataTarif");
