<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-slate-900 text-white py-20 px-6 sm:px-8 rounded-2xl max-w-7xl mx-auto mt-6 mb-16 shadow-xl">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-30"></div>
        <div class="relative max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 mb-6">
                <i class="fa-solid fa-book-open"></i> Gerenciador de Biblioteca
            </span>
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-white mb-6">
                Controle total da sua lista de livros.
            </h1>
            <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                Organize, explore e gerencie sua coleção de leituras com facilidade e elegância em um sistema moderno desenvolvido em Laravel.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('books.index') }}"
                    class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-sm transition-all duration-200">
                    Ver catálogo completo &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- Livros Recentes -->
    <section class="max-w-7xl mx-auto px-6 sm:px-8 mb-20">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Livros recém-cadastrados</h2>
            <a href="{{ route('books.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Ver todos &rarr;
            </a>
        </div>

        @if($books->isEmpty())
            <div class="text-center py-16 bg-slate-50 rounded-2xl border border-slate-200">
                <p class="text-slate-500 font-medium">Nenhum livro cadastrado ainda.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($books as $book)
                    <x-ui.card :book="$book" />
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
