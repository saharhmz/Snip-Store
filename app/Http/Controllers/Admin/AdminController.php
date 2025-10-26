<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();

        $user = auth()->user();

        $master_admin = User::where('role_id', 3)->first();

        $admin_list = User::where('role_id',1)->paginate(5);

        return view('admin.admin.index', compact(['user','master_admin','admin_list']));
    }

    public function create()
    {
        $this->authorizeMasterAdmin();

        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $this->authorizeMasterAdmin();

        $request->validate([
            'phone_number' => 'required|regex:/^09\d{9}$/'
        ]);

        $user = User::where('phone_number',$request->phone_number)->first();

        if($user){
            if ($user->role_id == 1) {
                return redirect()->route('admin.admins.create')->withErrors('ادمینی با چنین شماره تماسی قبلا اضافه شده است.');
            }
            $user->update([
                'role_id' => 1,
            ]);
            $user->save();

            Log::create([
                'user_id' => $user->id,
                'event' => 'تغییر نقش کاربر به ادمین.',
                'payload' => json_encode(['target_user_id'=>$user->id,'phone_number'=>$user->phone_number]),
                'status' => 'success',
            ]);
        }
        else{
            $random_password = rand(100000, 999999);
            $user = User::create([
                'name' => 'admin',
                'phone_number' => $request->phone_number,
                'role_id' => 1,
                'password' => Hash::make($random_password),
            ]);

            Log::create([
                'user_id' => $user->id,
                'event' => 'افزودن ادمین جدید.',
                'payload' => json_encode(['target_user_id'=>$user->id,'phone_number'=>$user->phone_number]),
                'status' => 'success',
            ]);

        }

        return redirect()->route('admin.admins.index');
    }

    public function destroy(User $user)
    {
        $this->authorizeMasterAdmin();

        $user->update([
            'role_id' => 2,
        ]);
        $user->save();
        Log::create([
            'user_id' => $user->id,
            'event' => 'تغییر نقش به کاربر معمولی.',
            'payload' => json_encode(['target_user_id'=>$user->id,'phone_number'=>$user->phone_number]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.admins.index');
    }

    protected function authorizeMasterAdmin()
    {
        $user = auth()->user();

        if ( !$user || $user->role->name != 'master' ) {
            abort(403,'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }

    protected function authorizeAdmin()
    {
        $user = auth()->user();

        if ( !$user || $user->role->name == 'user' ) {
            abort(403, 'شما اجازه دسترسی به این بخش را ندارید.');
        }
    }
}
