@props(['books'])

<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-xs">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
            <tr>
                <th scope="col" class="px-6 py-4">Título</th>
                <th scope="col" class="px-6 py-4">Autor</th>
                <th scope="col" class="px-6 py-4">Gênero</th>
                <th scope="col" class="px-6 py-4">Ano</th>
                <th scope="col" class="px-6 py-4 text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            @foreach ($books as $book)
                <tr class="hover:bg-slate-50/75 transition-colors">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $book->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $book->author }}</td>
                    <td class="px-6 py-4 text-slate-600">
                        @if($book->genre)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $book->genre->name }}
                            </span>
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $book->year_of_publication ?? '—' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('books.show', $book) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-indigo-50 border border-indigo-700 text-indigo-600 transition-colors">
                                Ver
                            </a>
                            <a href="{{ route('books.edit', $book) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-indigo-50 border border-green-700 text-green-600 transition-colors">
                                Editar
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book->id) }}">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit"
                                    class="px-3 py-1.5 cursor-pointer rounded-lg text-xs font-medium hover:bg-indigo-50 border border-red-600 text-red-600 transition-colors">
                                    Excluir
                                </button>                            

                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if($books->hasPages())
    <div class="py-2 px-5 border-t border-slate-200 bg-slate-50">
        {{ $books->links() }}    
    </div>
    @endif
</div>
