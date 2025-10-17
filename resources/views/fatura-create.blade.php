<x-layouts.app :title="__('Faturas')">
    <div class="block h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="w-full mx-auto mt-6 flex justify-center">
            <h1 class="mb-1 font-medium mx-auto">Criar Nova Fatura</h1>
        </div>
        <div class="w-[448px] mx-auto mt-6">
            <form action="{{route('fatura.inserir')}}" method="post">
                @csrf
                <div class="mt-2">
                    <flux:input wire:model="nome" :label="__('Nome')" type="text" required/>
                </div>
                <div class="mt-2">
                    <flux:input wire:model="valor" :label="__('Valor')" type="text" id="valor" required/>
                </div>
                <div class="mt-2">
                    <flux:input wire:model="parcelas" :label="__('Parcelas')" type="text" id="parcelas" value="1" required/>
                </div>
                <div class="mt-2">
                    <flux:select wire:model="tipo_pagamento" :label="__('Forma de Pagamento')" placeholder="Selecione a forma...">
                        <flux:select.option value="1">Débito</flux:select.option>
                        <flux:select.option value="2">Crédito</flux:select.option>
                    </flux:select>
                </div>
                <div class="mt-2">
                    <flux:select wire:model="categoria" :label="__('Categorias')" placeholder="Selecione a categoria...">
                        @foreach ($categorias as $categoria)
                            <flux:select.option value="{{$categoria->id}}">{{$categoria->nome}}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
                <div class="mt-2">
                    <flux:input wire:model="data" :label="__('Data')" type="date" value="{{date('Y-m-d')}}" required/>
                </div>

                <flux:button variant="primary" type="submit" class="w-50 mx-auto mt-6" data-test="create-fatura-button">
                    {{ __('Criar') }}
                </flux:button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>
    <script>
         $('#valor').mask('000.000,00', {reverse: true});
         $('#parcelas').mask('00');
    </script>
</x-layouts.app>
