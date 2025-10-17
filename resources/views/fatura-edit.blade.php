<x-layouts.app :title="__('Faturas')">
    <div class="block h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="w-full mx-auto mt-6 flex justify-center">
            <h1 class="mb-1 font-medium mx-auto">Alterar Fatura</h1>
        </div>
        <div class="w-[448px] mx-auto mt-6">
            <form action="{{route('fatura.editar', $fatura->id)}}" method="post">
                @csrf
                <input type="hidden" name="uuid" value="{{$fatura->uuid}}">
                <div class="mt-2">
                    <flux:input wire:model="nome" :label="__('Nome')" type="text" value="{{$fatura->nome}}" required/>
                </div>
                <div class="mt-2">
                    <flux:select wire:model="tipo_pagamento" :label="__('Forma de Pagamento')" placeholder="Selecione a forma...">
                        <option @selected($fatura->tipo_pagamento=="1") value="1">Débito</option>
                        <option @selected($fatura->tipo_pagamento=="2") value="2">Crédito</option>
                    </flux:select>
                </div>
                <div class="mt-2">
                    <flux:select wire:model="categoria" :label="__('Categorias')" placeholder="Selecione a categoria...">
                        @foreach ($categorias as $categoria)
                            <option @selected($fatura->categoria_id==$categoria->id) value="{{$categoria->id}}">{{$categoria->nome}}</option>
                        @endforeach
                    </flux:select>
                </div>

                <flux:button variant="primary" type="submit" class="w-50 mx-auto mt-6" data-test="edit-fatura-button">
                    {{ __('Salvar') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts.app>
