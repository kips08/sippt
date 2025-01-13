<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Validator;

class SopController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    private function validator(array $data)
    {
        return Validator::make($data, [
            'title' => 'required|string',
            'content' => 'required|string',
        ]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('sop.index');
    }

    public function list()
    {
        $model['data'] = Sop::selectRaw("id, title, CASE WHEN is_active=1 THEN 'Active' ELSE 'Inactive' END AS is_active")->get();
        return $model;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        if (!empty($request->old_id)) {
            $stored = Sop::find($request->old_id);
            $stored->title = $request->title;
            $stored->content = $request->content;
            $stored->is_active = $request->is_active;
            $stored->save();
        } else {
            $stored = Sop::create([
                'title' => $request->title,
                'content' => $request->content,
                'is_active' => $request->is_active,
            ]);
        }
        $result = $stored ? true : false;
        echo json_encode($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $result = Sop::destroy($request->id);
        echo json_encode($result);
    }

    public function detail(Request $request)
    {
        $result = Sop::select('id', 'title', 'content', 'is_active')->where('id', $request->id)->first();
        return response()->json($result);
    }

    public function upload(Request $request)
    {
        $uploadedFile = $request->file('file');
        $fileName = uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
        $path = Storage::disk('public_uploads')->putFileAs('uploads', $uploadedFile, $fileName);
        // return response()->json(['location' => 'public/' . $path]);
        return response()->json(['location' => $path]);
    }
}
