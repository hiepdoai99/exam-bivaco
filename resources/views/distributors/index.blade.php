@extends('layouts.master_layout')

@section('main_contents')
    <div class="p-4 w-full flex flex-col gap-4">
        <h2 class="text-xl font-semibold p-2">List Distributors</h2>
        <div class="flex w-full p-3 bg-white  rounded">
            <form method="GET" action="{{ route('distributors.index') }}" class=" flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email"
                    class="border border-gray-300 rounded px-4 py-2 w-[300px]">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Search
                </button>
            </form>
        </div>
        <div class="w-full rounded bg-white p-2">
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-6 py-3">#ID</th>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ajaxHotelTable">
                        @foreach ($distributors as $distributor)
                            <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                                <td class="px-6 py-4">{{ $distributor->id }}</td>
                                <td class="px-6 py-4">{{ $distributor->name }}</td>
                                <td class="px-6 py-4">{{ $distributor->email }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('distributors.show', $distributor->id) }}" class="text-blue-600 hover:underline">Detail</a>

                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center" id="paginationLinks">
                                {{ $distributors->links() }}
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection
