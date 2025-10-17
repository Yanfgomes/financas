<x-layouts.app :title="__('Faturas')">
    <div class="block h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="max-w-[335px] mx-auto mt-6 flex justify-center">
            <h1 class="mb-1 font-medium mx-auto">Faturas Recentes</h1>
        </div>
        <div class="max-w-[335px] mx-auto mt-6 flex justify-center">
            <a href="{{route('fatura.criar')}}">
                <flux:button variant="primary" type="submit" class="w-50 mx-auto mt-6" data-test="create-categoria-button">
                    {{ __('Criar') }}
                </flux:button>
            </a>
        </div>
        <div class="mx-auto mt-6" style="width: 50%;">
            {{--  Tabela de faturas  --}}
            @if (isset($faturas))
                    <div class="overflow-x-auto bg-gray-50 text-gray-800 shadow rounded-xl border border-gray-200">
                        <table class="w-full text-sm">
                        <thead class="bg-gray-200 text-gray-700 text-left">
                            <tr>
                            <th class="px-6 py-3 font-semibold">Nome</th>
                            <th class="px-6 py-3 font-semibold">Categoria</th>
                            <th class="px-6 py-3 font-semibold">Valor</th>
                            <th class="px-6 py-3 font-semibold">Data</th>
                            <th class="px-6 py-3 text-right font-semibold" colspan="2">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                                
                            @foreach ($faturas as $fatura)
                                <tr class="hover:bg-gray-100 transition-colors">
                                    <td class="px-6 py-3">{{$fatura->nome}} {{$fatura->extra}}</td>
                                    <td class="px-6 py-3">{{$fatura->categoria->nome}}</td>
                                    <td class="px-6 py-3">R$ {{number_format($fatura->valor,2,",",".")}}</td>
                                    <td class="px-6 py-3">{{date("d/m/Y", strtotime($fatura->data))}}</td>
                                    <td class="px-6 py-3">    
                                        <a href="{{route('fatura.show', $fatura->id)}}">
                                            <button class="p-2 text-blue-600 hover:text-blue-800 rounded-md" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                                </svg>
                                            </button>
                                        </a>
                                    </td>
                                    <td class="px-6 py-3">                                        
                                        <!-- Botão Excluir -->
                                        <form action="{{route('fatura.deletar', $fatura->id)}}" method="post">
                                            @csrf
                                            <button class="p-2 text-red-600 hover:text-red-800 rounded-md" title="Excluir" type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>
            @else
                <h1 class="mb-1 font-medium">Nenhuma fatura rescente cadastrada</h1>
            @endif
        </div>
        
    </div>
</x-layouts.app>
