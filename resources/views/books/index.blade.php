<x-layouts.app>
    <section class="max-w-7xl mx-auto py-12 px-6 sm:px-8">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Catálogo de Livros</h1>
                <p class="text-sm text-slate-500 mt-1">Explore todos os títulos cadastrados na sua biblioteca.</p>
            </div>

            <div>
                <a href={{ route('books.create') }} class="inline-block bg-indigo-600 hover:bg-indigo-700 hover:scale-105 px-6 py-2 text-white font-medium rounded-md transition-all duration-300">
                    + Adicionar Novo Livro
                </a>
            </div>
        </header>

        @if($books->isEmpty())
            <div class="text-center py-20 bg-slate-50 rounded-2xl border border-slate-200">
                <i class="fa-solid fa-books text-4xl text-slate-400 mb-4"></i>
                <p class="text-slate-600 font-medium">Nenhum livro encontrado no catálogo.</p>
            </div>
        @else
            <x-ui.table :books="$books" />
        @endif
    </section>
</x-layouts.app>
