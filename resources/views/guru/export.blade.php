<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Pelajaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #66e266; color: #000; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Jadwal Pelajaran</h2>
    <h3 style="text-align: center;">Madrasah Aliyah Al Hasaniyah</h3>
    <h3 class="mb-4">Jadwal Pelajaran - {{ $guru->nama }}</h2>
    <table>
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam</th>
                <th>Kelas</th>
                <th>Mapel</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwal as $j)
                <tr>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    <td>{{ $j->kelas->nama }}</td>
                    <td>{{ $j->mapel->nama }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
