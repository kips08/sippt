<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Validator;

class PagesController extends Controller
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
        return view('pages.index');
    }

    public function list()
    {
        $model['data'] = Pages::select('id', 'code', 'menu', 'title')->get();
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
            $stored = Pages::find($request->old_id);
            $stored->title = $request->title;
            $stored->content = $request->content;
            $stored->save();
        } else {
            $stored = Pages::create([
                'code' => $request->code,
                'menu' => $request->menu,
                'title' => $request->title,
                'content' => $request->content,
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
        $result = Pages::destroy($request->id);
        echo json_encode($result);
    }

    public function detail(Request $request)
    {
        $result = Pages::select('id', 'code', 'menu', 'title', 'content')->where('id', $request->id)->first();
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
