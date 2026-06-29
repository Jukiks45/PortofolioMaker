<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Template;
use App\Services\TemplateService;
use Midtrans\Config;
use Midtrans\Snap;

class PortfolioController extends Controller
{
    private function initMidtrans()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function create(Request $request)
    {
        $selectedTemplateId = $request->query('template_id');

        if ($selectedTemplateId) {
            session(['selected_template_id' => $selectedTemplateId]);
        }

        // Cek apakah user login atau guest untuk menentukan view
        $view = Auth::check() ? 'dashboard.portfolio.create' : 'portfolio.create';
        return view($view, compact('selectedTemplateId'));
    }

    public function store(Request $request)
    {
        // Validasi Dasar
        $request->validate([
            'name' => 'required|string|max:150',
            'job_title' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'about' => 'required|string',
            'skill_name' => 'required|array|min:1',
            'skill_name.0' => 'required|string',
            'profile_photo' => 'required_without:use_avatar|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
        ], [
            'profile_photo.required_without' => 'Foto profil wajib diunggah.'
        ]);

        // Validasi Kondisional: Minimal Pendidikan atau Pengalaman
        if (
            empty($request->education_institution[0]) &&
            empty($request->experience_company[0])
        ) {
            return back()->withErrors([
                'education_institution' => 'Isi minimal salah satu: Pendidikan atau Pengalaman Kerja.'
            ])->withInput();
        }

        // ambil semua data form
        $data = $request->except('_token');

        // handle upload foto
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $data['profile_photo'] = $path; // profiles/abc.jpg
        } elseif ($request->input('use_avatar') && Auth::user()?->avatar) {
            $data['profile_photo'] = Auth::user()->avatar; // uploads/avatars/abc.jpg
        }

        $user = Auth::user();


        $portfolio = \App\Models\Portfolio::create([
            'user_id' => $user?->id, // null jika guest
            'title' => $request->name ?? 'Portfolio',
            'data' => $data
        ]);

        // Generate unique slug
        $name = $request->input('name') ?? 'portfolio';
        $portfolio->slug = Str::slug($name) . '-' . $portfolio->id;
        $portfolio->save();

        // USER FLOW
        if ($user) {
            $templateId = $request->template_id ?: session('selected_template_id');

            if ($templateId) {
                $portfolio->update(['template_id' => $templateId]);
                session()->forget('selected_template_id');
                return redirect()->route('portfolio.preview', $portfolio->id)
                    ->with('success', 'Portfolio berhasil dibuat!');
            }
            return redirect()->route('portfolio.template', $portfolio->id)
                ->with('success', 'Portfolio berhasil dibuat!');
        }

        // GUEST FLOW
        return redirect()->route('guest.portfolio.template', $portfolio->id);
    }

    public function showTemplate($id)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);
        $templates = \App\Models\Template::where('status', 1)->get();

        // Hardcoded website templates as they are Blade files
        $websiteTemplates = [
            (object)[
                'id' => 'template1',
                'title' => 'Modern Dark Portfolio',
                'image_path' => 'templates/images/template1.png', // Placeholder path
                'category_name' => 'Modern'
            ],
            (object)[
                'id' => 'template2', // ini harus sama dengan nama file minimal.blade.php
                'title' => 'Editorial Bento',
                'image_path' => 'templates/images/template2.png', // pastikan gambar preview ada
                'category_name' => 'Minimalist'
            ],
            (object)[
                'id' => 'template3', // ini harus sama dengan nama file minimal.blade.php
                'title' => 'Fashion Kinetic',
                'image_path' => 'templates/images/template3.png', // pastikan gambar preview ada
                'category_name' => 'Minimalist'
            ],
        ];

        $view = Auth::check()
            ? 'dashboard.portfolio.template'
            : 'portfolio.template';

        return view($view, compact('portfolio', 'templates', 'websiteTemplates'));
    }

    public function preview($id, TemplateService $templateService)
    {
        // Proteksi: guest tidak boleh akses route user
        if (!Auth::check() && request()->routeIs('portfolio.*')) {
            abort(403);
        }

        $portfolio = Auth::user()
            ? Auth::user()->portfolios()->findOrFail($id)
            : \App\Models\Portfolio::findOrFail($id);

        // simpan template_id jika ada
        if (request('template_id')) {
            $portfolio->template_id = request('template_id');
        }

        // simpan website_template jika ada
        if (request('website_template_id')) {
            $portfolio->website_template = request('website_template_id');
        }

        if ($portfolio->isDirty()) {
            $portfolio->save();
        }

        $data = $templateService->transform($portfolio->data);

        $view = Auth::check()
            ? 'dashboard.portfolio.preview'
            : 'portfolio.preview';

        return view($view, [
            'portfolio' => $portfolio,
            'data' => $data
        ]);
    }

    public function download($id, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        $data = $templateService->transform($portfolio->data);

        $view = Auth::check()
            ? 'dashboard.portfolio.download'
            : 'portfolio.download';

        return view($view, compact('portfolio', 'data'));
    }

    public function print($id, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::with('template')->findOrFail($id);

        if (!$portfolio->template_id) {
            abort(404);
        }

        // Proteksi: Harus berbayar (kecuali admin)
        if (!$portfolio->is_paid && Auth::user()?->role !== 'admin') {
            return redirect()->route('portfolio.download.page', $id)
                ->with('error', 'Silakan selesaikan pembayaran untuk mengunduh PDF.');
        }

        $template = $portfolio->template;
        $html = Storage::get($template->file_path);
        $data = $templateService->transform($portfolio->data);
        $rendered = app(\App\Http\Controllers\TemplateController::class)
            ->renderTemplate($html, $data);

        return response($rendered)->header('Content-Type', 'text/html');
    }

    public function downloadHtml($id, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        // Proteksi: Harus berbayar (kecuali admin)
        if (!$portfolio->is_paid && Auth::user()?->role !== 'admin') {
            return redirect()->route('portfolio.download.page', $id)
                ->with('error', 'Silakan selesaikan pembayaran untuk mengunduh HTML.');
        }

        $data = $templateService->transform($portfolio->data);

        $html = view('templates.website', $data)->render();

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="portfolio.html"');
    }

    public function render($id, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        if (!$portfolio->template_id) {
            abort(404);
        }

        $template = $portfolio->template;
        $html = \Storage::get($template->file_path);
        $data = $templateService->transform($portfolio->data);

        // gunakan mapping yang sudah Anda punya
        $data = app(\App\Http\Controllers\TemplateController::class)
            ->renderTemplate($html, $data);

        return response($data)->header('Content-Type', 'text/html');
    }

    public function edit($id)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        $view = Auth::check()
            ? 'dashboard.portfolio.create'
            : 'portfolio.create';

        return view($view, compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);
        $hasPhoto = !empty($portfolio->data['profile_photo']);

        // Validasi Dasar
        $request->validate([
            'name' => 'required|string|max:150',
            'job_title' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'about' => 'required|string',
            'skill_name' => 'required|array|min:1',
            'skill_name.0' => 'required|string',
            'profile_photo' => ($hasPhoto ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
        ]);

        // Validasi Kondisional: Minimal Pendidikan atau Pengalaman
        if (
            empty($request->education_institution[0]) &&
            empty($request->experience_company[0])
        ) {
            return back()->withErrors([
                'education_institution' => 'Isi minimal salah satu: Pendidikan atau Pengalaman Kerja.'
            ])->withInput();
        }

        $data = $request->except('_token', '_method');

        // handle upload foto jika ada file baru
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $data['profile_photo'] = $path;
        } else {
            // tetap gunakan foto lama jika tidak diupload
            $data['profile_photo'] = $portfolio->data['profile_photo'] ?? null;
        }

        $portfolio->data = $data;
        $portfolio->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Portfolio berhasil diperbarui!',
                'portfolio' => $portfolio
            ]);
        }

        if (Auth::check()) {
            return redirect()->route('portfolio.preview', $portfolio->id)
                ->with('success', 'Portfolio berhasil diperbarui!');
        } else {
            return redirect()->route('guest.portfolio.preview', $portfolio->id)
                ->with('success', 'Portfolio berhasil diperbarui!');
        }
    }

    public function destroy($id)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        // security: hanya owner yang bisa hapus
        if ($portfolio->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $portfolio->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function getSnapToken($id)
    {
        $this->initMidtrans();

        $portfolio = \App\Models\Portfolio::findOrFail($id);

        $orderId = 'PORTO-' . $portfolio->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 7500, // harga sementara
            ],
            'customer_details' => [
                'first_name' => $portfolio->data['name'] ?? 'Guest',
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'token' => $snapToken
        ]);
    }

    public function midtransCallback(Request $request)
    {
        // Verifikasi signature key dari Midtrans
        $serverKey = config('midtrans.server_key');
        $orderId = $request->order_id;
        $statusCode = $request->status_code;
        $grossAmount = $request->gross_amount;
        $signatureKey = $request->signature_key;

        // Generate expected signature
        $input = $orderId . $statusCode . $grossAmount . $serverKey;
        $expectedSignature = hash('sha512', $input);

        if ($signatureKey !== $expectedSignature) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Ekstrak portfolio ID dari order_id (format: PORTO-{id}-{timestamp})
        $parts = explode('-', $orderId);
        if (count($parts) < 2) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $portfolioId = $parts[1];
        $portfolio = \App\Models\Portfolio::find($portfolioId);

        if (!$portfolio) {
            return response()->json(['message' => 'Portfolio not found'], 404);
        }

        // Update status pembayaran berdasarkan status transaksi
        $transactionStatus = $request->transaction_status;

        if ($transactionStatus == 'capture') {
            // Untuk credit card, status capture berarti pembayaran berhasil
            if ($request->fraud_status == 'accept') {
                $portfolio->update(['is_paid' => true]);
            }
        } elseif ($transactionStatus == 'settlement') {
            // Untuk selain credit card, status settlement berarti pembayaran berhasil
            $portfolio->update(['is_paid' => true]);
        } elseif ($transactionStatus == 'expire' || $transactionStatus == 'cancel' || $transactionStatus == 'deny') {
            // Pembayaran gagal/dibatalkan
            $portfolio->update(['is_paid' => false]);
        }

        return response()->json(['message' => 'Callback processed successfully']);
    }

    public function website($slug, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::where('slug', $slug)->firstOrFail();

        // Proteksi: Harus berbayar untuk tampil publik (kecuali admin)
        if (!$portfolio->is_paid && Auth::user()?->role !== 'admin') {
            abort(403, 'Portfolio ini belum dipublikasikan atau menunggu pembayaran.');
        }

        $data = $templateService->transform($portfolio->data);

        $template = 'templates.' . ($portfolio->website_template ?: 'template1');

        return view($template, $data);
    }

    public function previewPartial($id)
    {
        $portfolio = Auth::user()
            ? Auth::user()->portfolios()->findOrFail($id)
            : \App\Models\Portfolio::findOrFail($id);

        $data = app(\App\Services\TemplateService::class)->transform($portfolio->data);

        return view('portfolio.partials.preview', compact('portfolio', 'data'));
    }

    public function editPartial($id)
    {
        $portfolio = Auth::user()
            ? Auth::user()->portfolios()->findOrFail($id)
            : \App\Models\Portfolio::findOrFail($id);

        return view('portfolio.partials.edit_form', compact('portfolio'));
    }
}
