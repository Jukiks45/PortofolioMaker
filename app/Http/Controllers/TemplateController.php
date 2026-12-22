<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Template;
use App\Services\TemplateService;

class TemplateController extends Controller
{
    public function store(Request $request)
    {
        // VALIDASI SEDERHANA (ikuti gaya AuthController)
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'unique:templates,slug'],
            'category_name' => ['required', 'string'],
            'status' => ['required', 'in:active,inactive'],

            // FILE
            'html_file' => ['required', 'file', 'mimes:html'],
            'image' => ['required', 'image', 'max:2048'],
        ]);

        // simpan HTML
        $htmlPath = $request->file('html_file')->store('templates');

        // simpan image (optional)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('templates/images', 'public');
        }

        // SIMPAN (sementara tanpa upload file)
        Template::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'file_path' => $htmlPath,
            'image_path' => $imagePath,
            'category_name' => $validated['category_name'] ?? null,
            'status' => $validated['status'] === 'active' ? 1 : 0,
        ]);

        return back()->with('success', 'Template berhasil ditambahkan');
    }

    public function renderTemplate($html, $data)
    {
        // 0. CONDITIONAL BLOCK: {{#if key}}...{{/if}}
        $html = preg_replace_callback(
            '/\{\{#if\s+([A-Za-z0-9_]+)\}\}(.*?)\{\{\/if\}\}/s',
            function ($matches) use ($data) {
                return !empty($data[$matches[1]]) ? $matches[2] : '';
            },
            $html
        );

        // 1. HANDLE LOOP
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $pattern = "/{{#$key}}(.*?){{\/$key}}/s";

                if (preg_match($pattern, $html, $matches)) {
                    $block = '';

                    foreach ($value as $item) {
                        $temp = $matches[1];

                        if (is_array($item)) {
                            foreach ($item as $k => $v) {
                                $temp = str_replace("{{{$k}}}", $v, $temp);
                            }
                        } else {
                            // handle array of string → {{.}}
                            $temp = str_replace("{{.}}", $item, $temp);
                        }

                        $block .= $temp;
                    }

                    $html = preg_replace($pattern, $block, $html);
                }
            }
        }

        // 2. HANDLE SINGLE VALUE
        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                $html = str_replace("{{{$key}}}", $value, $html);
            }
        }

        return $html;
    }

    public function previewTemplate($id, TemplateService $templateService)
    {
        $portfolio = \App\Models\Portfolio::findOrFail($id);

        $template = $portfolio->template;

        if (!$template) {
            abort(404, 'Template belum dipilih');
        }

        $html = $template->html();

        if ($html === null) {
            abort(404, 'File template tidak ditemukan');
        }

        $data = $templateService->transform($portfolio->data);

        // debug mode
        if (request('debug')) {
            return response()->json($data);
        }

        $rendered = $this->renderTemplate($html, $data);

        return response($rendered)->header('Content-Type', 'text/html');
    }

    public function update(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:150',
            'slug' => "required|string|max:150|unique:templates,slug,$id",
            'status' => 'required|in:active,inactive',
            'category_name' => 'required|string',
            'html_file' => 'nullable|file|mimes:html',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'slug', 'category_name']);
        $data['status'] = $request->status === 'active' ? 1 : 0;

        // Handle HTML file replacement
        if ($request->hasFile('html_file')) {
            // Delete old file
            if ($template->file_path && Storage::exists($template->file_path)) {
                Storage::delete($template->file_path);
            }
            $data['file_path'] = $request->file('html_file')->store('templates');
        }

        // Handle Image replacement
        if ($request->hasFile('image')) {
            // Delete old image
            if ($template->image_path && Storage::exists('public/' . $template->image_path)) {
                Storage::delete('public/' . $template->image_path);
            }
            $data['image_path'] = $request->file('image')->store('templates/images', 'public');
        }

        $template->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil diperbarui',
            'image_url' => $template->image_path
                ? asset('storage/' . $template->image_path)
                : null
        ]);
    }

    public function destroy($id)
    {
        $template = Template::findOrFail($id);

        // optional: hapus file juga
        if ($template->file_path && Storage::exists($template->file_path)) {
            Storage::delete($template->file_path);
        }

        if ($template->image_path && Storage::exists('public/' . $template->image_path)) {
            Storage::delete('public/' . $template->image_path);
        }

        $template->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
