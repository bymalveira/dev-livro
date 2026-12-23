@props(['books'])

<div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm mt-10">
    <table class="min-w-full divide-y divide-gray-200 bg-white text-sm">
        <thead class="bg-gray-50 text-left font-medium text-gray-700">
            <tr>
                <th class="px-4 py-3">Título</th>
                <th class="px-4 py-3">Autor</th>
                <th class="px-4 py-3 text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($books as $book)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $book->name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $book->author }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-2 text-white font-medium">
                            <a href="#" class="bg-green-400 px-4 py-2 rounded-md shadow-md">Ver</a>
                            <a href="#" class="bg-blue-600 px-4 py-2 rounded-md shadow-md">Editar</a>
                            <a href="#" class="bg-red-500 px-4 py-2 rounded-md shadow-md">Excluir</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
