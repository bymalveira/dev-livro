<x-layouts.app>
    <section class="max-w-4xl mx-auto py-12 px-6 sm:px-8">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:underline hover:text-indigo-600 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao catálogo
            </a>

            <div class="flex items-center justify-center gap-5">
                <a 
                    href="{{ route('books.edit', $book->id) }}"
                    class="px-6 py-2 bg-white border border-green-500 rounded-lg text-green-500 hover:text-green-600 hover:bg-slate-100 font-medium shadow-2xl hover:border-green-600 transition-all duration-300"
                >
                    Editar Livro
                </a>

                <form method="POST" action="{{ route('books.destroy', $book->id) }}">
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit"
                        class="px-6 py-2 bg-white border border-red-500 rounded-lg text-red-500 hover:text-red-600 cursor-pointer hover:bg-slate-100 font-medium shadow-2xl hover:border-red-600 transition-all duration-300">
                        Excluir Livro
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden p-8 sm:p-12">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <div class="w-full md:w-1/3 bg-slate-100 rounded-xl overflow-hidden shadow-xs shrink-0">
                    <img src="{{ Storage::url($book->cover) }}"
                        alt="Capa do livro {{ $book->name }}" class="w-full h-auto object-cover">
                </div>

                <div class="flex-1">
                    @if($book->genre)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 mb-4">
                            {{ $book->genre->name }}
                        </span>
                    @endif

                    <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight mb-2">
                        {{ $book->name }}
                    </h1>

                    <p class="text-lg text-slate-600 mb-6">
                        Autor: <span class="font-semibold text-slate-900">{{ $book->author }}</span>
                    </p>

                    @if($book->year_of_publication)
                        <div class="mb-6">
                            <span class="text-sm text-slate-500 font-medium">Ano de Publicação:</span>
                            <span class="ml-2 text-sm font-semibold text-slate-900">{{ $book->year_of_publication }}</span>
                        </div>
                    @endif

                    @if($book->description)
                        <div class="border-t border-slate-100 pt-6 mt-6">
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-3">Sinopse / Descrição</h2>
                            <p class="text-slate-700 leading-relaxed">
                                {{ $book->description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
