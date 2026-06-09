<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterestRate;
use Illuminate\Http\Request;

class InterestRateController extends Controller
{
    public function index()
    {
        $rates = InterestRate::orderBy('type')->orderBy('order')->get();
        return view('admin.rates.index', compact('rates'));
    }

    public function create()
    {
        return view('admin.rates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => 'required|in:tabungan,deposito,kredit',
            'name'        => 'required|string|max:200',
            'period'      => 'nullable|string|max:50',
            'rate'        => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
            'order'       => 'integer',
        ]);
        InterestRate::create($data);
        return redirect()->route('admin.rates.index')->with('success', 'Suku bunga berhasil ditambahkan.');
    }

    public function edit(InterestRate $rate)
    {
        return view('admin.rates.edit', compact('rate'));
    }

    public function update(Request $request, InterestRate $rate)
    {
        $data = $request->validate([
            'type'        => 'required|in:tabungan,deposito,kredit',
            'name'        => 'required|string|max:200',
            'period'      => 'nullable|string|max:50',
            'rate'        => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
            'order'       => 'integer',
        ]);
        $rate->update($data);
        return redirect()->route('admin.rates.index')->with('success', 'Suku bunga berhasil diperbarui.');
    }

    public function destroy(InterestRate $rate)
    {
        $rate->delete();
        return redirect()->route('admin.rates.index')->with('success', 'Suku bunga berhasil dihapus.');
    }
}
