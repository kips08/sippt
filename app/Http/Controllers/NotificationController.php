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

    public function adminList()
    {
        return view('notification-list');
    }

    public function adminListAjax(Request $request)
    {
        $columns = [
            0 => 'tbl_notification.id',
            1 => 'tbl_notification.id',
            2 => 'users.name',
            3 => 'tbl_satuankerja.nama_satker',
            4 => 'tbl_notification.no_order',
            5 => 'tbl_notification.category',
            6 => 'tbl_notification.pesan',
            7 => 'tbl_notification.note',
            8 => 'tbl_notification.status',
            9 => 'tbl_notification.is_read',
            10 => 'tbl_notification.module',
            11 => 'tbl_notification.created_at',
        ];

        $idsatker = \Session::get('_ID_SATKER');

        $query = \DB::table('tbl_notification')
            ->join('users', 'users.id', '=', 'tbl_notification.user_id')
            ->join('tbl_level', 'users.level', '=', 'tbl_level.id')
            ->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_level.id_satker')
            ->where('tbl_satuankerja.id_satker', $idsatker)
            ->select(
                'tbl_notification.id',
                'tbl_notification.user_id',
                'users.name as user_name',
                'tbl_satuankerja.nama_satker',
                'tbl_notification.no_order',
                'tbl_notification.category',
                'tbl_notification.pesan',
                'tbl_notification.note',
                'tbl_notification.status',
                'tbl_notification.is_read',
                'tbl_notification.module',
                'tbl_notification.created_at',
                'tbl_notification.updated_at'
            );

        // Filter by date range
        if ($request->from_date) {
            $query->whereDate('tbl_notification.created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('tbl_notification.created_at', '<=', $request->to_date);
        }

        // Filter by category
        if ($request->filter_category) {
            $query->where('tbl_notification.category', $request->filter_category);
        }

        // Filter by status
        if ($request->filter_status) {
            $query->where('tbl_notification.status', $request->filter_status);
        }

        $totalData = $query->count();
        $totalFiltered = $totalData;

        // Search
        $searchValue = $request->input('search.value');
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('tbl_notification.no_order', 'like', '%' . $searchValue . '%')
                  ->orWhere('tbl_notification.pesan', 'like', '%' . $searchValue . '%')
                  ->orWhere('tbl_notification.note', 'like', '%' . $searchValue . '%')
                  ->orWhere('tbl_notification.category', 'like', '%' . $searchValue . '%')
                  ->orWhere('tbl_notification.status', 'like', '%' . $searchValue . '%')
                  ->orWhere('tbl_notification.module', 'like', '%' . $searchValue . '%')
                  ->orWhere('users.name', 'like', '%' . $searchValue . '%');
            });
            $totalFiltered = $query->count();
        }

        // Order
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');
        if (isset($columns[$orderColumnIndex])) {
            $query->orderBy($columns[$orderColumnIndex], $orderDir);
        } else {
            $query->orderBy('tbl_notification.created_at', 'desc');
        }

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $data = $query->skip($start)->take($length)->get();

        $json_data = [
            'draw' => intval($request->input('draw')),
            'recordsTotal' => intval($totalData),
            'recordsFiltered' => intval($totalFiltered),
            'data' => $data,
        ];

        return response()->json($json_data);
    }
}
