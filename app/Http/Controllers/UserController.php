<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    function index()
    {
        return view('users.index');
    }

    function getdata(Request $request)
    {
        // name , email , password
        // المستخدم : احمد
        $users = User::query();
        return DataTables::of($users)
            ->addColumn('editname', function ($user) {
                return "<span style='color:red'>$user->name</span> ";
            })

            ->addColumn('action', function ($qur) {
                $data_attr = ' ';
                $data_attr .= 'data-id="' . $qur->id . '" ';
                $data_attr .= 'data-name="' . $qur->name . '" ';
                $data_attr .= 'data-email="' . $qur->email . '" ';
                $data_attr .= 'data-password="' . $qur->password . '" ';

                $action = '';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';

                $action .= '<a ' . $data_attr . '  data-bs-toggle="modal" data-bs-target="#updateModal" class="text-warning update_btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Edit info" aria-label="Edit">تعديل</a>';

                $action .= '     <a data-id="' . $qur->id . '"  data-url="/admin/users/delete" class="text-danger delete_btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete">حذف</a>';

                $action .= '</div>';

                return $action;
            })
            ->rawColumns(['editname', 'action'])
            ->make(true);
    }

    function store(Request $request)
    {
        User::create([
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make('password'),
        ]);
        return response()->json();
    }

    function update(Request $request)
    {

        $user = User::query()->findOrFail($request->id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);
        return response()->json();
    }

    function delete(Request $request) {

        return response()->json();
    }
}
