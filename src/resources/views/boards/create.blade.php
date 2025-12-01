@extends('layouts.app')

@section('title', 'Créer un Board')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Créer un nouveau Board</h1>

        <form action="{{ route('boards.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom du board *</label>
                <input type="text" name="name" id="name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       value="{{ old('name') }}"
                       placeholder="Ex: Projet Marketing">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          placeholder="Description du board...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="color" class="block text-sm font-medium text-gray-700 mb-2">Couleur</label>
                <div class="flex items-center space-x-3">
                    <input type="color" name="color" id="color" value="{{ old('color', '#0079bf') }}"
                           class="w-12 h-12 border-0 rounded cursor-pointer">
                    <span class="text-sm text-gray-500">Choisissez une couleur pour votre board</span>
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('boards.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Créer le Board
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
