@props(['book'])

<div class="bg-white rounded-2xl shadow-xs hover:shadow-md transition-all duration-200 border border-slate-200/80 overflow-hidden flex flex-col justify-between group">
    <!-- Imagem da Capa -->
    <div class="w-full h-48 bg-slate-100 overflow-hidden relative">
        <img src="https://placehold.co/400x300/4f46e5/ffffff?text={{ urlencode($book->name) }}"
            alt="Capa do livro {{ $book->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @if($book->genre)
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-900/75 text-white backdrop-blur-xs">
                {{ $book->genre->name }}
            </span>
        @endif
    </div>

    <!-- Conteúdo do Card -->
    <div class="p-6 flex flex-col flex-1 justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-900 leading-snug group-hover:text-indigo-600 transition-colors">
                {{ $book->name }}
            </h3>

            <p class="mt-1 text-sm text-slate-600">
                Por <span class="font-medium text-slate-900">{{ $book->author }}</span>
            </p>

            @if($book->description)
                <p class="mt-3 text-sm text-slate-500 line-clamp-2">
                    {{ $book->description }}
                </p>
            @endif

            <div class="mt-4 flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                    {{ $book->year_of_publication }}
                </span>
            </div>
        </div>

        <!-- Botão de Ação -->
        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('books.show', $book) }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                Ver detalhes
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</div>
