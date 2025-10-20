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
    <h4 style="text-align: center;">Kelas: <strong>{{ $kelasNama }}</strong></h4>
    <h4 style="text-align: center;">Tahun Ajaran: <strong>{{ $tahunAjaranNama }}</strong></h4>
    <h4 style="text-align: center;">Semester: <strong>{{ $semester }}</strong></h4>    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Kelas</th>
                <th>Guru</th>
                <th>Mapel</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jadmapels as $jadmapel)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jadmapel->hari }}</td>
                    <td>{{ $jadmapel->jam_mulai }} - {{ $jadmapel->jam_selesai }}</td>
                    <td>{{ $jadmapel->kelas->nama }}</td>
                    <td>{{ $jadmapel->guru->nama }}</td>
                    <td>{{ $jadmapel->mapel->nama }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
