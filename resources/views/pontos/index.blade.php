<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoPonto - Gestão de Coleta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-green-700 mb-4">Pontos de Coleta Seletiva</h1>

        {{-- Exibição de erros de validação --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulário 1: Cadastrar Ponto de Coleta --}}
        <form action="{{ route('pontos.store') }}" method="POST" class="grid grid-cols-3 gap-3 mb-8">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Ponto" required class="border p-2 rounded">
            <input type="text" name="bairro" placeholder="Bairro" required class="border p-2 rounded">
            <input type="text" name="tipo_residuo" placeholder="Tipo de Resíduo" required class="border p-2 rounded">
            <button type="submit" class="col-span-3 bg-green-600 hover:bg-green-700 text-white py-2 rounded font-semibold">
                Cadastrar Ponto
            </button>
        </form>

        <hr class="my-6">

        {{-- Formulário 2: Registrar Descarte --}}
        <h2 class="text-xl font-bold text-blue-700 mb-4">Registrar Descarte</h2>
        <form id="form-descarte" action="" method="POST" class="grid grid-cols-3 gap-3 mb-8">
            @csrf
            <select id="select-ponto" required class="border p-2 rounded bg-white">
                <option value="" disabled selected>Selecione o Ponto...</option>
                @foreach($pontos as $ponto)
                    <option value="{{ $ponto->id }}" {{ !$ponto->ativo ? 'disabled' : '' }}>
                        {{ $ponto->nome }} ({{ $ponto->ativo ? 'Ativo' : 'Inativo' }})
                    </option>
                @endforeach
            </select>

            <input type="text" name="cidadao_nome" placeholder="Nome do Cidadão" value="{{ old('cidadao_nome') }}" required class="border p-2 rounded">
            
            <input type="number" step="0.01" min="0.01" name="peso_kg" placeholder="Peso (kg)" value="{{ old('peso_kg') }}" required class="border p-2 rounded">

            <button type="submit" class="col-span-3 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold">
                Registrar Descarte
            </button>
        </form>

        {{-- Tabela de Pontos --}}
        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Ponto</th>
                    <th class="border p-2 text-left">Bairro</th>
                    <th class="border p-2 text-left">Resíduo</th>
                    <th class="border p-2 text-right">Total Arrecadado (kg)</th>
                    <th class="border p-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pontos as $ponto)
                <tr>
                    <td class="border p-2">{{ $ponto->nome }}</td>
                    <td class="border p-2">{{ $ponto->bairro }}</td>
                    <td class="border p-2">{{ $ponto->tipo_residuo }}</td>
                    <td class="border p-2 text-right font-semibold">
                        {{ number_format($ponto->descartes_sum_peso_kg ?? 0, 2, ',', '.') }} kg
                    </td>
                    <td class="border p-2 text-center">{{ $ponto->ativo ? 'Ativo' : 'Inativo' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        const selectPonto = document.getElementById('select-ponto');
        const formDescarte = document.getElementById('form-descarte');

        selectPonto.addEventListener('change', function () {
            formDescarte.action = `/pontos/${this.value}/descartes`;
        });
    </script>
</body>
</html>
