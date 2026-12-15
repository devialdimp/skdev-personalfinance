<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Perjanjian Pinjaman - {{ $piutang->peminjam->nama_peminjam }}</title>
    <style>
        /* Pengaturan Kertas Print */
        @page {
            size: A4;
            margin: 2cm 2.5cm;
        }

        /* Tipografi Dasar */
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            /* Background abu-abu untuk preview di layar */
        }

        /* Container Kertas */
        .document-container {
            width: 210mm;
            min-height: 297mm;
            padding: 2.5cm 3cm;
            /* Margin dalam standar dokumen legal */
            margin: 30px auto;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            position: relative;
        }

        /* Utilitas Teks & Margin */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .font-bold {
            font-weight: bold;
        }

        .mt-1 {
            margin-top: 10px;
        }

        .mt-2 {
            margin-top: 20px;
        }

        .mt-3 {
            margin-top: 30px;
        }

        .mt-4 {
            margin-top: 40px;
        }

        .mt-5 {
            margin-top: 50px;
        }

        /* Kop Surat */
        .header {
            text-align: center;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
        }

        .header::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            border-bottom: 1px solid #000;
        }

        .header h1 {
            font-size: 24pt;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #1a1a1a;
        }

        .header p {
            margin: 3px 0;
            font-size: 11pt;
        }

        /* Judul Surat */
        .title-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .title {
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }

        /* Konten Utama */
        .content {
            text-align: justify;
        }

        /* Tabel Identitas */
        .identity-table {
            width: 100%;
            margin-left: 20px;
            margin-bottom: 20px;
            margin-top: 10px;
            border-collapse: collapse;
        }

        .identity-table td {
            vertical-align: top;
            padding: 5px 0;
        }

        .col-label {
            width: 30%;
        }

        .col-separator {
            width: 3%;
            text-align: center;
        }

        .col-value {
            width: 67%;
        }

        /* List / Pasal Perjanjian */
        ol {
            padding-left: 25px;
            margin-top: 15px;
        }

        ol li {
            margin-bottom: 15px;
            text-align: justify;
            padding-left: 10px;
        }

        /* Tanda Tangan & Materai */
        .signature-box {
            display: table;
            width: 100%;
            margin-top: 60px;
        }

        .signature-col {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            position: relative;
        }

        .signature-space {
            height: 120px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }


        .materai {
            display: inline-block;
            border: 1px solid #666;
            background-color: #fdfdfd;
            padding: 15px 5px;
            font-size: 8pt;
            color: #666;
            width: 60px;
            text-align: center;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }

        /* Styling Tanda Tangan Digital Peminjam */
        .ttd-img {
            width: 140px;
            /* Kamu bisa memperbesar/memperkecil ukuran ini */
            height: auto;
            object-fit: contain;
            max-height: 100px;
            /* Menjaga agar gambar tidak melebihi tinggi ruang tanda tangan */
        }

        .digital-stamp {
            margin-top: -10px;
            width: 95px;
            height: 95px;
            border: 3px solid #c00000;
            border-radius: 50%;
            color: #c00000;
            font-family: Arial, sans-serif;
            font-weight: bold;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            line-height: 1.1;
            transform: rotate(-6deg);
            opacity: 0.85;
            position: relative;
        }

        .digital-stamp::before {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            border: 1.5px dashed #c00000;
            border-radius: 50%;
        }

        .digital-stamp .stamp-title {
            font-size: 8pt;
            letter-spacing: 0.5px;
        }

        .digital-stamp .stamp-sub {
            font-size: 6pt;
            margin-top: 2px;
        }


        /* Tombol Aksi */
        .action-buttons {
            text-align: center;
            margin: 0 auto 40px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            width: 210mm;
            box-sizing: border-box;
        }

        .btn {
            padding: 12px 25px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-size: 11pt;
            font-weight: bold;
            transition: 0.3s;
            margin: 0 10px;
        }

        .btn-print {
            background-color: #0d6efd;
        }

        .btn-print:hover {
            background-color: #0b5ed7;
        }

        .btn-close {
            background-color: #6c757d;
        }

        .btn-close:hover {
            background-color: #5c636a;
        }

        /* Mode Print */
        @media print {

            .no-print,
            .action-buttons {
                display: none !important;
            }

            body {
                background-color: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .document-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
                width: 100%;
                min-height: auto;
            }

            .materai {
                border-color: #333;
                color: #333;
            }
        }
    </style>
</head>

<body>

    <div class="document-container">

        <div class="header">
            <h1>DEVMP FINANCE</h1>
            <p>JL. HR. Soebrantas, Kota Pekanbaru, Provinsi Riau</p>
            <p>Telepon: +62 823-7997-9725 | Email: devmpsolutions@gmail.com</p>
        </div>

        <div class="title-container">
            <h2 class="title">SURAT PERJANJIAN PINJAMAN UANG</h2>
        </div>

        <div class="content">
            <p>Pada hari ini, tanggal
                <strong>{{ \Carbon\Carbon::parse($piutang->tanggal_meminjam)->translatedFormat('d F Y') }}</strong>,
                yang bertanda tangan di bawah ini:
            </p>

            <table class="identity-table">
                <tr>
                    <td class="col-label">Nama Instansi</td>
                    <td class="col-separator">:</td>
                    <td class="col-value"><strong>DEVMP FINANCE</strong></td>
                </tr>
                <tr>
                    <td class="col-label">Alamat</td>
                    <td class="col-separator">:</td>
                    <td class="col-value">JL. HR. Soebrantas, Kota Pekanbaru, Provinsi Riau</td>
                </tr>
            </table>
            <p>Selanjutnya dalam surat perjanjian ini disebut sebagai <strong>PIHAK PERTAMA (Pemberi Pinjaman)</strong>.
            </p>

            <p class="mt-3">Dengan ini menyatakan memberikan pinjaman dana kepada:</p>
            <table class="identity-table">
                <tr>
                    <td class="col-label">Nama Peminjam</td>
                    <td class="col-separator">:</td>
                    <td class="col-value"><strong>{{ strtoupper($piutang->peminjam->nama_peminjam) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-label">No. Handphone</td>
                    <td class="col-separator">:</td>
                    <td class="col-value">{{ $piutang->peminjam->nohp_peminjam ?? '-' }}</td>
                </tr>
            </table>
            <p>Selanjutnya dalam surat perjanjian ini disebut sebagai <strong>PIHAK KEDUA (Penerima Pinjaman)</strong>.
            </p>

            <p class="mt-4">Kedua belah pihak telah sepakat untuk mengikatkan diri dalam suatu perjanjian pinjam
                meminjam uang dengan syarat dan ketentuan sebagai berikut:</p>

            <ol>
                @php
                    $formatter = new NumberFormatter('id', NumberFormatter::SPELLOUT);
                    $terbilang = ucwords($formatter->format($piutang->nominal_piutang));
                @endphp

                <li>
                    PIHAK PERTAMA memberikan pinjaman uang kepada PIHAK KEDUA sebesar <strong>Rp.
                        {{ number_format($piutang->nominal_piutang, 0, ',', '.') }}</strong> <em>({{ $terbilang }}
                        Rupiah)</em>.
                </li>

                <li>
                    PIHAK KEDUA bersedia dan berjanji akan mengembalikan pinjaman tersebut kepada PIHAK PERTAMA secara
                    penuh selambat-lambatnya pada tanggal
                    <strong>{{ $piutang->jatuh_tempo ? \Carbon\Carbon::parse($piutang->jatuh_tempo)->translatedFormat('d F Y') : '.....................................' }}</strong>.
                </li>

                <li>
                    PIHAK KEDUA bersedia dan berjanji untuk mengangsur pinjaman tersebut kepada
                    PIHAK PERTAMA setiap tanggal <strong>30</strong> pada setiap bulannya sebesar
                    <strong>Rp. 465.000</strong> selama <strong>10 (sepuluh) bulan</strong>.
                    Selanjutnya pada bulan berikutnya, PIHAK KEDUA berkewajiban membayar sisa
                    pinjaman sebesar <strong>Rp. 150.000</strong> hingga seluruh pinjaman
                    dinyatakan lunas.

                    Pembayaran terakhir dilakukan selambat-lambatnya pada tanggal
                    <strong>
                        {{ $piutang->jatuh_tempo
                            ? \Carbon\Carbon::parse($piutang->jatuh_tempo)->locale('id')->translatedFormat('d F Y')
                            : '.....................................' }}
                    </strong>.
                </li>

                <li>
                    Apabila di kemudian hari terjadi perselisihan atau perbedaan pendapat mengenai perjanjian ini, maka
                    kedua belah pihak sepakat untuk menyelesaikannya secara kekeluargaan atau mungkin mufakat yang
                    berlaku.
                </li>
            </ol>

            <p class="mt-4">Demikian surat perjanjian ini dibuat dalam keadaan sadar, sehat jasmani dan rohani, serta
                tanpa adanya paksaan dari pihak mana pun. Surat perjanjian ini disahkan secara digital oleh kedua belah
                pihak dan berlaku sebagai bukti yang sah.</p>
        </div>
        <div class="signature-box mt-5">

            <div class="signature-col">
                <p>PIHAK KEDUA (Peminjam),</p>

                <div class="signature-space">
                    <img src="{{ asset('adminlte/dist/assets/img/TTDDGTL.png') }}" alt="Tanda Tangan Peminjam"
                        class="ttd-img">
                </div>

                <p class="font-bold" style="text-decoration: underline;">
                    {{ strtoupper($piutang->peminjam->nama_peminjam) }}
                </p>
            </div>

            <div class="signature-col">
                <p>Pekanbaru,
                    {{ \Carbon\Carbon::parse($piutang->tanggal_meminjam)->translatedFormat('d F Y') }}
                </p>
                <p>PIHAK PERTAMA,</p>

                <div class="signature-space">
                    <div class="digital-stamp">
                        <div class="stamp-title">DEVMP FINANCE</div>
                        <div class="stamp-sub">PEKANBARU</div>
                        <div class="stamp-sub">LEGAL DIGITAL</div>
                        <div class="stamp-sub">{{ date('Y') }}</div>
                    </div>
                </div>

                <p class="font-bold" style="text-decoration: underline;">
                    DEVMP FINANCE
                </p>
            </div>

        </div>


    </div>

    <div class="action-buttons no-print">
        <button class="btn btn-print" onclick="window.print()">🖨️ Cetak Perjanjian</button>
        <button class="btn btn-close" onclick="window.close()">❌ Tutup Halaman</button>
    </div>

</body>

</html>
