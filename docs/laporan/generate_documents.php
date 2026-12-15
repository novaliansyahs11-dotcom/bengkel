<?php
$dir=__DIR__;
$title='SISTEM INFORMASI BOOKING SERVICE BENGKEL HONDA BINTANG MOTOR BERBASIS WEB';
$sections=[
'BAB I PENDAHULUAN','Latar Belakang','Aplikasi booking digital dibutuhkan untuk mengelola jadwal service, status pekerjaan, pelanggan, motor, mekanik, transaksi, dan laporan pada Honda Bintang Motor.',
'BAB II LANDASAN TEORI','Sistem Informasi','Sistem informasi mengolah data menjadi informasi untuk mendukung operasional. Laravel dan MySQL digunakan untuk membangun aplikasi web relasional.',
'BAB III ANALISIS DAN PERANCANGAN','Use Case','Pelanggan dapat registrasi, login, mengelola motor, membuat booking, memantau status, membatalkan booking, dan melihat riwayat. Admin mengelola pelanggan, mekanik, motor, layanan, booking, transaksi, serta laporan.',
'BAB IV IMPLEMENTASI DAN PENGUJIAN','Hasil Pengujian','Migration dan seeder berhasil. Enam PHPUnit test lulus. Pembatasan role pelanggan berhasil dengan respons 403. Dashboard admin, landing, login, registrasi, motor, booking, dan proses transaksi telah diverifikasi.',
'BAB V PENUTUP','Kesimpulan','Aplikasi telah diimplementasikan secara lengkap untuk lingkungan pengembangan dan siap dikonfigurasi pada MySQL cloud dan Render.',
'DAFTAR PUSTAKA','Laravel Documentation, MySQL Documentation, Bootstrap Documentation, Chart.js Documentation.'
];
$doc=new ZipArchive();
$docx=$dir.'/SISTEM-INFORMASI-BOOKING-HONDA-BINTANG-MOTOR.docx';
$doc->open($docx,ZipArchive::CREATE|ZipArchive::OVERWRITE);
$doc->addFromString('[Content_Types].xml','<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
$doc->addFromString('_rels/.rels','<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
$body='<w:p><w:r><w:rPr><w:b/><w:sz w:val="34"/></w:rPr><w:t>'.htmlspecialchars($title).'</w:t></w:r></w:p>';
foreach($sections as $i=>$text){$body.='<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>'.htmlspecialchars($text).'</w:t></w:r></w:p>';if($i%2===1)$body.='<w:p><w:r><w:t> </w:t></w:r></w:p>';}
$document='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'.$body.'<w:sectPr/></w:body></w:document>';
$doc->addFromString('word/document.xml',$document);
$doc->close();

$lines=[$title,'','BAB I PENDAHULUAN','Latar Belakang: Aplikasi booking digital dibutuhkan untuk mengelola jadwal service dan status pekerjaan.','Identifikasi Masalah: Pencatatan manual berisiko benturan jadwal dan sulit dilacak.','Rumusan Masalah: Bagaimana mengelola akun, motor, layanan, booking, riwayat, transaksi, dan laporan secara terintegrasi?','BAB II LANDASAN TEORI','Sistem Informasi: Mengolah data menjadi informasi operasional.','Website dan Booking Online: Pelanggan dapat memilih layanan dan jadwal dari browser.','Laravel dan MySQL: Framework dan database relasional yang digunakan.','BAB III ANALISIS DAN PERANCANGAN','Use Case: Pemisahan akses Admin dan Pelanggan.','Flowchart: Login, pilih motor, pilih layanan, pilih jadwal, validasi slot, konfirmasi admin, dikerjakan, selesai.','BAB IV IMPLEMENTASI DAN PENGUJIAN','Migration dan seeder berhasil.','Enam PHPUnit test lulus.','Role pelanggan dibatasi dengan akses 403 ke halaman admin.','Screenshot tersedia di docs/screenshots/.','BAB V PENUTUP','Kesimpulan: Aplikasi booking berhasil diimplementasikan.','Saran: Gunakan MySQL cloud, ganti password default, aktifkan HTTPS dan backup database.','DAFTAR PUSTAKA','Laravel Documentation, MySQL Documentation, Bootstrap Documentation, Chart.js Documentation.'];
$objects=[];
$offsets=[];
$objects[]='1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj';
$objects[]='2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj';
$stream="BT /F1 12 Tf 50 790 Td 14 TL";
foreach($lines as $line){$safe=str_replace(['\\','(',')'],['\\\\','\\(','\\)'],mb_convert_encoding($line,'UTF-8','UTF-8'));$stream.=" (".$safe.") Tj T*";}
$stream.=' ET';
$objects[]='3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>endobj';
$objects[]='4 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj';
$objects[]='5 0 obj<< /Length '.strlen($stream).' >>stream'."\n".$stream."\n".'endstream endobj';
$pdf="%PDF-1.4\n";
foreach($objects as $i=>$obj){$offsets[$i]=strlen($pdf);$pdf.=$obj."\n";}
$xref=strlen($pdf);$pdf.="xref\n0 6\n0000000000 65535 f \n";
foreach($offsets as $offset){$pdf.=sprintf("%010d 00000 n \n",$offset);}
$pdf.="trailer<< /Size 6 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
file_put_contents($dir.'/SISTEM-INFORMASI-BOOKING-HONDA-BINTANG-MOTOR.pdf',$pdf);
echo "DOCX and PDF created\n";
