<x-layouts.app>
    <section class="container mx-auto py-16">

        <header class="text-center">
            <h2 class="text-4xl font-semibold">Coleção: </h2>
        </header>

        <x-ui.cards.table :books="$books" />
    </section>
</x-layouts.app>
