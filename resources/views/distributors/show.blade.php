@extends('layouts.master_layout')

@section('main_contents')
    <div class="p-4 w-full flex flex-col gap-4">
        <h2 class="text-xl font-semibold">Distributor Detail</h2>

        <div class="bg-white rounded p-4 shadow">
            <p><strong>ID:</strong> {{ $distributor->id }}</p>
            <p><strong>Name:</strong> {{ $distributor->name }}</p>
            <p><strong>Email:</strong> {{ $distributor->email }}</p>
            <p><strong>Personal Sales:</strong> {{ number_format($personalSales, 0, ',', '.') }} đ</p>
            <p class="mt-2 text-lg font-semibold text-green-700">
                👉 Total NPP: {{ number_format($totalSales, 0, ',', '.') }} đ
            </p>
            @if ($hasBonus)
                <p class="text-green-600 font-semibold">✔ Eligible for award</p>
            @else
                <p class="text-red-600 font-semibold">✖ Not eligible for prize</p>
            @endif
        </div>

        <div class="mt-6">
            <h3 class="text-lg font-semibold mb-2">Branches & Sales</h3>

            <div class="w-full rounded bg-white p-2">
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-3">Branch ID</th>
                                <th class="px-6 py-3">Branch Name</th>
                                <th class="px-6 py-3">Total Sales</th>
                            </tr>
                        </thead>
                        <tbody id="ajaxHotelTable">
                            @foreach ($distributor->branches as $branch)
                                <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                                    <td class="px-6 py-4">{{ $branch->id }}</td>
                                    <td class="px-6 py-4">{{ $branch->name }}</td>
                                    <td class="px-6 py-4">
                                        {{ number_format($branch->orders->sum('amount'), 0, ',', '.') }} đ

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>


        </div>

    </div>
@endsection
