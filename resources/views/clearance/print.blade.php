<!DOCTYPE html>
<html>
<head>
    <title>Surat Bebas Perpustakaan</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 35px; line-height: 1.5; font-size: 15px; }
        .header { text-align: center; margin-bottom: 15px; }
        .kop-surat { width: 110%; max-height: 150px; object-fit: contain; }
        .title { text-align: center; font-weight: bold; text-decoration: underline; font-size: 18px; }
        .number { text-align: center; margin-bottom: 20px; margin-top: -3px; }
        .content { margin-bottom: 40px; }
        .signature { float: right; width: 200px; text-align: left; }
        .signature-space { height: 100px; }
        .bold { font-weight: bold; }
        .justify { text-align: justify; line-height: 1.4; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $imagePath = public_path('images/kop-surat.jpeg');
            $imageData = file_exists($imagePath) ? base64_encode(file_get_contents($imagePath)) : '';
            $src = 'data:image/png;base64,' . $imageData;
        @endphp
        @if(file_exists($imagePath))
            <img src="{{ $src }}" class="kop-surat" alt="Kop Surat">
        @else
            <h2>PERPUSTAKAAN SEKOLAH</h2>
            <p>MA AL-MA'RUF MARGODADI</p>
        @endif
    </div>

    <div class="title">SURAT KETERANGAN BEBAS PERPUSTAKAAN</div>

    <p class="number"> Nomor: 02 / ... / MA / VIII / 2026 </p>

    <div class="content">
        <p> Yang bertanda tangan di bawah ini, Kepala Perpustakaan MA Al-Ma’ruf Margodadi, dengan ini
menerangkan bahwa: </p>
        <table style="margin-left: 5px; margin-bottom: 20px;">
            <tr>
                    <td width="150">Nama Siswa</td>
                    <td>: {{ $user->name }}</td>
            </tr>
            <tr>
                    <td>NIS/NISN</td>
                    <td>: {{ $user->nis }}</td>
            </tr>
            <tr>
                    <td>Kelas</td>
                    <td>: {{ $user->full_class ?? ('Kelas ' . $user->grade . ' ' . $user->class_name) }}</td>
            </tr>
            <tr>
                    <td>Keperluan</td>
                    <td>: <span class="bold"> *Syarat Pengambilan Ijazah / Rapor / Pindah Sekolah* </span> </td>
            </tr>
        </table>

        <p class="justify">Berdasarkan data administrasi yang ada, siswa yang bersangkutan dinyatakan
                <strong>
                telah mengembalikan seluruh buku koleksi perpustakaan
                </strong>
                yang pernah dipinjam dan
                <strong>
                tidak memiliki tanggungan denda
                </strong>
                atau kewajiban lainnya di Perpustakaan MA Al-Ma'ruf Margodadai.
        </p>
        <p class="justify">Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <p>Sumberejo, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
        <p>Mengetahui,
            <br>
Kepala Perpustakaan
            </p>
        <div class="signature-space"></div>
        <p>
Yeni Rahayu, S.T.
            <br>
            NIP.
            </p>
    </div>
</body>
</html>
