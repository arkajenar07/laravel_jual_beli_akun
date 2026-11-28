<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Game Account CRUD</h1>

    <table>
        <thead>
            <tr>
                <th>Email</th>
                <th>Password</th>
                <th>Additional Infos</th>
                <th>Created_at</th>
                <th>Action</th>
            </tr>
        </thead>
        <td>
            @forelse($game_accounts as $account)
            <tr>
                <td>{{ $account->email }}</td>
                <td>{{ $account->password }}</td>
                <td>{{ json_encode($account->additional_info) }}</td>
                <td>{{ $account->created_at }}</td>
                <td>
                    {{-- <a href="{{ route('game_accounts.edit', $account->id) }}">Edit</a> --}}
                    {{-- <form action="{{ route('game_account.destroy', $account->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Delete</button>
                    </form> --}}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data akun</td>
            </tr>
            @endforelse
        </td>
    </table>
</body>
</html>
