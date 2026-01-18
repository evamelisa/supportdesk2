@extends('layout.app')

@section('content')

@if (section('success'))
    <p>{{ section('success') }}</p>
@endif
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama Tiket</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tickets as $ticket)
        <tr>
            <td>{{ $loop->index+1 }}</td>
            <td>
                <a href="{{ route('tickets.show', $ticket->id) }}">
                    {{ $ticket->title }}</a>
            </td>
            <td>{{ $ticket->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
