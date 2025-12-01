@extends('layouts.app')

@section('title', 'Mes Boards')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Mes Boards</h1>
    <p class="text-gray-600 mt-2">Gérez vos projets avec des tableaux Kanban</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($boards as $board)
        <a href="{{ route('boards.show', $board) }}" 
           class="block bg-white rounded-lg shadow-md overflow-hidden card-hover transition-all duration-200">
            <div class="h-24" style="background-color: {{ $board->color }}"></div>
            <div class="p-4">
                <h3 class="font-semibold text-lg text-gray-800">{{ $board->name }}</h3>
                @if($board->description)
                    <p class="text-gray-600 text-sm mt-1 truncate">{{ $board->description }}</p>
                @endif
                <div class="mt-3 flex items-center text-sm text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    {{ $board->lists->count() ?? 0 }} listes
                </div>
            </div>
        </a>
    @empty
        <div class="col-span-full text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun board</h3>
            <p class="text-gray-500 mb-4">Commencez par créer votre premier board</p>
            <a href="{{ route('boards.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Créer un board
            </a>
        </div>
    @endforelse
</div>
@endsection
