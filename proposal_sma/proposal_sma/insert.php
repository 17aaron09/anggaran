<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>

<?php 
    if ( !empty($_POST)) {
        require 'connection.php';
        // validation errors
        $nama_proposalError  = null;
        $tanggalError        = null;
        
        // post values
        $kode               = $_POST['kode'];
        $nama_proposal      = $_POST['nama_proposal'];
        $tanggal            = $_POST['tanggal'];
        $latar_belakang     = $_POST['latarbelakang'];
        $tujuan             = $_POST['tujuan'];
        $pos_anggaran       = $_POST['anggaran'];
        $kode_pos_anggaran  = $_POST['kode_anggaran'];
        $sarpra             = $_POST['sarpra'];
        $pendidikan         = $_POST['pendidikan'];
        $sdm                = $_POST['sdm'];
        $kesiswaan          = $_POST['kesiswaan'];
        $humas              = $_POST['humas'];
        $pic1               = $_POST['pic1'];
        $pic2               = $_POST['pic2'];
        $pic3               = $_POST['pic3'];
        $jabatan1           = $_POST['jabatan1'];
        $jabatan2           = $_POST['jabatan2'];
        $jabatan3           = $_POST['jabatan3'];
        
        // validate input
        $valid = true;
        if(empty($nama_proposal)) {
            $nama_proposalError = 'Silahkan Isi Nama Proposal';
            $valid = false;
        }
        
        if(empty($tanggal)) {
            $tanggalError = 'Silahkan Isi Tanggal Pembuatan Proposal';
            $valid = false;
        }
        
        // insert data
        if ($valid) {
            
            mysqli_query($con,"INSERT INTO proposal Values(concat('SMA-',substring('$nama_proposal',-2),substring('$tanggal',8,3)),'$nama_proposal','$tanggal','SMA','$latar_belakang','$tujuan','$pos_anggaran','$kode_pos_anggaran','$sarpra','$pendidikan','menunggu','$sdm','$kesiswaan','$humas','menunggu','$pic1','$pic2','$pic3','$jabatan1','$jabatan2','$jabatan3','','','','','','','','','','','','','menunggu','tunggu acc','','','','','')");
			header("Location: send.php");
            //header("Location: https://api.chat-api.com/instance247578/sendMessage?token=dcq3oskidovamp6d&phone=6285645750565&body=test");
            
            
			
			
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Input Proposal</title>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	
	<style type="text/css">
	.navbar-default {
		background-color: #3b5998;
		font-size:18px;
		color:#ffffff;
	}
	</style>
</head>
<body>
<nav class="navbar navbar-default">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <h4><a style='color:white;'target="_blank">Sistem Informasi Proposal</a></h4>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>
<!-- /.navbar -->
<div class="container">
        <div class="row">
		<div class="col-sm-5 col-sm-offset-3"><h3>Tambah Data</h3>
        <form method="POST" action="">
			
			<div class="form-group ">
				<label for="inputLName">Nama Proposal</label>
				<input type="text" class="form-control" required="required" id="inputLName" name="nama_proposal" placeholder="Nama Proposal">
        		<span class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label for="inputAge">Tanggal Pembuatan proposal</label>
				<input type="date" required="required" class="form-control" id="inputAge" name="tanggal" placeholder="Umur">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
            <label for="latarbelakang">Latar Belakang</label>
            <textarea class="form-control" required="required" rows="3" id="latarbelakang" name="latarbelakang"></textarea>
            </div>
            
            <div class="form-group">
            <label for="tujuan">Tujuan</label>
            <textarea class="form-control" required="required" rows="3" id="tujuan" name="tujuan"></textarea>
            </div>
            
            <div class="form-group">
                <label for="anggaran">Sumber Anggaran</label>
                
                <select class="form-control" id="anggaran" name="anggaran">
                <option selected="">silahkan pilih</option>
                <option value="Bos">Bos</option>
                <option value="Investasi">Investasi</option>
                <option value="RAPBS">RAPBS</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="sumber">Silahkan isi nomor pos anggaran jika sumber dana adalah RAPBS</label>
				<input type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Khusus RAPBS">
        		<span class="help-block"></span>
			</div>
            <br>
            <hr>
            <h4>Silahkan Pilih Pihak-Pihak yang Terkait Dengan Proposal Tersebut</h4>
            
            <div class="form-group">
                <label for="inputterkait">Sarpra</label>
                
                <select class="form-control" id="sarpra" name="sarpra">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="inputterkait">Pendidikan</label>
                
                <select class="form-control" id="pendidikan" name="pendidikan">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="inputterkait">SDM</label>
                
                <select class="form-control" id="sdm" name="sdm">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="inputterkait">Kesiswaan</label>
                
                <select class="form-control" id="kesiswaan" name="kesiswaan">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="inputterkait">Kehumasan</label>
                
                <select class="form-control" id="humas" name="humas">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <br>
            <hr>
            
            <h4>Dengan ini mengajukan proposal di atas dengan sebaik-baiknya</h4>
            <h4>Pihak Pembuat Proposal</h4>
            <div class="form-group ">
				<label for="pic1">Nama</label>
				<input type="text" required="required" class="form-control" id="pic1" name="pic1" placeholder="Nama 1">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="jabatan1">Jabatan</label>
                
                <select class="form-control" id="jabatan1" name="jabatan1">
                <option value=""></option>
                <option value="Kepala Sekolah">Kepala Sekolah</option>
                <option value="Waka Sarpra">Waka Sarpra</option>
                <option value="Waka Pendidikan">Waka Pendidikan</option>
                <option value="Waka Humas">Waka Humas</option>
                <option value="Pudir">Pudir</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="pic2">Nama</label>
				<input type="text" required="required" class="form-control" id="pic2" name="pic2" placeholder="Nama 2">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="jabatan2">Jabatan</label>
                
                <select class="form-control" id="jabatan2" name="jabatan2">
                <option value=""></option>
                <option value="Kepala Sekolah">Kepala Sekolah</option>
                <option value="Waka Sarpra">Waka Sarpra</option>
                <option value="Waka Pendidikan">Waka Pendidikan</option>
                <option value="Waka Humas">Waka Humas</option>
                <option value="Pudir">Pudir</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="pic3">Nama</label>
				<input type="text" class="form-control" id="pic3" name="pic3" placeholder="Nama 3">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group">
                <label for="jabatan3">Jabatan</label>
                
                <select class="form-control" id="jabatan3" name="jabatan3">
                <option value=""></option>
                <option value="Kepala Sekolah">Kepala Sekolah</option>
                <option value="Waka Sarpra">Waka Sarpra</option>
                <option value="Waka Pendidikan">Waka Pendidikan</option>
                <option value="Waka Humas">Waka Humas</option>
                <option value="Pudir">Pudir</option>
                </select>
				<span class="help-block"></span>
			</div>
            <br>
            
			<div class="form-actions">
					<button type="submit" class="btn btn-success">Buat</button>
					<a class="btn btn btn-default" href="index7614.php">Kembali</a>
			</div>
            <br>
		</form>
        </div></div>        
    <!-- /row -->
</div>
</body>
</html>
