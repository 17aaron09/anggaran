<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include librari phpmailer
include('phpmailer/Exception.php');
include('phpmailer/PHPMailer.php');
include('phpmailer/SMTP.php');

$email_pengirim = 'avinrizky@gmail.com'; // Isikan dengan email pengirim
$nama_pengirim = 'IT NUSAPUTERA'; // Isikan dengan nama pengirim
$email_penerima = 'yulianaponiyati1@gmail.com'; // Ambil email penerima dari inputan form
//$email_penerima1 = 'pradipta886@gmail.com'; // Ambil email penerima dari inputan form
$subjek = 'Notifikasi Sistem Informasi'; // Ambil subjek dari inputan form
$pesan = 'Anda Mendapatkan Proposal Baru'; // Ambil pesan dari inputan form
//$attachment = $_FILES['attachment']['name']; // Ambil nama file yang di upload

$mail = new PHPMailer;
$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';
$mail->Username = $email_pengirim; // Email Pengirim
$mail->Password = 'ptgchqifyvtopzep'; // Isikan dengan Password email pengirim
$mail->Port = 465;
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'ssl';
// $mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging

$mail->setFrom($email_pengirim, $nama_pengirim);
$mail->addAddress($email_penerima, '');
//$mail->addAddress($email_penerima1, '');
$mail->isHTML(true); // Aktifkan jika isi emailnya berupa html

// Load file content.php
ob_start();
include "content.php";

$content = ob_get_contents(); // Ambil isi file content.php dan masukan ke variabel $content
ob_end_clean();

$mail->Subject = $subjek;
$mail->Body = $content;
$mail->AddEmbeddedImage('image/logo.png', 'logo_mynotescode', 'logo.png'); // Aktifkan jika ingin menampilkan gambar dalam email

    $send = $mail->send();

    if($send){ // Jika Email berhasil dikirim
        header("Location: index7614.php");
    }else{ // Jika Email gagal dikirim
        echo "<h1>Notifikasi Email gagal dikirim</h1><br /><a href='index7614.php'>Kembali ke Form</a>";
        // echo '<h1>ERROR<br /><small>Error while sending email: '.$mail->getError().'</small></h1>'; // Aktifkan untuk mengetahui error message
    }

?>
