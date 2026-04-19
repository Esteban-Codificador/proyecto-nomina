<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemParameter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParametroController extends Controller
{
    public function index(Request $request): View
    {
        $query = SystemParameter::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('key', 'ilike', "%{$request->search}%")
                  ->orWhere('description', 'ilike', "%{$request->search}%");
            });
        }

        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }

        $items = $query->orderBy('group')->orderBy('key')->paginate(20)->withQueryString();
        $groups = SystemParameter::select('group')->distinct()->orderBy('group')->pluck('group');

        return view('admin.parametros.index', compact('items', 'groups'));
    }

    public function create(): View
    {
        return view('admin.parametros.form', ['item' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', 'unique:system_parameters,key'],
            'value' => ['nullable', 'string'],
            'group' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:string,integer,boolean,json'],
        ]);

        SystemParameter::create($validated);

        return redirect()->route('admin.parametros.index')->with('success', 'Parametro creado correctamente.');
    }

    public function edit(int $id): View
    {
        $item = SystemParameter::findOrFail($id);

        return view('admin.parametros.form', compact('item'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = SystemParameter::findOrFail($id);

        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', "unique:system_parameters,key,{$id}"],
            'value' => ['nullable', 'string'],
            'group' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:string,integer,boolean,json'],
        ]);

        $item->update($validated);

        return redirect()->route('admin.parametros.index')->with('success', 'Parametro actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        SystemParameter::findOrFail($id)->delete();

        return redirect()->route('admin.parametros.index')->with('success', 'Parametro eliminado correctamente.');
    }
}
