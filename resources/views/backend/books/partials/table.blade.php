<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Tersedia</th>
            <th>Dipinjam</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ optional($book->category)->nama }}</td>
                <td>{{ $book->jumlah_total - $book->jumlah_dipinjam }}</td>
                <td>{{ $book->jumlah_dipinjam }}</td>
                <td>{{ $book->jumlah_total }}</td>
                <td class="action-cell">
                    <a href="{{ route('admin.books.show', $book->id) }}" class="btn-detail">Detail</a>
                    <a href="{{ route('admin.books.edit', $book->id) }}" class="btn-edit">Edit</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" align="center">Data tidak ditemukan</td>
            </tr>
        @endforelse
    </tbody>
</table>
