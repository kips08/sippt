<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Session;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('auth');
    }

    public function index()
    {
		$akses = Session::get('_AKSES');
		//dd($akses);
        return View('userrole.index');
    }

    public function read()
    {
        $idsatker = Session::get('_ID_SATKER');
		$akses = Session::get('_AKSES');
		if(Session::get('_LEVEL_NAME') == 'Admin'){
        $UserRole=DB::table('tbl_role_permissions')->select('tbl_role_permissions.*','tbl_level.nama_level as rolename','users.name as Fullname','tbl_satuankerja.nama_satker as nama_satker')
                    ->join('users', 'users.id', '=', 'tbl_role_permissions.user_id')
                    ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')	
                    ->get();
		}else
        {
		$UserRole=DB::table('tbl_role_permissions')->select('tbl_role_permissions.*','tbl_level.nama_level as rolename','users.name as Fullname','tbl_satuankerja.nama_satker as nama_satker')
                    ->join('users', 'users.id', '=', 'tbl_role_permissions.user_id')
                    ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')	
                    ->where('tbl_satuankerja.id_satker',$idsatker)
                    ->get();	
		}			
        return View('userrole.read-user-role',compact('UserRole'));
    }

    public function GetUserRoleList($userid)
    {
        $UserRole=DB::table('tbl_role_permissions')->select('tbl_role_permissions.*','tbl_level.nama_level as rolename','users.name as Fullname','tbl_satuankerja.nama_satker as nama_satker')                    
                    ->join('users', 'users.id', '=', 'tbl_role_permissions.user_id')
                    ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id') 
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')					
                    ->where('tbl_role_permissions.user_id',$userid)
                    ->get();
					
		//dd($UserRole);			
        return response()->json($UserRole);        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $idsatker = Session::get('_ID_SATKER');
        $userList = DB::table('users')
        ->join('tbl_level','tbl_level.id','users.level')
       ->select('users.id AS id','users.name AS name','id_satker AS id_satker','users.username','tbl_level.nama_level')
       // ->join('tbl_satuankerja','tbl_satuankerja.id_satker','tbl_level.id_satker')
        ->where('tbl_level.id_satker',$idsatker)
        ->get();
		// dd($userList);
        $roleList = DB::table('tbl_level') 
                    //->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')					
                    ->where('tbl_level.id_satker',$idsatker)
                    ->get();
        return View('userrole.create-user-role',[
            'UserList' => $userList, 
            'RoleList' => $roleList
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = array(
            'user_id' => $request->user_id,
            'role_id'=> $request->role_id,
            'st'=> $request->st
        );
		//dd($request->user_id);
        $save = DB::table('tbl_role_permissions')->insert($data);

        return response()->json(['success'=>'data berhasil disimpan!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DB::table('tbl_role_permissions')->select('tbl_role_permissions.*','users.name as fullname','tbl_level.nama_level as rolename','users.id as user_id')
                        ->join('users','users.id','=','tbl_role_permissions.user_id')
                        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
                        ->where('tbl_role_permissions.id',$id)                        
                        ->first();

        $idsatker = Session::get('_ID_SATKER');
        $userList = DB::table('users')->select('users.*')
                    ->join('tbl_level','tbl_level.id','users.level')
                    ->select('users.id AS id','users.name AS name','id_satker AS id_satker','users.username','tbl_level.nama_level')
                    //->join('tbl_satuankerja','tbl_satuankerja.id_satker','tbl_level.id_satker')
                    ->where('tbl_level.id_satker',$idsatker)
                    ->get();
        $roleList = DB::table('tbl_level')
                   // ->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')					
                    ->where('tbl_level.id_satker',$idsatker)
                    ->get();
        return View('userrole.edit-user-role',[
            'UserList' => $userList, 
            'RoleList' => $roleList,
            'data'=> $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $cek = DB::table('tbl_role_permissions')
                ->where('tbl_role_permissions.id',$id)
                ->first();
        
        $data = array(
            'user_id' => $request->user_id,
            'role_id' => $request->role_id,
            'st' => $request->st
        );
        if($cek)
        {
            $save = DB::table('tbl_role_permissions')->where('id',  $id)->update($data);
            return response()->json(['success' => 'data berhasil disimpan!']);
        }
        else{
            return response()->json(['error' => 'data tidak ditemukan!']);
        }                
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cek = DB::table('tbl_role_permissions')
                ->where('tbl_role_permissions.id',$id)
                ->first();
        if($cek){
            $delete = DB::table('tbl_role_permissions')->where('id',  $id)->delete();
            return response()->json(['success' => 'data berhasil didelete!']);
        }
        else{
            return response()->json(['error' => 'data tidak ditemukan!']);
        }


    }

    public function ChangeRole(Request $request)
    {        
        $_roleid = $request->roleid;
        $_akses = $request->akses;
        $_level_name = $request->level_name;

        $role_id_before = Session::get('_ROLEID');        
        $akses_before = Session::get('_AKSES');
        Session::put('_ROLEID', $_roleid);
        Session::put('_AKSES', $_akses);
        Session::put('_LEVEL_NAME', $_level_name);
		//dd($_akses);
        Session::save();
        
		
		

        $role_id_after = Session::get('_ROLEID');        
        $akses_after = Session::get('_AKSES');


        if($_akses == "adminalat"){
            $url= "halaman_utama_alat";
        } else if($_akses == "adminbahan"){
            $url = "pemakaian_bahan";
        }
        else if (Session::get('_LEVEL_NAME') == 'Admin') {
            $url= 'home';
        }
        else{
            $url = 'depan';
        }        

        return response()->json([
            'url' => $url, 
            'role send' => $_roleid,
            'akses send' => $_akses,
            'role before' => $role_id_before,
            'role after' => $role_id_after,
            'akses before' => $akses_before,
            'akses after' => $akses_after
        ]);
    }
}
