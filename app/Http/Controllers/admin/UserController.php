<?php

namespace App\Http\Controllers\admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Response;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Http\RedirectResponse;

use App\Http\Controllers\Controller;


class UserController extends Controller

{
    public function index(Request $request)
    {
        $perpage = (int) ($request->input('perpage', 5));
        $users = User::paginate($perpage);
        return view('admin.users.index', compact('users', 'perpage')); // ✅ truyền thêm 'perpage'
    }

    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('ad.dashboard');
        }
        return view('admin.users.login');
    }
    public function logout(Request $req)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if ($user) {
            $user->update(['remember_token' => null]);
        }

        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('ad.login');
    }


    public function forgotpass(Request $request)
    {
        return view('admin.users.change-password');
    }
    public function changePasswordForm()
    {
        return view('admin.users.change-password');
    }

    public function changePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user(); // hoặc: auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|min:6',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('status', 'Đổi mật khẩu thành công!');
    }


    public function loginpost(Request $req)
    {
        $req->validate(
            [
                'email' => 'required',
                'password' => 'required',
            ],
            [
                'required' => ':attribute không được để trống',
            ],
            [
                'email' => 'Email',
                'password' => 'Mật khẩu',
            ]
        );

        $user = User::where('email', $req->email)->first();
        if (!$user) {
            return redirect()->route('ad.login')
                ->with('message', 'Email không tồn tại')
                ->withInput();
        }

        if (!Hash::check($req->password, $user->password)) {
            return redirect()->route('ad.login')
                ->with('message', 'Mật khẩu không đúng')
                ->withInput();
        }

        $remember = $req->has('remember');
        Auth::login($user, $remember);

        // Thêm flash message đăng nhập thành công
        return redirect()->intended(route('ad.dashboard'))
            ->with('success', 'Đăng nhập thành công!');
    }


    public function create(): View
    {
        $user = new User();
        return view('admin.users.create', compact('user'));
    }
    public function create1(): View
    {
        $user = new User();
        return view('admin.users.register', compact('user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:0,1'
        ]);

        try {
            $data = $request->only('fullname', 'username', 'email', 'role');
            $data['password'] = Hash::make($request->password);

            User::create($data);
            $message = 'Thêm người dùng thành công';
        } catch (Throwable $e) {
            $message = 'Thêm thất bại: ' . $e->getMessage();
        }

        return redirect()->route('users.create')->with('message', $message);
    }

    public function edit($id): View
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email'    => 'required|email|unique:users,email,' . $id,
            'role'     => 'required|in:0,1'
        ]);

        try {
            $data = $request->only('fullname', 'username', 'email', 'role');
            $user->update($data);
            $message = 'Cập nhật thành công';
        } catch (Throwable $e) {
            $message = 'Cập nhật thất bại: ' . $e->getMessage();
        }

        return redirect()->route('users.edit', $id)->with('message', $message);
    }

    public function destroy($id): RedirectResponse
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            $message = 'Xóa người dùng thành công';
        } catch (Throwable $e) {
            $message = 'Xóa thất bại: ' . $e->getMessage();
        }

        return redirect()->route('users.index')->with('message', $message);
    }
    public function resetPassword($id)
    {
        try {
            $user = User::findOrFail($id);
            $defaultPassword = '123456';

            $user->password = Hash::make($defaultPassword);
            $user->save();

            $message = "Đặt lại mật khẩu cho {$user->fullname} thành công. Mật khẩu mới: {$defaultPassword}";
        } catch (Throwable $e) {
            $message = 'Đặt lại mật khẩu thất bại: ' . $e->getMessage();
        }

        return redirect()->back()->with('message', $message);
    }
}
