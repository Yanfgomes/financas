<x-layouts.app :title="__('Categorias')">
    <div class="block h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="w-full mx-auto mt-6 flex justify-center">
            <h1 class="mb-1 font-medium mx-auto">Editar Categoria</h1>
        </div>
        <div class="w-[448px] mx-auto mt-6">
            <form action="{{route('categoria.editar', $categoria->id)}}" method="post">
                @csrf
                <flux:input
                wire:model="nome"
                :label="__('Nome')"
                type="text"
                value='{{$categoria->nome}}'
                required
                />
                <flux:button variant="primary" type="submit" class="w-50 mx-auto mt-6" data-test="create-categoria-button">
                    {{ __('Salvar') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts.app>
