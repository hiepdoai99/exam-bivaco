<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Distributor::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $distributors = $query->orderByDesc('id')->paginate(15);
        return view('distributors.index', compact('distributors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $distributor = Distributor::with(['branches.orders', 'orders'])->findOrFail($id);

        $personalSales = $distributor->orders()->whereNull('branch_id')->sum('amount');

        $branchSales = 0;
        foreach ($distributor->branches as $branch) {
            $branchSales += $branch->orders->sum('amount');
        }

        $totalSales = $personalSales + $branchSales;

        $month = now()->format('Y-m');

        $hasBonus = $distributor->hasBonusForMonth($month);

        return view('distributors.show', compact('distributor', 'personalSales', 'branchSales', 'totalSales', 'hasBonus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
