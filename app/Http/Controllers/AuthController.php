<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Publisher;
use App\Models\Upload;
use App\Models\Purchase;
use App\Models\Contact;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // ------------------ SHOW FORMS ------------------
    public function showAuthForm() { return view('auth'); }
    public function showRegisterForm() { return view('auth'); }
    public function showLoginForm() { return view('auth'); }
    public function showAdminLoginForm() { return view('admin.login'); }
    public function showAdminRegisterForm() { return view('admin.register'); }
    public function showResetForm() { return view('admin.reset-password'); }

    // ------------------ REGISTRATION ------------------
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|string|exists:roles,name', // validate role name
        ]);

        $role = Role::where('name', $request->role)->firstOrFail();
        $otp = rand(100000, 999999);

        // Create user without role_id
        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'status'      => $role->name === 'publisher' ? 'pending' : 'active',
            'otp'         => $otp,
            'is_verified' => false,
        ]);

        $user->assignRole($role->name); // Spatie role

        // Create publisher profile if needed
        if ($role->name === 'publisher') {
            Publisher::create([
                'user_id'        => $user->id,
                'status'         => 'pending',
                'total_uploads'  => 0,
                'total_earnings' => 0.00,
            ]);
        }

        // Send OTP
        Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)->subject('Email Verification OTP');
        });

        return redirect()->route('otp.page', ['email' => $user->email])
                         ->with('success', 'Registration successful! Check your email for OTP.');
    }

    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,super_admin',
        ]);

        $role = Role::where('name', $request->role)->firstOrFail();

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'status'      => 'active',
            'is_verified' => true,
        ]);

        $user->assignRole($role->name);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'New user created with role: ' . $role->name);
    }

    // ------------------ DASHBOARDS ------------------
    public function Dashboard()
    {
        $totalUsers       = User::count();
        $totalPublishers  = User::role('publisher')->count();
        $totalCustomers   = User::role('user')->count();
        $totalUploads     = Upload::count();
        $totalMessages    = Contact::count();

        $totalEarnings     = Upload::where('status','approved')->sum('price');
        $adminCommission   = round($totalEarnings * 0.20, 2);
        $publisherEarnings = round($totalEarnings - $adminCommission, 2);

        $maxValue = max(1, $totalUsers, $totalPublishers, $totalCustomers, $totalUploads, $totalMessages);

        return view('admin.dashboard', compact(
            'totalUsers','totalPublishers','totalCustomers','totalUploads',
            'totalMessages','totalEarnings','adminCommission','publisherEarnings','maxValue'
        ));
    }

    // ------------------ OTP ------------------
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->first();

        if (!$user) return back()->withErrors(['otp' => 'Invalid OTP']);

        $user->update([
            'is_verified' => true,
            'otp'         => null,
        ]);

        return redirect()->route('auth.form')->with('success', 'Email verified! You can now log in.');
    }

    public function resendOtp($email)
    {
        $user = User::where('email', $email)->firstOrFail();
        $otp  = rand(100000, 999999);

        $user->update(['otp' => $otp]);

        Mail::raw("Your new OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)->subject('Resend OTP Verification');
        });

        return back()->with('success', 'A new OTP has been sent to your email.');
    }

    // ------------------ LOGIN ------------------
    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_verified) {
                Auth::logout();
                return back()->withErrors(['email'=>'Please verify your email first']);
            }

            if ($user->hasRole('publisher') && $user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email'=>'Publisher approval pending']);
            }

            if ($user->hasRole('user') && $user->payment_status === 'unpaid') {
                return redirect('/');
            }

            // Role-based redirect
            if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('publisher')) {
                return redirect()->route('publisher.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            if (!$user->hasAnyRole(['admin', 'super_admin'])) {
                Auth::logout();
                return back()->withErrors(['email' => 'You are not authorized']);
            }

            $request->session()->regenerate();

            // Role-based redirect
            if ($user->hasRole('super_admin')) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('jadmin.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    // ------------------ PUBLISHER DASHBOARD ------------------
    public function publisherDashboard()
    {
        $publisherId = auth()->id();

        $totalUploads = Upload::where('publisher_id', $publisherId)->count();
        $totalRevenue = Purchase::whereHas('upload', fn($q)=>$q->where('publisher_id',$publisherId))->sum('price');
        $totalCommission = Purchase::whereHas('upload', fn($q)=>$q->where('publisher_id',$publisherId))->sum('commission');
        $pendingUploads = Upload::where('publisher_id',$publisherId)->where('status','pending')->count();

        $uploadsByStatus = Upload::where('publisher_id',$publisherId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total','status');

        $salesData = Purchase::whereHas('upload', fn($q)=>$q->where('publisher_id',$publisherId))
            ->selectRaw('DATE(created_at) as date, SUM(price) as total')
            ->groupBy('date')
            ->orderBy('date','ASC')
            ->take(7)
            ->pluck('total','date');

        $revenue = $totalRevenue;
        $commission = $totalCommission;
        $earning = $revenue - $commission;

        return view('publisher.dashboard', compact(
            'totalUploads','totalRevenue','totalCommission','pendingUploads',
            'uploadsByStatus','salesData','revenue','commission','earning'
        ));
    }

    // ------------------ LOGOUT ------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.form');
    }

    // ------------------ PASSWORD RESET ------------------
    public function sendResetLink(Request $request)
    {
        $request->validate(['email'=>'required|email|exists:users,email']);
        return back()->with('status','Reset link would be sent to your email (pending)');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string|min:6|confirmed',
        ]);

        $user = User::where('email',$request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('auth.form')->with('success','Password reset successful!');
    }
}
