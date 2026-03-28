<?php

<a href="{{ route('owners.create') }}">Pridėti savininką</a>

<table>
@foreach($owners as $owner)
    <tr>
        <td>{{ $owner->name }}</td>
        <td>{{ $owner->surname }}</td>
        <td>{{ $owner->phone }}</td>
        <td>{{ $owner->email }}</td>
        <td>{{ $owner->address }}</td>
        <td>
            <a href="{{ route('owners.edit', $owner->id) }}">Redaguoti</a>

            <form method="POST" action="{{ route('owners.destroy', $owner->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Trinti</button>
            </form>
        </td>
    </tr>
    @endforeach
    </table>
