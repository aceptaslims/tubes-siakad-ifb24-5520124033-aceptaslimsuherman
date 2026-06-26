<!DOCTYPE html>
<html>
<head>
    <title>KRS - {{ auth()->user()->npm }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.5; color: #000; }
        
        .header-doc { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .header-doc h2 { margin: 0; text-transform: uppercase; }

        .info-mahasiswa { margin-bottom: 20px; }
        .info-mahasiswa p { margin: 2px 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
    </style>
</head>
<body>

<div class="header-doc">
    <h2>Kartu Rencana Studi (KRS)</h2>
    <p>Sistem Informasi Akademik Mahasiswa</p>
</div>

<div class="info-mahasiswa">
    <p><b>Nama :</b> {{ auth()->user()->name }}</p>
    <p><b>NPM  :</b> {{ auth()->user()->npm }}</p>
</div>

<table>
    <thead>
        <tr>
            <th width="40">No</th>
            <th width="100">Kode MK</th>
            <th>Mata Kuliah</th>
            <th width="60">SKS</th>
        </tr>
    </thead>
    <tbody>
        @foreach($krs as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $item->matakuliah->kode_matakuliah }}</td>
            <td>{{ $item->matakuliah->nama_matakuliah }}</td>
            <td class="text-center">{{ $item->matakuliah->sks }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="3" style="text-align: right;">Total SKS</td>
            <td class="text-center">{{ $krs->sum(fn($i) => $i->matakuliah->sks ?? 0) }}</td>
        </tr>
    </tfoot>
</table>

<div style="margin-top: 50px; float: right; width: 200px;">
    <p style="text-align: center;">Cianjur, {{ date('d F Y') }}</p>
    <br><br><br>
    <p style="text-align: center;">( Mahasiswa )</p>
</div>

</body>
</html>