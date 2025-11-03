<table>
    <thead>
        <tr>
            <th colspan="5" align="center">Data User</th>
        </tr>
    <tr>
        <th width="20">No</th>
        <th width="20">Nama</th>
        <th width="20">Email</th>
        <th width="20">Jabatan</th>
        <th width="20">Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach($user as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->jabatan }}</td>
            @if($item->is_tugas==false)
                <td>Belum Ditugaskan</td>
            @else
            <td>Sudah Ditugaskan</td>
            @endif
        </tr>
    @endforeach
    </tbody>
</table>