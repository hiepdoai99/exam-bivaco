@extends('layouts.master_layout')

@section('main_contents')
    <div class="p-4 w-full flex flex-col gap-4">
        <h2 class="text-xl font-semibold p-2">List Order</h2>

        <div class="w-full rounded bg-white p-2">
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-6 py-3">#ID</th>
                            <th class="px-6 py-3">Distributor</th>
                            <th class="px-6 py-3">Branches</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Created</th>
                    
                        </tr>
                    </thead>
                    <tbody id="ajaxHotelTable">
                        @foreach ($orders as $order)
                            <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                                <td class="px-6 py-4">{{ $order->id }}</td>
                                <td class="px-6 py-4">{{ $order->distributor->name }}</td>
                                <td class="px-6 py-4">{{ $order->branch->name ?? '-'}}</td>
                                <td class="px-6 py-4">
                                    {{ number_format($order->amount, 0, ',', '.') }} đ
                                </td>
                                <td class="px-6 py-4">
                                    {{ $order->created_at}}
                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center" id="paginationLinks">
                                {{ $orders->links() }}
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection
