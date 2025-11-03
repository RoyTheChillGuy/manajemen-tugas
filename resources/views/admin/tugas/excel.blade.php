<table>
    <tr>
        <th colspan="6" align="center">Data Tugas</th>
    </tr>
    <thead>
        <tr>
            <th align="center" width="20">No</th>
            <th align="center" width="20">Nama</th>
            <th align="center" width="20">Email</th>
            <th align="center" width="20">Tugas</th>
            <th align="center" width="20">Tanggal Mulai</th>
            <th align="center" width="20">Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tugas as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $item->user->nama }}</td>
                <td align="center">{{ $item->user->email }}</td>
                <td align="center">{{ $item->tugas }}</td>
                <td align="center">{{ $item->tanggal_mulai }}</td>
                <td align="center">{{ $item->tanggal_selesai }}</td>
            </tr>
        @endforeach
    </tbody>
</table>