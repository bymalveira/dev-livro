<x-layouts.app>
    <section class="max-w-3xl mx-auto px-6 py-12">
        <header class="flex flex-col gap-4">
            <a href="{{ route('books.index') }}" class="text-indigo-600 font-medium hover:underline">
                &larr; Voltar para Livros
            </a>
            <div>
                <h1 class="text-3xl sm:text-4xl font-semibold text-zinc-900">Editar Livro</h1>
                <p class="mt-1 text-zinc-500">Preencha os detalhes para editar um livro</p>
            </div>
        </header>

        <div class="mt-8 rounded-xl border border-zinc-200 bg-white p-6 sm:p-8 shadow-sm">
            <form method="POST" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf
                @method('PUT')
                {{-- Título --}}
                <x-forms.input name="name" :value="$book->name" label="Nome do Livro"
                    placeholder="Digite o título do livro" required />

                {{-- Autor --}}
                <x-forms.input name="author" :value="$book->author" label="Autor" placeholder="Digite o nome do autor"
                    required />

                {{-- Capa do Livro --}}
                <div class="flex flex-col gap-2">
                    <label for="cover" class="text-sm font-medium text-zinc-700">Capa do Livro</label>

                    {{-- Exibe a capa atual se ela existir --}}
                    @if ($book->cover)
                        <div class="mb-2 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Capa de {{ $book->name }}"
                                class="h-28 w-20 rounded-md border border-zinc-200 object-cover shadow-sm">
                            <span class="text-xs text-zinc-500">
                                Capa atual. Envie uma nova imagem abaixo apenas se desejar substituí-la.
                            </span>
                        </div>
                    @endif

                    <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp"
                        class="w-full rounded-lg border border-zinc-300 border-dashed p-3 text-sm text-zinc-500 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                {{-- Gênero e Ano de Publicação --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <x-forms.select name="genre_id" :selected="$book->genre_id" label="Gênero" placeholder="Selecione o Gênero" :options="$genres"
                        required />


                    <x-forms.input type="number" :value="$book->year_of_publication" name="year_of_publication" label="Ano de publicação" min="1000"
                        max="2099" required />
                </div>

                {{-- Descrição --}}
                <x-forms.textarea name="description" :value="$book->description" label="Descrição" placeholder="Digite a descrição do livro..." />

                <!-- Botões -->
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-zinc-200 pt-6">
                    <a href="{{ route('books.index') }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-center font-medium text-zinc-700 hover:bg-zinc-100">
                        Cancelar
                    </a>
                    <button type="submit"
                        class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2.5 font-medium text-white hover:bg-indigo-700">
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
