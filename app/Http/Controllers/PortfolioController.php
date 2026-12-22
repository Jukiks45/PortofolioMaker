<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Template;
use App\Services\TemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PortfolioController extends Controller
{
    private function initMidtrans()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Pemilik portfolio (login), admin, atau guest yang membuatnya di sesi ini.
     */
    private function canAccessPortfolio(Portfolio $portfolio): bool
    {
        if (Auth::check()) {
            return (int) Auth::id() === (int) $portfolio->user_id
                || Auth::user()->role === 'admin';
        }

        $guestPortfolios = array_map('intval', (array) session('guest_portfolios', []));

        return in_array((int) $portfolio->id, $guestPortfolios, true);
    }

    private function authorizePortfolio(Portfolio $portfolio): void
    {
        abort_unless($this->canAccessPortfolio($portfolio), 403);
    }

    /**
     * Guest tidak punya akun, jadi kepemilikan diikat ke sesi browser.
     */
    private function rememberGuestPortfolio(Portfolio $portfolio): void
    {
        if (Auth::check()) {
            return;
        }

        $ids = array_map('intval', (array) session('guest_portfolios', []));
        $ids[] = (int) $portfolio->id;
        $ids = array_values(array_unique($ids));

        session(['guest_portfolios' => array_slice($ids, -20)]);
    }

    private function allowedWebsiteTemplates(): array
    {
        return array_map(fn ($template) => $template->id, self::websiteTemplates());
    }

    public function create(Request $request)
    {
        $selectedTemplateId = $request->query('template_id');

        if (! is_scalar($selectedTemplateId)) {
            $selectedTemplateId = null;
        }

        if ($selectedTemplateId && ! Template::whereKey($selectedTemplateId)->where('status', 1)->exists()) {
            $selectedTemplateId = null;
        }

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
            'profile_photo.required_without' => 'Foto profil wajib diunggah.',
        ]);

        // Validasi Kondisional: Minimal Pendidikan atau Pengalaman
        if (
            empty($request->education_institution[0]) &&
            empty($request->experience_company[0])
        ) {
            return back()->withErrors([
                'education_institution' => 'Isi minimal salah satu: Pendidikan atau Pengalaman Kerja.',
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

        $portfolio = Portfolio::create([
            'user_id' => $user?->id, // null jika guest
            'title' => $request->name ?? 'Portfolio',
            'data' => $data,
        ]);

        // Generate unique slug
        $name = $request->input('name') ?? 'portfolio';
        $portfolio->slug = Str::slug($name).'-'.$portfolio->id;
        $portfolio->save();

        $this->rememberGuestPortfolio($portfolio);

        // USER FLOW
        if ($user) {
            $templateId = $request->input('template_id') ?: session('selected_template_id');

            if (! is_scalar($templateId)) {
                $templateId = null;
            }

            if ($templateId && Template::whereKey($templateId)->where('status', 1)->exists()) {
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
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);
        $templates = Template::where('status', 1)->get();

        // Hardcoded website templates as they are Blade files
        $websiteTemplates = self::websiteTemplates();

        $view = Auth::check()
            ? 'dashboard.portfolio.template'
            : 'portfolio.template';

        return view($view, compact('portfolio', 'templates', 'websiteTemplates'));
    }

    /**
     * Daftar template website (file Blade di resources/views/templates).
     * `id` harus sama dengan nama file: templates/{id}.blade.php
     */
    public static function websiteTemplates(): array
    {
        return [
            (object) [
                'id' => 'template1',
                'title' => 'Modern Dark Portfolio',
                'image_path' => 'templates/images/template1.png', // Placeholder path
                'category_name' => 'Modern',
            ],
            (object) [
                'id' => 'template2', // ini harus sama dengan nama file minimal.blade.php
                'title' => 'Editorial Bento',
                'image_path' => 'templates/images/template2.png', // pastikan gambar preview ada
                'category_name' => 'Minimalist',
            ],
            (object) [
                'id' => 'template3', // ini harus sama dengan nama file minimal.blade.php
                'title' => 'Fashion Kinetic',
                'image_path' => 'templates/images/template3.png', // pastikan gambar preview ada
                'category_name' => 'Minimalist',
            ],
            (object)[
                'id' => 'template4',
                'title' => 'Editorial Light',
                'image_path' => 'templates/images/template4.png',
                'category_name' => 'Minimalist'
            ],
            (object)[
                'id' => 'template5',
                'title' => 'Neo Brutalist',
                'image_path' => 'templates/images/template5.png',
                'category_name' => 'Bold'
            ],
            (object)[
                'id' => 'template6',
                'title' => 'Corporate Slate',
                'image_path' => 'templates/images/template6.png',
                'category_name' => 'Professional'
            ],
        ];
    }

    /**
     * Nama view template website yang aman (whitelist berdasarkan daftar id).
     */
    private function websiteTemplateView($portfolio): string
    {
        $allowed = array_map(fn ($template) => $template->id, self::websiteTemplates());
        $selected = $portfolio->website_template;

        if (!in_array($selected, $allowed, true)) {
            $selected = 'template1';
        }

        return 'templates.' . $selected;
    }

    public function preview($id, TemplateService $templateService)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        // simpan template_id jika ada (hanya template aktif yang valid)
        if (request()->filled('template_id')) {
            $templateId = request('template_id');

            if (is_scalar($templateId) && Template::whereKey($templateId)->where('status', 1)->exists()) {
                $portfolio->template_id = $templateId;
            }
        }

        // simpan website_template jika ada (whitelist, bukan nama view bebas)
        if (request()->filled('website_template_id')) {
            $websiteTemplate = request('website_template_id');

            if (is_string($websiteTemplate) && in_array($websiteTemplate, $this->allowedWebsiteTemplates(), true)) {
                $portfolio->website_template = $websiteTemplate;
            }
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
            'data' => $data,
        ]);
    }

    public function download($id, TemplateService $templateService)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        $data = $templateService->transform($portfolio->data);

        $view = Auth::check()
            ? 'dashboard.portfolio.download'
            : 'portfolio.download';

        return view($view, compact('portfolio', 'data'));
    }

    public function print($id, TemplateService $templateService)
    {
        $portfolio = Portfolio::with('template')->findOrFail($id);
        $this->authorizePortfolio($portfolio);

        if (! $portfolio->template_id) {
            abort(404);
        }

        // Proteksi: Harus berbayar (kecuali admin)
        if (! $portfolio->is_paid && Auth::user()?->role !== 'admin') {
            return redirect()->route('portfolio.download.page', $id)
                ->with('error', 'Silakan selesaikan pembayaran untuk mengunduh PDF.');
        }

        $template = $portfolio->template;
        $html = $template?->html();

        if ($html === null) {
            abort(404, 'File template tidak ditemukan.');
        }

        $data = $templateService->transform($portfolio->data);
        $rendered = app(TemplateController::class)
            ->renderTemplate($html, $data);

        return response($rendered)->header('Content-Type', 'text/html');
    }

    public function downloadHtml($id, TemplateService $templateService)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        // Proteksi: Harus berbayar (kecuali admin)
        if (! $portfolio->is_paid && Auth::user()?->role !== 'admin') {
            return redirect()->route('portfolio.download.page', $id)
                ->with('error', 'Silakan selesaikan pembayaran untuk mengunduh HTML.');
        }

        $data = $templateService->transform($portfolio->data);

        $html = view($this->websiteTemplateView($portfolio), $data)->render();

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="portfolio.html"');
    }

    public function render($id, TemplateService $templateService)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        if (! $portfolio->template_id) {
            abort(404);
        }

        $template = $portfolio->template;
        $html = $template?->html();

        if ($html === null) {
            abort(404, 'File template tidak ditemukan.');
        }

        $data = $templateService->transform($portfolio->data);

        // gunakan mapping yang sudah Anda punya
        $data = app(TemplateController::class)
            ->renderTemplate($html, $data);

        return response($data)->header('Content-Type', 'text/html');
    }

    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        $view = Auth::check()
            ? 'dashboard.portfolio.create'
            : 'portfolio.create';

        return view($view, compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);
        $hasPhoto = ! empty($portfolio->data['profile_photo']);

        // Validasi Dasar
        $request->validate([
            'name' => 'required|string|max:150',
            'job_title' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'about' => 'required|string',
            'skill_name' => 'required|array|min:1',
            'skill_name.0' => 'required|string',
            'profile_photo' => ($hasPhoto ? 'nullable' : 'required').'|image|mimes:jpeg,png,jpg,gif|max:2048',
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
                'education_institution' => 'Isi minimal salah satu: Pendidikan atau Pengalaman Kerja.',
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
                'portfolio' => $portfolio,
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
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        $portfolio->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    public function getSnapToken($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        if (blank(config('midtrans.server_key'))) {
            return response()->json(['message' => 'Payment gateway belum dikonfigurasi'], 503);
        }

        $this->initMidtrans();

        $orderId = 'PORTO-'.$portfolio->id.'-'.time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 7500, // harga sementara
            ],
            'customer_details' => [
                'first_name' => $portfolio->data['name'] ?? 'Guest',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'token' => $snapToken,
            'order_id' => $orderId,
        ]);
    }

    /**
     * Verifikasi status pembayaran langsung ke Midtrans.
     * Menggantikan endpoint "mark-paid" lama yang bisa dipanggil siapa saja.
     */
    public function verifyPayment(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
        ]);

        if (! str_starts_with($validated['order_id'], 'PORTO-'.$portfolio->id.'-')) {
            return response()->json(['success' => false, 'message' => 'Order tidak cocok'], 422);
        }

        if (blank(config('midtrans.server_key'))) {
            return response()->json(['success' => false, 'message' => 'Payment gateway belum dikonfigurasi'], 503);
        }

        $this->initMidtrans();

        try {
            $status = Transaction::status($validated['order_id']);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Gagal memverifikasi pembayaran'], 422);
        }

        $transactionStatus = data_get($status, 'transaction_status');
        $fraudStatus = data_get($status, 'fraud_status', 'accept');

        if (in_array($transactionStatus, ['capture', 'settlement'], true) && $fraudStatus === 'accept') {
            $portfolio->update(['is_paid' => true]);

            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Pembayaran belum lunas',
            'status' => $transactionStatus,
        ], 422);
    }

    public function midtransCallback(Request $request)
    {
        // Verifikasi signature key dari Midtrans
        $serverKey = config('midtrans.server_key');

        if (blank($serverKey)) {
            return response()->json(['message' => 'Payment gateway not configured'], 503);
        }

        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return response()->json(['message' => 'Missing required fields'], 400);
        }

        // Generate expected signature
        $input = $orderId.$statusCode.$grossAmount.$serverKey;
        $expectedSignature = hash('sha512', $input);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Ekstrak portfolio ID dari order_id (format: PORTO-{id}-{timestamp})
        if (! preg_match('/^PORTO-(\d+)-\d+$/', $orderId, $matches)) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $portfolio = Portfolio::find($matches[1]);

        if (! $portfolio) {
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
        $portfolio = Portfolio::where('slug', $slug)->firstOrFail();

        // Proteksi: Harus berbayar untuk tampil publik (kecuali admin)
        if (! $portfolio->is_paid && Auth::user()?->role !== 'admin') {
            abort(403, 'Portfolio ini belum dipublikasikan atau menunggu pembayaran.');
        }

        $data = $templateService->transform($portfolio->data);

        $template = $this->websiteTemplateView($portfolio);

        return view($template, $data);
    }

    public function previewPartial($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        $data = app(TemplateService::class)->transform($portfolio->data);

        return view('portfolio.partials.preview', compact('portfolio', 'data'));
    }

    public function editPartial($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->authorizePortfolio($portfolio);

        return view('portfolio.partials.edit_form', compact('portfolio'));
    }
}
