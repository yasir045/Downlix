<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Publisher;
use App\Models\Upload;
use App\Models\Purchase;
use App\Models\Contact;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // ------------------ SHOW FORMS ------------------

    public function showAuthForm()
    {
        return view('auth'); // combined login/register blade
    }

    public function showRegisterForm()
    {
        return view('auth');
    }

    public function showLoginForm()
    {
        return view('auth');
    }

    public function showAdminLoginForm()
    {
        return view('admin.login');
    }

    public function showAdminRegisterForm()
    {
        return view('admin.register');
    }

    public function showResetForm()
    {
        return view('admin.reset-password');
    }

    // ------------------ REGISTRATION ------------------

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:user,publisher',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => $request->role,
            'status'      => $request->role === 'publisher' ? 'pending' : 'active',
            'otp'         => $otp,
            'is_verified' => false,
        ]);

        if ($user->role === 'publisher') {
    Publisher::create([
        'user_id' => $user->id,
        'status' => 'pending',
        'total_uploads' => 0,
        'total_earnings' => 0.00,
        // optional fields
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
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'New admin created!');
    }


   public function Dashboard()
{
    $totalUsers       = \App\Models\User::count();
    $totalPublishers  = \App\Models\User::where('role','publisher')->count();
    $totalCustomers   = \App\Models\User::where('role','user')->count();
    $totalUploads     = \App\Models\Upload::count();
    $totalMessages    = \App\Models\Contact::count(); // <- Message nahi, Contact model

    // Earnings (example)
    $totalEarnings    = \App\Models\Upload::where('status','approved')->sum('price'); // replace with real sales sum
    $adminCommission  = round($totalEarnings * 0.20, 2);
    $publisherEarnings= round($totalEarnings - $adminCommission, 2);

    // Progress-bar scale for counts
    $maxValue = max(1, $totalUsers, $totalPublishers, $totalCustomers, $totalUploads, $totalMessages);

    return view('admin.dashboard', compact(
        'totalUsers','totalPublishers','totalCustomers','totalUploads',
        'totalMessages','totalEarnings','adminCommission','publisherEarnings',
        'maxValue'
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

        if (!$user) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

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
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if (!$user->is_verified) {
            Auth::logout();
            return back()->withErrors(['email' => 'Please verify your email first with OTP.']);
        }

        // Publisher approval check
        if ($user->role === 'publisher' && $user->status !== 'active') {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account is pending approval by admin.']);
        }

        // User payment check
       if ($user->role === 'user' && $user->payment_status === 'unpaid') {
    return redirect('/');
}


        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'publisher') {
            return redirect()->route('publisher.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}




    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'You are not an admin']);
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    // ------------------ DASHBOARDS ------------------

    public function adminDashboard() { return view('admin.dashboard'); }
public function publisherDashboard()
{
    $publisherId = auth()->id();

    // Quick Stats
    $totalUploads = Upload::where('publisher_id', $publisherId)->count();

    $totalRevenue = Purchase::whereHas('upload', function($q) use ($publisherId) {
        $q->where('publisher_id', $publisherId);
    })->sum('price');

    $totalCommission = Purchase::whereHas('upload', function($q) use ($publisherId) {
        $q->where('publisher_id', $publisherId);
    })->sum('commission');

    $pendingUploads = Upload::where('publisher_id', $publisherId)
        ->where('status','pending')
        ->count();

    // Chart 1: Uploads by status
    $uploadsByStatus = Upload::where('publisher_id', $publisherId)
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    // Chart 2: Last 7 days sales
    $salesData = Purchase::whereHas('upload', function($q) use ($publisherId) {
        $q->where('publisher_id', $publisherId);
    })
    ->selectRaw('DATE(created_at) as date, SUM(price) as total')
    ->groupBy('date')
    ->orderBy('date', 'ASC')
    ->take(7)
    ->pluck('total', 'date');

    // Chart 3: Revenue vs Commission vs Earning
    $revenue = $totalRevenue;
    $commission = $totalCommission;
    $earning = $revenue - $commission;

    return view('publisher.dashboard', compact(
        'totalUploads','totalRevenue','totalCommission','pendingUploads',
        'uploadsByStatus','salesData','revenue','commission','earning'
    ));
}


// public function userDashboard()
// {
//     $userId = Auth::id();

//     // Last 7 days
//     $labels = [];
//     $ordersData = [];
//     $spendingData = [];

//     for ($i = 6; $i >= 0; $i--) {
//         $date = Carbon::today()->subDays($i)->format('Y-m-d');
//         $labels[] = Carbon::parse($date)->format('d M');

//         $dailyOrders = Purchase::where('user_id', $userId)
//                                ->whereDate('created_at', $date)
//                                ->count();

//         $dailySpent = Purchase::where('user_id', $userId)
//                               ->whereDate('created_at', $date)
//                               ->sum('price');

//         $ordersData[] = $dailyOrders;
//         $spendingData[] = $dailySpent;
//     }

//     // Total stats
//     $totalOrders = Purchase::where('user_id', $userId)->count();
//     $totalSpent  = Purchase::where('user_id', $userId)->sum('price');
//     $totalDownloads = 0; // if you have a downloads table, replace it here

//     return view('user.dashboard', compact(
//         'labels', 'ordersData', 'spendingData',
//         'totalOrders', 'totalSpent', 'totalDownloads'
//     ));
// }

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
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // TODO: Add mail send
        return back()->with('status', 'Reset link would be sent to your email (functionality pending).');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user           = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('auth.form')->with('success', 'Password reset successful! You can now log in.');
    }
}
