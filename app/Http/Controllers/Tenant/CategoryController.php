<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $categories = Category::where('tenant_id', auth()->user()->tenant_id)
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('tenant.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;

        Category::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría creada');
    }

    public function edit(Category $category)
    {
        $this->authorizeCategory($category);

        return view('tenant.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')
                    ->ignore($category->id)
                    ->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría actualizada');
    }

    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Categoría eliminada');
    }

    protected function authorizeCategory(Category $category): void
    {
        abort_if($category->tenant_id !== auth()->user()->tenant_id, 403);
    }
}
