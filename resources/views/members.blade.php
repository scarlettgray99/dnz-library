@extends('layouts.layout')

@section('content')
<div class="p-6 bg-gradient-to-br from-white via-sky-50 to-white min-h-screen">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-sky-700 mb-6">📚 Members</h1>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-sky-100 text-sky-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Joined At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                    @forelse($members as $member)
                        <tr class="hover:bg-sky-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $member->id }}</td>
                            <td class="px-6 py-4 text-sm font-medium">{{ $member->name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $member->email }}</td>
                            <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($member->created_at)->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-400">No members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
