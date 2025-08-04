@extends('layouts.master_layout')

@section('main_contents')
<div class="w-full p-4">
    <form method="GET" action="{{ route('export.index') }}"  class="mb-6 flex gap-2">
        <input type="text" name="search" placeholder="Enter URL ..."
               class="w-full border px-4 py-2 rounded" value="{{ request('search') }}">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
    </form>

    @if (isset($error))
        <div class="text-red-600 mb-4">{{ $error }}</div>
    @endif

    @if ($data)
        <h1 class="text-2xl font-bold mb-4">{{ $data['title'] }}</h1>

        @if ($data['image'])
            <img src="{{ $data['image'] }}" alt="Ảnh đại diện" class="mb-4 max-w-full">
        @endif

        <div class="prose max-w-none">
            {!! $data['content'] !!}
        </div>
    @elseif (request('search'))
        <p class="text-gray-600">Không tìm thấy nội dung phù hợp.</p>
    @endif
</div>
@endsection
