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
				'Content-Type' => 'application/json',
				'Cookie' => '__bpjph_ct=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyaWQiOiJyaWtzYXBhcmFkaWxhMjAyQGdtYWlsLmNvbSIsIm5hbWUiOiJyaWtzYSIsImlhdCI6MTc0MDk5MzUxNiwiZXhwIjoxNzQxMDAwNzE2LCJhdWQiOiJzaWhhbGFsLmJwanBoLmdvLmlkIiwiaXNzIjoic2loYWxhbC5icGpwaC5nby5pZCJ9.0RImVNYWNbY17dN9Ef_iQZZ2aJjJecmtNeFLImMwBRs; __bpjph_rt=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyaWQiOiJyaWtzYXBhcmFkaWxhMjAyQGdtYWlsLmNvbSIsIm5hbWUiOiJyaWtzYSIsImlhdCI6MTc0MDk5MzUxNiwiZXhwIjoxNzQxNTk4MzE2LCJhdWQiOiJzaWhhbGFsLmJwanBoLmdvLmlkIiwiaXNzIjoic2loYWxhbC5icGpwaC5nby5pZCJ9.siq0GFacm0g7pq5WfmqVLsrzQaTR8yuyk79gfHzn2ko'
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

	public function view_biaya(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/data_list/10010/9DAAA0D2-CCD4-471C-8FDB-6C2B38104281');
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['list_data'] = $tampung['payload'];

				return view('halal.view_biaya', $data); // Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				throw new \Exception('Failed to retrieve data: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			dd($e->getMessage());
			// return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_biaya_detail($id){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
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
				
				return view('halal.view_biaya_detail',$data);
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				throw new \Exception('Failed to retrieve data: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			dd($e->getMessage());
			// return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
		}
	}

	public function view_audit(){
		// Mengatur header untuk permintaan
		$token = Session::get('token');
		$headers = [
			'Cookie' => '__bpjph_ct='.$token
		];
	
		try {
			// Mengirim permintaan GET menggunakan Laravel's HTTP client
			$response = Http::withHeaders($headers)->get('http://dev-lph-api.halal.go.id/api/v1/data_list/10010/9DAAA0D2-CCD4-471C-8FDB-6C2B38104281');
	
			// Memeriksa apakah respons berhasil
			if ($response->successful()) {
				// Mengambil data dari respons
				$tampung = $response->json(); // Mengonversi respons ke format JSON

				$data['list_data'] = $tampung['payload'];

				return view('halal.view_audit', $data); // Mengembalikan tampilan dengan data
			} else {
				// Menangani kesalahan jika respons tidak berhasil
				throw new \Exception('Failed to retrieve data: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			dd($e->getMessage());
			// return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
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
					throw new \Exception('Failed to retrieve data: ' . $response->status());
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
					throw new \Exception('Failed to retrieve data: ' . $response->status());
				}
			//end overview
			
			return view('halal.view_audit_detail', $data); // Mengembalikan tampilan dengan data
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during data retrieval: ' . $e->getMessage());
			dd($e->getMessage());
			// return redirect()->back()->with('error', 'Failed to retrieve data. Please try again later.');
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
				throw new \Exception('Authentication failed: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during authentication: ' . $e->getMessage());
			// Anda bisa menambahkan pesan kesalahan ke session atau mengarahkan pengguna ke halaman error
			// Session::flash('error', 'Authentication failed. Please try again.');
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
				throw new \Exception('Authentication failed: ' . $response->status());
			}
		} catch (\Exception $e) {
			// Menangani pengecualian
			\Log::error('Error during authentication: ' . $e->getMessage());
			// Anda bisa menambahkan pesan kesalahan ke session atau mengarahkan pengguna ke halaman error
			// Session::flash('error', 'Authentication failed. Please try again.');
		}
	}

	public function view_laporan(){
		return view('halal.view_laporan');
	}

	public function view_invoice(){
		return view('halal.view_invoice');
	}

	public function view_arsip(){
		return view('halal.view_arsip');
	}

    
}
