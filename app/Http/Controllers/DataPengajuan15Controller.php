<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use Mail;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\DNS2D;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Firebase\JWT\JWT;

class DataPengajuan15Controller extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
        // $this->middleware('auth');

		// if(!Session::has('token') || $this->isTokenExpired()){
			$this->login();			
		// }
    }

	public function login(){
		try {
			// Mengirim permintaan POST menggunakan Laravel's HTTP client
			$response = Http::withHeaders([
				'Content-Type' => 'application/json'
			])->post('http://dev-lph-api.halal.go.id/auth/signin', [
				'userid' => 'riksaparadila202@gmail.com',
				'password' => 'ljkui1234567890'
			]);
			
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session

				$tampung = json_decode($response->body());
				$token = $tampung->payload->token;
				Session::put('token', $token);
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				throw new \Exception('Authentication failed: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during authentication: ' . $e->getMessage());
			// Anda bisa menambahkan pesan kesalahan ke session atau mengarahkan pengguna ke halaman error
			// Session::flash('error', 'Authentication failed. Please try again.');
		}		
	}

	private function isTokenExpired(){
		if(!Session::has('token')){
			return true;
		}
	
		$token = Session::get('token');
		try {
			$decoded = JWT::decode($token, new \Firebase\JWT\Key('your_secret_key', 'HS256'));
			$currentTime = time();
			$expirationTime = $decoded->exp;
	
			return $currentTime >= $expirationTime;
		} catch (\Exception $e) {
			Log::error('Error decoding token: ' . $e->getMessage());
			return true; // Treat as expired if decoding fails
		}
	}

	public function sihalal(){
		$id_satker = Session::get('_ID_SATKER');
		$satker = DB::table('tbl_satuankerja')->select('sihalal')->where('id_satker',$id_satker)->first();

		return $satker->sihalal;
	}

	public function view_biaya(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$sihalal = $this->sihalal();
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/data_list/10010/'.$sihalal);
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['list_data'] = $tampung['payload'];

				return view('halal.view_biaya', $data); // Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_biaya_detail($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// overview
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/reg/'.$id);
		
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON

					$data['list_data'] = $tampung['payload'];
					$data['factories'] = $tampung['payload']['factories'];
					$data['products'] = $tampung['payload']['products'];
					$data['pu'] = $tampung['payload']['pu'];
					$data['penyelia'] = $tampung['payload']['penyelia'];
					$data['documents'] = $tampung['payload']['documents'];
					unset($data['list_data']['factories']);
					unset($data['list_data']['products']);
					unset($data['list_data']['pu']);
					unset($data['list_data']['penyelia']);
					unset($data['list_data']['documents']);
					
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			// end overview
			
			// data biaya
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/costs?order_dir=asc&limit=10&id_reg='.$id);
		
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON
					$data['biaya'] = $tampung['payload'];
					
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			// end data biaya

			return view('halal.view_biaya_detail',$data);
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function store_biaya(Request $request){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Content-Type' => 'application/json',
			'Cookie' => '__bpjph_ct='.$token
		];

		$id_reg = $request->id_reg;
		$biaya = $request->biaya;
		$keterangan = $request->keterangan;
		$jumlah = $request->jumlah;

		try {
			// Mengirim permintaan POST menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->post('http://dev-lph-api.halal.go.id/api/v1/costs', [
				'id_reg' => $id_reg,
				'keterangan' => $keterangan,
				'qty' => $jumlah,
				'harga' => $biaya
			]);
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session

				return redirect()->back()->with('success', 'Data berhasil disimpan');
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function delete_biaya($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan DELETE menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->delete('http://dev-lph-api.halal.go.id/api/v1/costs/'.$id);
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session
				return redirect()->back()->with('success', 'Data berhasil dihapus');
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function update_ajuan(Request $request){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$sihalal = $this->sihalal();
		$headers = [
			'Content-Type' => 'application/json',
			'Cookie' => '__bpjph_ct='.$token
		];
		
		try {
			// Mengirim permintaan PUT menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->post('http://dev-lph-api.halal.go.id/api/v1/data_list/updatestatus', [
				'lph_mapped_id' => $sihalal,
				'reg_id' => $request->id_reg,
				'status' => 'ajuan'
			]);
			
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session
				return redirect()->back()->with('success', 'Data berhasil diubah');
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
			
	}

	public function view_audit(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$sihalal = $this->sihalal();
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/data_list/10010/'.$sihalal);
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['list_data'] = $tampung['payload'];

				return view('halal.view_audit', $data); // Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_audit_detail($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			//jadwal audit
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/audit_schedule?order_dir=asc&id_reg='.$id);

				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON

					$data['jadwal_audit'] = $tampung['payload'];
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			//end jadwal audit

			//overview
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/reg/'.$id);
		
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON

					$data['list_data'] = $tampung['payload'];
					$data['factories'] = $tampung['payload']['factories'];
					$data['products'] = $tampung['payload']['products'];
					$data['pu'] = $tampung['payload']['pu'];
					$data['penyelia'] = $tampung['payload']['penyelia'];
					$data['documents'] = $tampung['payload']['documents'];
					unset($data['list_data']['factories']);
					unset($data['list_data']['products']);
					unset($data['list_data']['pu']);
					unset($data['list_data']['penyelia']);
					unset($data['list_data']['documents']);
					
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			//end overview
			
			return view('halal.view_audit_detail', $data); // Mengembalikan tampilan dengan data
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function store_jadwal_audit(Request $request){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Content-Type' => 'application/json',
			'Cookie' => '__bpjph_ct='.$token
		];

		$id_reg = $request->id_reg;
		$jadwal_awal = $request->jadwal_awal;
		$jadwal_akhir = $request->jadwal_akhir;
		$jml_hari = $request->jml_hari;

		try {
			// Mengirim permintaan POST menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->post('http://dev-lph-api.halal.go.id/api/v1/audit_schedule', [
				'id_reg' => $id_reg,
				'jadwal_awal' => $jadwal_awal,
				'jadwal_akhir' => $jadwal_akhir,
				'jml_hari' => $jml_hari
			]);
			
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session

				return redirect()->back()->with('success', 'Data berhasil disimpan');
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Authentication failed: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during authentication: ' . $e->getMessage());
			// Anda bisa menambahkan pesan kesalahan ke session atau mengarahkan pengguna ke halaman error
			// Session::flash('error', 'Authentication failed. Please try again.');
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function delete_jadwal_audit($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Content-Type' => 'application/json',
			'Cookie' => '__bpjph_ct='.$token
		];

		try {
			// Mengirim permintaan POST menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->delete('http://dev-lph-api.halal.go.id/api/v1/audit_schedule/'.$id);
			
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Menyimpan token ke session

				return redirect()->back()->with('success', 'Data berhasil dihapus');
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Authentication failed: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during authentication: ' . $e->getMessage());
			// Anda bisa menambahkan pesan kesalahan ke session atau mengarahkan pengguna ke halaman error
			// Session::flash('error', 'Authentication failed. Please try again.');
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}
	
	public function view_invoice(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$sihalal = $this->sihalal();
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/invoice/'.$sihalal);
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['invoice'] = $tampung['payload'];
				
				return view('halal.view_invoice',$data);// Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_laporan(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$sihalal = $this->sihalal();
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/data_list/10010/'.$sihalal);
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['list_data'] = $tampung['payload'];

				return view('halal.view_laporan', $data); // Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				// throw new \Exception('Failed to retrieve data: ' . $response->status());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_laporan_detail($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			//laporan
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/audit_result?id_reg='.$id);
		
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON

					$data['laporan'] = $tampung['payload'];
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			//end laporan
			
			//overview
				// Mengirim permintaan GET menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/reg/'.$id);
		
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Mengambil data dari respons
					$tampung = $response->json(); // Mengonversi respons ke format JSON

					$data['list_data'] = $tampung['payload'];
					$data['factories'] = $tampung['payload']['factories'];
					$data['products'] = $tampung['payload']['products'];
					$data['pu'] = $tampung['payload']['pu'];
					$data['penyelia'] = $tampung['payload']['penyelia'];
					$data['documents'] = $tampung['payload']['documents'];
					unset($data['list_data']['factories']);
					unset($data['list_data']['products']);
					unset($data['list_data']['pu']);
					unset($data['list_data']['penyelia']);
					unset($data['list_data']['documents']);
					
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			//end overview

			return view('halal.view_laporan_detail', $data); // Mengembalikan tampilan dengan data
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			// dd($e->getMessage());
			return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function store_laporan(Request $request){
		// Mengatur header untuk permintaan
		$token = Session::get('token');

		$id_reg = $request->id_reg;
		$file = $request->file;
		$keterangan = $request->keterangan;
		$tgl_selesai = $request->tgl_selesai;

		if($file){

			$destinationPath = 'laporan_halal';
			$nama_file = $file->getClientOriginalName();
			$ext = $file->getClientOriginalExtension();
			$filename = time().$id_reg.'.'.$ext;
			$file->move($destinationPath,$filename);
			
			try {
				$headers = [
					'Cookie' => '__bpjph_ct='.$token
				];
				// Mengirim permintaan POST menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)
				->attach('file', file_get_contents(public_path($destinationPath.'/'.$filename)), $filename)
				->post('http://dev-lph-api.halal.go.id/api/v1/audit_result', [
					'id_reg' => $id_reg,
					'tgl_selesai' => $tgl_selesai,
					'keterangan' => $keterangan,
					'hasil_audit' => 'PR005'
				]);
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Menyimpan token ke session
	
					return redirect()->back()->with('success', 'Data berhasil disimpan');
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			} catch (\Exception $e) {
				// Menangani pengecualian
				\Log::error('Error during data retrieval: ' . $e->getMessage());
				// dd($e->getMessage());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		}else{
			try {
				$headers = [
					'Content-Type' => 'application/json',
					'Cookie' => '__bpjph_ct='.$token
				];
				// Mengirim permintaan POST menggunakan Laravel's HTTP client
				$response = Http::withHeaders($headers)->post('http://dev-lph-api.halal.go.id/api/v1/audit_result', [
					'id_reg' => $id_reg,
					'tgl_selesai' => $tgl_selesai,
					'keterangan' => $keterangan,
					'hasil_audit' => 'PR005'
				]);
				
				// Memeriksa apakah respons berhasil
				if ($response->successful()) {
					// Menyimpan token ke session
	
					return redirect()->back()->with('success', 'Data berhasil disimpan');
				} else {
					// Menangani kesalahan jika respons tidak berhasil
					// throw new \Exception('Failed to retrieve data: ' . $response->status());
					return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
				}
			} catch (\Exception $e) {
				// Menangani pengecualian
				\Log::error('Error during data retrieval: ' . $e->getMessage());
				// dd($e->getMessage());
				return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
			}
		}
	}

	public function view_arsip(){
		return view('halal.view_arsip');
	}

    
}
