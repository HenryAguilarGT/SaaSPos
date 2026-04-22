<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Presentation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PresentationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $presentations = Presentation::where('tenant_id', auth()->user()->tenant_id)
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.presentations.index', compact('presentations', 'search'));
    }

    public function create()
    {
        return view('tenant.presentations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('presentations', 'name')->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;

        Presentation::create($data);

        return redirect()->route('presentations.index')
            ->with('success', 'Presentación creada');
    }

    public function edit(Presentation $presentation)
    {
        $this->authorizePresentation($presentation);

        return view('tenant.presentations.edit', compact('presentation'));
    }

    public function update(Request $request, Presentation $presentation)
    {
        $this->authorizePresentation($presentation);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('presentations', 'name')
                    ->ignore($presentation->id)
                    ->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $presentation->update($data);

        return redirect()->route('presentations.index')
            ->with('success', 'Presentación actualizada');
    }

    public function destroy(Presentation $presentation)
    {
        $this->authorizePresentation($presentation);

        $presentation->delete();

        return redirect()->route('presentations.index')
            ->with('success', 'Presentación eliminada');
    }

    protected function authorizePresentation(Presentation $presentation): void
    {
        abort_if($presentation->tenant_id !== auth()->user()->tenant_id, 403);
    }
}
