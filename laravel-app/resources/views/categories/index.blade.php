<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>

    <style>
        /* ======= Cores e Fonte ======= */
        :root {
            --primary: #3a57e8;
            --primary-dark: #2f46ba;
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --warning: #f1c40f;
            --warning-dark: #d4ac0d;
            --bg: #f3f4f8;
            --text: #333;
            --radius: 8px;
        }

        body {
            font-family: "Inter", Arial, sans-serif;
            background: var(--bg);
            margin: 0;
            padding: 2rem;
            color: var(--text);
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1d1f27;
            margin-bottom: 1.5rem;
        }

        /* ======= Alert ======= */
        .status {
            background: #d8f8e3;
            border-left: 5px solid #2ecc71;
            padding: 1rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-weight: 500;
            color: #1e8a4b;
            animation: fadeIn .3s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-5px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* ======= Botões ======= */
        .button {
            display: inline-block;
            padding: 0.6rem 1rem;
            border-radius: var(--radius);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            color: white;
            transition: 0.2s;
            border: none;
        }

        .button-primary {
            background: var(--primary);
        }
        .button-primary:hover {
            background: var(--primary-dark);
        }

        .button-edit {
            background: var(--warning);
            color: #4d3d00;
        }
        .button-edit:hover {
            background: var(--warning-dark);
        }

        .button-delete {
            background: var(--danger);
        }
        .button-delete:hover {
            background: var(--danger-dark);
        }

        /* ======= Card da Tabela ======= */
        .card {
            background: white;
            padding: 1rem;
            border-radius: var(--radius);
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
            animation: fadeIn .4s ease;
        }

        /* ======= Tabela ======= */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th {
            background: #eef1fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #2f3a5b;
            border-bottom: 2px solid #dde2f1;
        }

        td {
            padding: 12px;
            color: #444;
            border-bottom: 1px solid #eee;
        }

        tr:hover td {
            background: #f5f7ff;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .pagination {
            margin-top: 1.2rem;
            text-align: center;
        }
    </style>

</head>

<body>

    <h1>📁 Categorias</h1>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <a class="button button-primary" href="{{ route('categories.create') }}">+ Nova Categoria</a>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Criada em</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>{{ $category->created_at?->format('d/m/Y H:i') }}</td>

                        <td class="actions">
                            <a class="button button-edit" href="{{ route('categories.edit', $category) }}">Editar</a>

                            <form action="{{ route('categories.destroy', $category) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Excluir esta categoria?');">
                                @csrf
                                @method('DELETE')
                                <button class="button button-delete" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 1rem;">
                            Nenhuma categoria cadastrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $categories->links() }}</div>

</body>
</html>
