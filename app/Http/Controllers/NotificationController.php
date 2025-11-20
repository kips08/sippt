<?php

namespace App\Http\Controllers;

use App\Http\Service\NatsService;
use App\Models\NotificationMessage;
use Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $natService;

    public function __construct()
    {

        $this->natService = new NatsService();
        
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        $data = NotificationMessage::where('user_id', $user->id);
        if ($request->has('category')) {
            $data->where('category', $request->category);
        }

        if ($request->has('status')) {
            $data->where('status', $request->status);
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
            ->where('status', 'Success')
            ->count('id');
        $api_fail = NotificationMessage::where('user_id', $user->id)
            ->where('is_read', false)
            ->where('category', 'api')
            ->where('status', 'Failed')
            ->count('id');
        $app = NotificationMessage::where('user_id', $user->id)
            ->where('is_read', false)
            ->where('category', 'app')
            ->count('id');

        return response()->json([
            'data' => [
                'all' => $all,
                'api_success'=> $api_success,
                'api_failed' => $api_failed,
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
        $client = new \GuzzleHttp\Client();
        $response = $client->post('https://wa-palembang.dev.torche.id/msg', [
            'form_params' => [
                'no_ponsel' => '62' . '85156870447',
                'pesan' => 'test notif'
            ],
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ]
        ]);
    }

    // public function sendNotifNats()
    // {
    //     $this->natService->publish('notifications', 'hellow');
    // }
}
