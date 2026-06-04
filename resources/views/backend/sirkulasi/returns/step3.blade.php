@extends('layouts.admin')

@section('content')
    <h1>Step 3 - Rangkuman</h1>

    <p>ID Peminjaman: {{ session('return.loan_id') }}</p>

    <pre>
{{ print_r(session('return.books'), true) }}
</pre>

    <form method="POST" action="{{ route('sirkulasi.returns.final') }}">
        @csrf
        <button class="btn-primary">Selesaikan</button>
    </form>
@endsection
