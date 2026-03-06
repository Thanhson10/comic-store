<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Address;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Chỉ user đã đăng nhập mới được truy cập
    }

    // Hiển thị thông tin tài khoản
    public function show()
    {
        $user = Auth::user();
        return view('account.show', compact('user'));
    }

    // Hiển thị form chỉnh sửa thông tin
    public function edit()
    {
        $user = Auth::user();
        return view('account.edit', compact('user'));
    }

    // Cập nhật thông tin tài khoản
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Vui lòng nhập họ tên',
            'name.max' => 'Họ tên không được quá 255 ký tự',
            'phone.max' => 'Số điện thoại không được quá 15 ký tự',
            'address.max' => 'Địa chỉ không được quá 500 ký tự',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('account.show')
            ->with('success', 'Cập nhật thông tin thành công!');
    }

    // Hiển thị form đổi mật khẩu
    public function showChangePasswordForm()
    {
        return view('account.change-password');
    }

    // Xử lý đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự',
            'new_password.confirmed' => 'Mật khẩu xác nhận không khớp',
        ]);

        $user = Auth::user();

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không đúng'
            ]);
        }

        // Cập nhật mật khẩu mới
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')
        ->with('success', 'Đổi mật khẩu thành công! Vui lòng đăng nhập lại.');
    }

    public function showAddresses()
    {
        $addresses = auth()->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean'
        ]);

        if ($request->is_default) {
            Address::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        auth()->user()->addresses()->create($data);

        return back()->with('success', 'Đã thêm địa chỉ');
    }

    public function updateAddress(Request $request, Address $address)
    {
        abort_if($address->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean'
        ]);

        if ($request->is_default) {
            Address::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        $address->update($data);

        return back()->with('success', 'Cập nhật địa chỉ thành công');
    }

    public function destroyAddress(Address $address)
    {
        abort_if($address->user_id !== auth()->id(), 403);

        $address->delete();

        return back()->with('success', 'Đã xóa địa chỉ');
    }
}