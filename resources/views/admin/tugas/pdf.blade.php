<h1 align="center">Data Tugas</h1>
<h3 align="center">{{$tanggal}}</h3>
<h3 align="center">{{$jam}}</h3>
<hr>
<table width="100%" border="1px" style="border-collapse:collapse" align="center">
    <thead>
    <tr>
        <th width="15">No</th>
        <th width="15">Nama</th>
        <th width="15">Email</th>
        <th width="15">Tugas</th>
        <th width="15">Tanggal Mulai</th>
        <th width="15">Tanggal Selesai</th>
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