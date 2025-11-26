<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
     public function index()
    {
        $user = UserModel::with('level')->get();
        return view('user', ['data' => $user]);
    }
    // public function index()
    // {
    //     //tambah data user dengan Eloquent Model
    //     $user =UserModel::all();
    //     return view('user', ['data'=> $user]);
    // }
     public function tambah()
    {
        return view('user_tambah');
    }
    public function tambah_simpan(Request $request)
    {
        UserModel::create([
            'username' => $request->username,
            'nama'     => $request->nama,
            'password' => Hash::make($request->password), 
            'level_id' => $request->level_id
        ]);
        return redirect('/user');
    }
    public function ubah($id)
    {
        
        $user = UserModel::find($id);
        return view('user_ubah', ['data' => $user]);
    }
     public function ubah_simpan($id, Request $request)
    {
        
        $user = UserModel::find($id);

        $user->username = $request->username;
        $user->nama     = $request->nama;
        $user->password = Hash::make($request->password);
        $user->level_id = $request->level_id;
        $user->save();
    
        return redirect('/user');
    }
    public function hapus($id)
    {
        
        $user = UserModel::find($id);
        $user->delete();

        return redirect('/user');
    }

    // public function index()
    // {
    //     //tambah data user dengan Eloquent Model
    //     $user =UserModel::all();
    //     return view('user', ['data'=> $user]);
    //     // $user =UserModel::create(
    //     //     [
    //     //         'username' => 'manager11',
    //     //         'nama' => 'Manager11',
    //     //         'password' => Hash::make('12345'),
    //     //         'level_id' => 2
    //     //     ]
    //     // );

    //     // $user->username ='manager12';

    //     // $user->save();

    //     // $user->wasChanged(); //true
    //     // $user->wasChanged('username'); //true
    //     // $user->wasChanged('username', 'level_id'); //true
    //     // $user->wasChanged('nama'); //false
    //     // $user->wasChanged(['nama', 'username']); //true
    //     // dd($user->wasChanged(['nama', 'username'])); //true
    //     // $user =UserModel::create(
    //     //     [
    //     //         'username' => 'manager44',
    //     //         'nama' => 'Manager44',
    //     //         'password' => Hash::make('12345'),
    //     //         'level_id' => 2
    //     //     ]
    //     // );

    //     // $user->username ='manager45';
    //     // $user->isDirty(); //true
    //     // $user->isDirty('username'); //true
    //     // $user->isDirty('nama'); //false
    //     // $user->isDirty(['nama', 'username']); //true
        
    //     // $user->isClean(); //false
    //     // $user->isClean('username'); //false
    //     // $user->isClean('nama'); //true
    //     // $user->isClean(['nama', 'username']); //false

    //     // $user->save();
    //     // $user->isDirty(); //true
    //     // $user->isClean(); //false
    //     // dd($user->isDirty());
    //     //  $user =UserModel::firstOrNew(
    //     //     [
    //     //         'username' => 'manager35',
    //     //         'nama' => 'Manager Tiga lima',
    //     //         'password' => Hash::make('12345'),
    //     //         'level_id' => 2
    //     //     ]
    //     // );
    //     // $user->save();

    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::firstOrNew(
    //     //     [
    //     //         'username' => 'manager33',
    //     //         'nama' => 'Manager Tiga tiga',
    //     //         'password' => Hash::make('12345'),
    //     //         'level_id' => 2
    //     //     ]
    //     // );
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::firstOrNew(
    //     //     [
    //     //         'username' => 'manager',
    //     //         'nama' => 'Manager',
    //     //     ]
    //     // );
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::firstOrCreate(
    //     //     [
    //     //         'username' => 'manager22',
    //     //         'nama' => 'Manager Dua dua',
    //     //         'password' => Hash::make('12345'),
    //     //         'level_id' => 2
    //     //     ]
    //     // );
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::firstOrCreate(
    //     //     [
    //     //         'username' => 'manager',
    //     //         'nama' => 'Manager',
    //     //     ]
    //     // );
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::where('level_id', 2)->count();
    //     // dd($user);
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::where('username', 'manager9')->firstOrFail();
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::findOrFail(1);
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::findOr(4, ['username', 'nama', 'level_id'], function (){
    //     //     abort(404);
    //     // });
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::findOr(1, ['username', 'nama', 'level_id'], function (){
    //     //     abort(404);
    //     // });
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::firstwhere('level_id', 2);
    //     // return view('user', ['data'=> $user]);
    //     // $user =UserModel::where('level_id', 2)->first();
    //     // return view('user', ['data'=> $user]);
    //     // $user = UserModel::find(1);
    //     // return view('user', ['data'=> $user]);

    //     // $data =[
    //     //     'level_id' => 2,
    //     //     'username' =>'Manager_tiga',
    //     //     'nama' =>'Bagus',
    //     //     'password'=> Hash::make('12345'),
    //     // ];
    //     // UserModel::create($data);
    //     // $data=[
    //     // 'username'=>'user',
    //     // 'nama'=>'pelanggan',
    //     // 'password'=> Hash::make('12345'),
    //     // 'level_id'=> 3
    //     // ];
    //     // UserModel::insert($data);

    //     //coba akses model UserModel
    //     // $user = UserModel::all(); //ambil semua data dari tabel m_user
    //     // return view('user',['data'=>$user]);
    // }
}
