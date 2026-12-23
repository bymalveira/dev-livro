<section class="container mx-auto py-16">
    <div class="bg-linear-to-t to-blue-400 from-blue-800 py-12 rounded-lg shadow-xl">
        <header class="text-center">
            <h2 class="text-4xl font-semibold text-white">Tudo o controle da sua lista de livros.</h2>
            <p class="my-5 text-gray-200 font-medium text-lg">Sistema de gerenciamento de livros, podendo adicionar, excluir e editar seus livros</p>
                <div class="text-gray-300">
                    <p>
                        Sistema feito em Laravel, com o intuito de aprender o Framework e seu ecossistema.
                    </p>
                    <p>Vá em
                        <a href="#" class="hover:underline font-semibold text-white">sobre</a>
                        para saber mais.
                    </p>
                </div>

            <div class="mt-6">
                <a
                    href={{ route('books.show') }}
                    class="px-6 py-2 bg-white text-black mt-10 font-medium rounded-md"
                >
                    Ver catalogo
                </a>
            </div>
        </header>
    </div>

    <div class="container mx-auto py-16">
        <h4 class="text-3xl font-semibold">Livros recem cadastrados: </h4>
    </div>
</section>
