<?php

namespace App\Http\Controllers;

use App\Models\NotificationMessage;
use Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $data = NotificationMessage::where('user_id', $user->id);
        if ($request->has('category')) {
            $data->where('category', $request->category);
        }

        if ($request->has('is_read')) {
            $data->where('is_read', $request->is_read);
        }
        $data = $data->orderBy('is_read', 'asc')->orderBy('created_at', 'desc')->paginate(15);

        return $data;
    }

    public function readById($id)
    {
        $data = NotificationMessage::findOrFail($id);
        try {
            $data->is_read = 1;
            $data->save();
            return response()->json("Notification mark read updated");
        } catch (\Throwable $th) {
            return response()->json("Notification mark read failed");
        }
    }

    public function getNotifCounts()
    {
        $user = Auth::user();
        $all = NotificationMessage::where('user_id', $user->id)->where('is_read', false)->count('id');
        $api = NotificationMessage::where('user_id', $user->id)
            ->where('is_read', false)
            ->where('category', 'api')
            ->count('id');
        $app = NotificationMessage::where('user_id', $user->id)
            ->where('is_read', false)
            ->where('category', 'app')
            ->count('id');

        return response()->json([
            'data' => [
                'all' => $all,
                'api' => $api,
                'app' => $app
            ]
        ]);
    }
    public function readAll()
    {
        try {
            $user = Auth::user();
            NotificationMessage::where('user_id', $user->id)
                ->where('is_read', 0)
                ->update(['is_read' => 1]);
            return response()->json("Notification read all updated");
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function testNotifWa()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://wa-palembang.dev.torche.id/msg',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'no_ponsel=62' . '85156870447' . '&pesan=' . 'test notif',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
    }
}
