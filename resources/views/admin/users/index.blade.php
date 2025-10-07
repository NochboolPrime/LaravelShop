@extends('layouts.admin')

@section('admin')
<h1>Пользователи</h1>
<table>
    <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Админ</th><th></th></tr></thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->is_admin ? 'Да' : 'Нет' }}</td>
            <td><a href="{{ route('admin.users.show', $user) }}">Открыть</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection
