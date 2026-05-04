<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalPortfolio = Portfolio::where('user_id', $userId)->count();
        $totalDownload = Portfolio::where('user_id', $userId)->where('is_paid', true)->count();
        $totalPreview = $totalPortfolio; // Anggap preview sama dengan jumlah portfolio dulu

        $portfolios = Portfolio::with('template')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPortfolio',
            'totalDownload',
            'totalPreview',
            'portfolios'
        ));
    }

    public function portfolioIndex()
    {
        $portfolios = Portfolio::with('template')
            ->where('user_id', Auth::id())
            ->where('is_paid', true)
            ->latest()
            ->get();

        return view('dashboard.portfolio.index', compact('portfolios'));
    }

    public function templatesIndex()
    {
        $templates = \App\Models\Template::where('status', 1)->latest()->get();
        return view('dashboard.templates.index', compact('templates'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function settings()
    {
        $user = Auth::user();
        return view('dashboard.settings.index', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini salah.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Kata sandi berhasil diperbarui!');
    }

    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        // Logout first
        Auth::logout();
        
        // Delete user
        $user->delete();

        return redirect('/')->with('success', 'Your account has been deleted.');
    }

    public function adminIndex()
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_portfolios' => \App\Models\Portfolio::count(),
            'total_templates' => \App\Models\Template::count(),
            'total_downloads' => \App\Models\Portfolio::where('is_paid', true)->count(), // Anggap saja yang berbayar itu yang diunduh
        ];

        return view('dashboard.admin.index', compact('stats'));
    }

    public function adminTemplates()
    {
        $templates = \App\Models\Template::latest()->paginate(6);
        return view('dashboard.admin.templates', compact('templates'));
    }



    public function adminUsers()
    {
        $users = \App\Models\User::with('portfolios')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.admin.users', compact('users'));
    }

    public function getUserData($id)
    {
        $user = \App\Models\User::with('portfolios')
            ->findOrFail($id);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '-',
            'role' => $user->role ?? 'Member',
            'avatar' => strtoupper(substr($user->name, 0, 1)),
            'total_portfolios' => $user->portfolios->count(),
            'created_at' => $user->created_at->format('d M Y')
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully'
        ]);
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted'
        ]);
    }

    public function adminPortfolios()
    {
        $portfolios = \App\Models\Portfolio::with(['user', 'template'])
            ->latest()
            ->paginate(5);

        return view('dashboard.admin.portfolios', compact('portfolios'));
    }

    public function getPortfolio($id)
    {
        $portfolio = \App\Models\Portfolio::with(['user', 'template'])
            ->findOrFail($id);

        return response()->json([
            'id' => $portfolio->id,
            'title' => $portfolio->title,
            'about' => $portfolio->data['about'] ?? '-',
            'created_at' => $portfolio->created_at->format('d M Y'),

            'template' => $portfolio->template->title ?? '-',

            'user' => $portfolio->user ? [
                'id' => $portfolio->user->id,
                'name' => $portfolio->user->name,
                'email' => $portfolio->user->email,
                'total_portfolios' => $portfolio->user->portfolios->count(),
            ] : [
                'id' => 'Guest',
                'name' => 'Guest User',
                'email' => '-',
                'total_portfolios' => 0,
            ]
        ]);
    }

    public function deletePortfolio($id)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);
        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios')
            ->with('success', 'Portfolio berhasil dihapus');
    }
}
