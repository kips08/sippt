<?php
   header('Content-Type: text/html; charset=ISO-8859-1');
?>
<html>
<head>
<meta charset="utf-8"><!-- Your HTML file can still use UTF-8-->
  	<style type="text/css">
		*{
			box-sizing: border-box;
		}

		body{
			margin: 0px;
		}
		* {
            font-family: Verdana, Arial, sans-serif;
        }
		table{
			width: 100%;
			margin-left: 15px;
			border-collapse: collapse;
			empty-cells: show;
		}
		table#header-rep{
			width: 100%;
			margin-left: -2px;
		}
		table#header-rep th {
			border-bottom: 2px solid black;
			border-left: none !important;
			border-right: none !important;
		}
		table tr td{
			font-size: 9pt;
			font-weight: normal;
			padding-left:5px;
			padding-right: 2px;
		}
		table tr th{
			font-size: 8pt;
			vertical-align: middle;
			text-align: center;
		}
		table tr{
			position: relative;
			margin-right: -20px;
		}
		#head_add{
			font-size: 6pt;
		}
		.text-en{
			font-style: italic;
			font-weight: normal;
		}
		.text-title{
			text-align: center;
			font-size: 14pt;
		}
		.info-text{
			vertical-align: top;
			height: 1%;
		}
		.info-text-right{
			text-align: right;
		}
		table#tabel-hasil{
			width: 90%;
			margin-left: 30px;
			padding: 10px;
		}
		table#tabel-hasil tr th{
			border: 1px solid black;
		}
		table#tabel-hasil tr td{
			border: 1px solid black;
			vertical-align: middle;
			text-align: center;
		}
		ul.a {
			list-style-position: outside;
		}
		ul.b {
		  list-style-position: inside;
		}
		ul.c {
			list-style-type: disc;
			list-style-position: outside;
			padding: 5px 0 5px 10px;
			margin-left:50px;
			line-height:28px;
			font-size:18px
		}
		ol.a {
		  list-style-position: outside;
		}
		ol.b {
		  list-style-position: inside;
		}
		ol.c {
			list-style-position: outside;
			padding: 5px 0 5px 10px;
			margin-left:50px;
			line-height:28px;
			font-size:18px
		}		
</style>
<body>
<?php
setlocale(LC_ALL, 'id-ID', 'id_ID');
$no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
$ket_sample				    = !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian : 0;
$acuan				        = !empty($sample->acuan)? $sample->acuan : 0;
$penerima_contoh		     = !empty($pengajuan->penerima_contoh)? $pengajuan->penerima_contoh : 0;
$company_pengusul 			= !empty($pengajuan->company_biaya)? $pengajuan->company_biaya: ''; 	
$id_satker		 			= !empty($pengajuan->id_satker)? $pengajuan->id_satker: ''; 
$kode 			            =  strtoupper($datasatker->KDSATKER); 
$nama 			            =  strtoupper($datasatker->nama_satker); 
$singkatan 			        =  !empty($datasatker->singkatan)? $datasatker->singkatan: ''; 
$alamat 			        =  strtoupper($datasatker->alamat); 
$email 			            = !empty($pengajuan->email)? $pengajuan->email: ''; 
$website 			        = !empty($pengajuan->website)? $pengajuan->website: ''; 
$alamat_company_pengusul 	= !empty($pengajuan->alamat_company_biaya)? $pengajuan->alamat_company_biaya: '';
$merek_sample 	= !empty($pengajuan->merek_sample)? $pengajuan->merek_sample: '';
$no_order 	= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: 0;
$nobilling 	= !empty($no_billing->kode_billing)? $no_billing->kode_billing: 0;
$tbl_bill = date_format(date_create($no_billing->tgl_jam_billing),'d-m-Y h:i:s');
$tbl_exp = date_format(date_create($no_billing->tgl_jam_expired_billing),'d-m-Y h:i:s');
if (is_null($tglbayar->tgl_bayar)){
$tbl_bayar = "-";	
}else{
$tbl_bayar = date_format(date_create($tglbayar->tgl_bayar),'d-m-Y h:i:s');
}

//dd($tbl_bayar);

$bayar_bayar = DB::table('tbl_bayar')->where('no_billing',$no_billing->kode_billing)->first();
if(!empty($bayar_bayar)){
	$ntpn = !empty($pengajuan->ntpn) ? $pengajuan->ntpn : $tglbayar->NTPN;
	$ntb = !empty($pengajuan->ntb) ? $pengajuan->ntb : $tglbayar->NTB;
	$bank_persepsi = !empty($pengajuan->bank_persepsi) ? $pengajuan->bank_persepsi : '';
	$channel_pembayaran = !empty($pengajuan->channel_pembayaran) ? $pengajuan->channel_pembayaran : '';
}else{
	$ntpn = '';
	$ntb = '';
	$bank_persepsi = '';
	$channel_pembayaran = '';
}
//dd($tbl_bayar);
$total_tagihan 	= 'Rp '.number_format($total_bayar,0,',','.');
$terbilang = App\Http\Controllers\DataPengajuanController::terbilang($total_bayar);
if($pengajuan->lunas == 1 && !empty($bayar_bayar)){
$status = "Lunas";
}else
{
$status = "Belum Bayar";	
}	
// dd(asset($kop));
 ?>

  <div id="header" style="height:70px;">  

  	<img alt="logo" src="<?php echo public_path($kop); ?>" style="width: 790px; height: 150px;margin-top: -50px;margin-left:-43px; background-color: white; vertical-align: middle;">
  
  </div>
  <div> 
  <p></p>
 <p></p>
 <br> 
 <br>
  <table>
  <tr>
   <td colspan="5">
	   <div class="text-title">
		<span class="text-id" >BUKTI PEMBUATAN TAGIHAN </span>	
		<br><span style="font-size: 13pt;" class="text-en">PENERIMAAN NEGARA BUKAN PAJAK (PNBP)</span>
			
		</div>
     </td>
	</tr>
  </table>
  </div>
 
  <div id="content"> 	
	<table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 4 px;padding-left:25 px">
	 <tr><td colspan="3"><p style="padding-right:20 px">Data Pembayaran Tagihan:</span></p></td></tr>
	   	<tr>		    
			<td width="30%" class="info-text info-text-left">Kode Billing </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$nobilling}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Tanggal Billing</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$tbl_bill}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Tanggal Kedaluwarsa</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$tbl_exp}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Tanggal Bayar</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$tbl_bayar}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Bank/Pos/Fintech Bayar </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$bank_persepsi}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Channel Bayar</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$channel_pembayaran}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Kementerian/Lembaga</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>019 - KEMENTERIAN PERINDUSTRIAN</div></td>
		</tr>
	   		<tr>		    
			<td width="30%" class="info-text info-text-left">Unit Eselon I</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>07 - Badan Standardisasi dan Kebijakan Jasa Industri</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Satuan Kerja</td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$kode}}-{{$nama}}</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Total Disetor </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$total_tagihan}}</div></td>
		</tr>	
		
		<tr>		    
			<td width="30%" class="info-text info-text-left">Status </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$status}}</div></td>
		</tr>
		
		<tr>		    
			<td width="30%" class="info-text info-text-left">NTB </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$ntb}}</div></td>
		</tr>
		
		<tr>		    
			<td width="30%" class="info-text info-text-left">NTPN </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$ntpn}}</div></td>
		</tr>
			
	   <tr><td colspan="3"><p style="padding-right:20 px">Detail Pembayaran Tagihan :<br>
        </p></td></tr>
		<?PHP
		if(!empty($param)){
		$i = 1;
		foreach($param as $p){
		$kriteria_uji 	= !empty($p->kriteria_uji)? $p->kriteria_uji : '';
		$harga 	= !empty($p->harga)? $p->harga : '';
        // $id_sample	= !empty($p->id_sample2)? $p->id_sample2 : '';
		// $kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
        // $ketket = !empty($kode_sample->ket_sample)? $kode_sample->ket_sample : '';	
		$keterangan	= $company_pengusul.'/'.$no_order.'/'.$merek_sample;
		echo '<tr>		    
			<td width="30%" class="info-text info-text-left">Jenis Setoran </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style="font-size: 10pt; font-weight: normal;">'.$kriteria_uji.'</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Kode Akun  </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style="font-size: 10pt; font-weight: normal;">Bidang Perindustrian</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Jumlah Setoran  </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style="font-size: 10pt; font-weight: normal;">'.'Rp '.number_format($harga,0,',','.').'</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Keterangan </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style="font-size: 10pt; font-weight: normal;">'.$keterangan.'</div></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left"></td>
			<td width="2%" class="info-text"></td>
			<td class="info-text"><div style="font-size: 10pt; font-weight: normal;"></div></td>
		</tr>';		
         $i++;
		 }
		}		
		?>
	</table>
	<table>	       
		<tr><td colspan="3"><p style="padding-right:10 px">Ketentuan pembayaran tagihan :<br>
		
		 <ol class="a">
		 <li>Pembayaran hanya dapat dilakukan sebelum tanggal kedaluwarsa. Jika tanggal kedaluwarsa telah tercapai, billing receipt ini tidak berlaku lagi, dan Anda diminta mengakses SIPPT untuk reject order tersebut agar mendapatkan hasil generate ulang billing dari bendahara.</li>
		 <li>Cara pembayaran dapat melalui berbagai macam payment channel seperti Over The Counter bank/pos persepsi, ATM,Internet Banking, EDC (sesuai dengan fasilitas yang dimiliki oleh bank/pos persepsi), dan Dompet Elektronik fintech.</li>
		 <li>Bawalah Bukti Pembuatan Tagihan (Billing Receipt) ini ke tempat-tempat yang telah disebutkan di atas. Kode referensi untuk pembayaran adalah kode billing sesuai yang tertera di dokumen ini.</li>
		 <li>Pastikan dokumen ini atau hasil cetakannya dibawa apabila Anda akan melakukan pembayaran.</li>
		 <li>Pastikan bahwa data detail pembayaran dalam dokumen ini sama dengan data yang tertera/tercantum ketika Anda akan melakukan pembayaran. Apabila terjadi ketidakcocokan data, teliti apakah kode billing yang Anda masukkan sudah sesuai.</li>
		 <li>Apabila pembayaran berhasil, Anda akan menerima informasi Bank/Pos/Fintect Bayar, Status Lunas, NTB dan NTPN di BUKTI PEMBUATAN TAGIHAN PNBP.</li>
		 <li>Simpanlah Tanda Bukti Setor/struk/BPN untuk dipergunakan sebagaimana mestinya.</li>
		 <li>Tata cara pembayaran dapat diakses pada website https://penerimaan-negara.info dan http://bit.ly/infobayarMPNG2 .</li>
		 <li>Untuk pertanyaan yang berkaitan dengan pembayaran dan status billing dapat menghubungi operator SIPPT melalui menu PUSAT BANTUAN.</li>
		 <li>Apabila mengalami gangguan pada generate billing di Aplikasi SIPPT atau membutuhkan bantuan, dapat menghubungi operator SIPPT melalui menu PUSAT BANTUAN.</li>
		</ol>
        </p></td></tr>			
	</table>
	<table>		
		<tr><td><p style="padding-right:10 px;text-align: center;">Tanda Bukti Setor/Bukti Penerimaan Negara (BPN) yang di dalamnya tercantum Nomor Transaksi Penerimaan Negara (NTPN) adalah dokumen sah yang merupakan bukti bahwa Anda telah melakukan pembayaran ke Kas Negara<br>Terima kasih atas kepercayaan anda menggunakan SIPPT
        </p></td></tr>
	</table>	
    </div>
</body>
</html>
