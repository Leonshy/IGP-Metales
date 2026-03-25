<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with('category', 'featuredImage')->latest()->paginate(20);
        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        $categories = Category::active()->ofType('document')->orderBy('name')->get();
        return view('admin.documents.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateDocument($request);
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($request->slug ?: $request->title);
        Document::create($data);
        return redirect()->route('admin.documents.index')->with('success', 'Documento creado correctamente.');
    }

    public function edit(Document $document)
    {
        $categories = Category::active()->ofType('document')->orderBy('name')->get();
        return view('admin.documents.form', compact('document', 'categories'));
    }

    public function update(Request $request, Document $document)
    {
        $data = $this->validateDocument($request, $document->id);
        $document->update($data);
        return redirect()->route('admin.documents.index')->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(Document $document)
    {
        $document->delete();
        return redirect()->route('admin.documents.index')->with('success', 'Documento eliminado.');
    }

    private function validateDocument(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'media_id' => 'nullable|exists:media,id',
            'attachment' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
            'no_index' => 'nullable|boolean',
        ]);
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base);
        $original = $slug;
        $count = 1;
        while (Document::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original . '-' . $count++;
        }
        return $slug;
    }
}
