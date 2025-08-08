<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Export PDF - Data Penduduk</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px 5px; border: 1px solid #999; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Data Penduduk</h2>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>RT/RW</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penduduks as $data)
                <tr>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->nik }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->rt_rw }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
