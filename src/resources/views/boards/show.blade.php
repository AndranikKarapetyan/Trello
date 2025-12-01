@extends('layouts.app')

@section('title', $board->name)

@section('main-class', 'h-[calc(100vh-4rem)] overflow-hidden')

@section('content')
<div class="h-full flex flex-col" style="background-color: {{ $board->color }}20">
    {{-- Board Header --}}
    <div class="flex items-center justify-between px-4 py-3 bg-black/10">
        <div class="flex items-center space-x-4">
            <h1 class="text-xl font-bold text-gray-800">{{ $board->name }}</h1>
            <a href="{{ route('boards.edit', $board) }}" class="text-gray-600 hover:text-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </a>
        </div>
        <div class="flex items-center space-x-2">
            <form action="{{ route('boards.destroy', $board) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce board?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 px-3 py-1 rounded hover:bg-red-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Board Lists --}}
    <div class="flex-1 overflow-x-auto p-4">
        <div class="flex space-x-4 h-full" id="lists-container">
            @foreach($board->lists as $list)
                <div class="flex-shrink-0 w-72 bg-gray-100 rounded-lg flex flex-col max-h-full" data-list-id="{{ $list->id }}">
                    {{-- List Header --}}
                    <div class="p-3 flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">{{ $list->name }}</h3>
                        <div class="flex items-center space-x-1">
                            <form action="{{ route('lists.destroy', $list) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-1" onclick="return confirm('Supprimer cette liste?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Cards Container --}}
                    <div class="flex-1 overflow-y-auto px-3 pb-3 cards-container" data-list-id="{{ $list->id }}">
                        @foreach($list->cards as $card)
                            <div class="bg-white rounded-lg shadow-sm p-3 mb-2 cursor-pointer hover:bg-gray-50 card-item" 
                                 data-card-id="{{ $card->id }}"
                                 onclick="openCardModal({{ $card->id }}, '{{ addslashes($card->title) }}', '{{ addslashes($card->description ?? '') }}', '{{ $card->color }}', '{{ $card->due_date?->format('Y-m-d') }}')">
                                @if($card->color)
                                    <div class="w-full h-2 rounded mb-2" style="background-color: {{ $card->color }}"></div>
                                @endif
                                <p class="text-sm text-gray-800">{{ $card->title }}</p>
                                @if($card->due_date)
                                    <div class="mt-2 flex items-center text-xs text-gray-500">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $card->due_date->format('d/m/Y') }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Add Card Form --}}
                    <div class="p-3 border-t border-gray-200">
                        <form action="{{ route('cards.store', $list) }}" method="POST" class="add-card-form">
                            @csrf
                            <input type="text" name="title" required
                                   class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   placeholder="+ Ajouter une carte">
                        </form>
                    </div>
                </div>
            @endforeach

            {{-- Add List Form --}}
            <div class="flex-shrink-0 w-72">
                <form action="{{ route('lists.store', $board) }}" method="POST" class="bg-gray-100/80 rounded-lg p-3">
                    @csrf
                    <input type="text" name="name" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white"
                           placeholder="+ Ajouter une liste">
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Card Edit Modal --}}
<div id="cardModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
        <form id="cardEditForm" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Modifier la carte</h3>
                    <button type="button" onclick="closeCardModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
                        <input type="text" name="title" id="modalCardTitle" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="modalCardDescription" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Couleur</label>
                            <input type="color" name="color" id="modalCardColor"
                                   class="w-full h-10 border-0 rounded cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date limite</label>
                            <input type="date" name="due_date" id="modalCardDueDate"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center px-6 py-4 bg-gray-50 rounded-b-lg">
                <button type="button" onclick="deleteCard()" class="text-red-600 hover:text-red-800">
                    Supprimer
                </button>
                <div class="flex space-x-3">
                    <button type="button" onclick="closeCardModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Delete Card Form (hidden) --}}
<form id="deleteCardForm" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    let currentCardId = null;

    // Initialize Sortable for cards
    document.querySelectorAll('.cards-container').forEach(container => {
        new Sortable(container, {
            group: 'cards',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: function(evt) {
                const cardId = evt.item.dataset.cardId;
                const newListId = evt.to.dataset.listId;
                const newPosition = evt.newIndex;

                fetch('/cards/move', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        card_id: cardId,
                        list_id: newListId,
                        position: newPosition
                    })
                });
            }
        });
    });

    // Card Modal Functions
    function openCardModal(cardId, title, description, color, dueDate) {
        currentCardId = cardId;
        document.getElementById('cardEditForm').action = `/cards/${cardId}`;
        document.getElementById('modalCardTitle').value = title;
        document.getElementById('modalCardDescription').value = description;
        document.getElementById('modalCardColor').value = color || '#ffffff';
        document.getElementById('modalCardDueDate').value = dueDate || '';
        document.getElementById('cardModal').classList.remove('hidden');
        document.getElementById('cardModal').classList.add('flex');
    }

    function closeCardModal() {
        document.getElementById('cardModal').classList.add('hidden');
        document.getElementById('cardModal').classList.remove('flex');
        currentCardId = null;
    }

    function deleteCard() {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette carte?')) {
            const form = document.getElementById('deleteCardForm');
            form.action = `/cards/${currentCardId}`;
            form.submit();
        }
    }

    // Handle card edit form submission via AJAX
    document.getElementById('cardEditForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeCardModal();
                location.reload();
            }
        });
    });

    // Close modal on outside click
    document.getElementById('cardModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCardModal();
        }
    });
</script>
@endpush
