<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>

<?php 
    require 'connection.php';
    $kode = null;
    if(!empty($_GET['kode']))
    {
        $kode = $_GET['kode'];
    }
    if($kode == null)
    {
        header("Location: index7614.php");
    }
	if ( !empty($_POST))
    {
              
        // post values
        //$kode  = $_POST['kode'];
        //$jenjang = $_POST['jenjang'];
        $nama_proposal      = $_POST['nama_proposal'];
        $tanggal            = $_POST['tanggal'];
        $latarbelakang      = $_POST['latarbelakang'];
        $tujuan             = $_POST['tujuan'];
        $pos_anggaran       = $_POST['pos_anggaran'];
        $kode_pos_anggaran  = $_POST['kode_pos_anggaran'];
        $sarpra             = $_POST['sarpra'];
        $pendidikan         = $_POST['pendidikan'];
        $sdm                = $_POST['sdm'];
        $kesiswaan          = $_POST['kesiswaan'];
        $kehumasan          = $_POST['kehumasan'];
        $pic1               = $_POST['pic1'];
        $pic2               = $_POST['pic2'];
        $pic3               = $_POST['pic3'];
        $jabatan1           = $_POST['jabatan1'];
        $jabatan2           = $_POST['jabatan2'];
        $jabatan3           = $_POST['jabatan3'];
        
		// Update data
        $query = "Update proposal set nama_proposal='$nama_proposal',tanggal='$tanggal',latar_belakang='$latarbelakang',tujuan='$tujuan',pos_anggaran='$pos_anggaran',kode_pos_anggaran='$kode_pos_anggaran',sarpra='$sarpra',pendidikan='$pendidikan',sdm='$sdm',kesiswaan='$kesiswaan',humas='$kehumasan',pic1='$pic1',pic2='$pic2',pic3='$pic3',jabatan1='$jabatan1',jabatan2='$jabatan2',jabatan3='$jabatan3' where kode = '$kode' ";
        mysqli_query($con,$query);
		 header("Location: index7614.php");
    }
	else
	{
		
		$query = "SELECT * FROM proposal where kode = '$kode' ";
		$res    = mysqli_query($con,$query);
		
		$data=mysqli_fetch_array($res);
		
		//$kode  = $data['kode'];
        //$jenjang = $data['jenjang'];
        $nama_proposal      = $data['nama_proposal'];
        $tanggal            = $data['tanggal'];
        $latarbelakang      = $data['latar_belakang'];
        $tujuan             = $data['tujuan'];
        $pos_anggaran       = $data['pos_anggaran'];
        $kode_pos_anggaran  = $data['kode_pos_anggaran'];
        $sarpra             = $data['sarpra'];
        $pendidikan         = $data['pendidikan'];
        $sdm                = $data['sdm'];
        $kesiswaan          = $data['kesiswaan'];
        $kehumasan          = $data['humas'];
        $pic1               = $data['pic1'];
        $pic2               = $data['pic2'];
        $pic3               = $data['pic3'];
        $jabatan1           = $data['jabatan1'];
        $jabatan2           = $data['jabatan2'];
        $jabatan3           = $data['jabatan3'];
        
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Edit Proposal</title>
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
      <h4><a style='color:white;'target="_blank">Sistem Informasi Nusaputera</a></h4>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>
<!-- /.navbar -->

<div class="container">
    <div class="row">
        <div class="row">
            <h3>Edit Proposal</h3>
        </div>
            
        <form method="POST" action="update.php?kode=<?php echo $kode;?>">
		<div class="col-sm-5 col-sm-offset-3">
			<div class="form-group">
				<label for="nama_proposal">Nama Proposal</label>
				<input type="text" class="form-control" required="required" id="nama_proposal" value="<?php echo !empty($nama_proposal)?$nama_proposal:'';?>" name="nama_proposal" placeholder="Nama Proposal">
				<span class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label for="tanggal">Tanggal Proposal</label>
				<input type="date" class="form-control" required="required" id="tanggal" value="<?php echo !empty($tanggal)?$tanggal:'';?>" name="tanggal" placeholder="Tanggal Proposal">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="latarbelakang">Latar Belakang</label>
				<input type="text" class="form-control" required="required" id="latarbelakang" value="<?php echo !empty($latarbelakang)?$latarbelakang:'';?>" name="latarbelakang" placeholder="Latar Belakang">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="tujuan">Tujuan</label>
				<input type="text" class="form-control" required="required" id="tujuan" value="<?php echo !empty($tujuan)?$tujuan:'';?>" name="tujuan" placeholder="Tujuan">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="pos_anggaran">Pos Anggaran</label>
				<select class="form-control" id="pos_anggaran" name="pos_anggaran" value="<?php echo !empty($pos_anggaran)?$pos_anggaran:'';?>">
                <option selected="">silahkan pilih</option>
                <option value="Bos">Bos</option>
                <option value="Investasi">Investasi</option>
                <option value="RAPBS">RAPBS</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="kode_pos_anggaran">Kode Pos Anggaran</label>
				<input type="text" class="form-control" id="kode_pos_anggaran" value="<?php echo !empty($kode_pos_anggaran)?$kode_pos_anggaran:'';?>" name="kode_pos_anggaran" placeholder="Silahkan di isi jika sumber anggaran adalah RAPBS">
				<span class="help-block"></span>
			</div>
            
            <br>
            <hr>
            <h4>Silahkan Pilih Pihak-Pihak yang Terkait Dengan Proposal Tersebut</h4>
            
            <div class="form-group">
				<label for="sarpra">Sarpra</label>
				<select class="form-control" id="sarpra" name="sarpra" value="<?php echo !empty($sarpra)?$sarpra:'';?>">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="pendidikan">Pendidikan</label>
				<select class="form-control" id="pendidikan" name="pendidikan" value="<?php echo !empty($pendidikan)?$pendidikan:'';?>">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            
            <div class="form-group">
				<label for="sdm">SDM</label>
				<select class="form-control" id="sdm" name="sdm" value="<?php echo !empty($sdm)?$sdm:'';?>">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="kesiswaan">Kesiswaan</label>
				<select class="form-control" id="kesiswaan" name="kesiswaan" value="<?php echo !empty($kesiswaan)?$kesiswaan:'';?>">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="kehumasan">Kehumasan</label>
				<select class="form-control" id="kehumasan" name="kehumasan" value="<?php echo !empty($kehumasan)?$kehumasan:'';?>">
                <option value="menunggu">Terkait</option>
                <option value="">Tidak Terkait</option>
                </select>
				<span class="help-block"></span>
			</div>
            
            <br>
            <hr>
            <h4>Dengan ini mengajukan proposal di atas dengan sebaik-baiknya</h4>
            <h4>Pihak Pembuat Proposal</h4>

            
            <div class="form-group">
				<label for="pic1">Nama</label>
				<input type="text" class="form-control" required="required" id="pic1" value="<?php echo !empty($pic1)?$pic1:'';?>" name="pic1" placeholder="Nama 1">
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
            
            <div class="form-group">
				<label for="pic2">Nama</label>
				<input type="text" class="form-control" id="pic2" value="<?php echo !empty($pic2)?$pic2:'';?>" name="pic2" placeholder="Nama 2">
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
            
            <div class="form-group">
				<label for="pic3">Nama</label>
				<input type="text" class="form-control" id="pic3" value="<?php echo !empty($pic3)?$pic3:'';?>" name="pic3" placeholder="Nama 3">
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
    
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Update</button>
				<a class="btn btn btn-default" href="index7614.php">Back</a>
			</div>
            <br>
		</form>
		</div>
                
    </div> <!-- /row -->
</div> <!-- /container -->

</body>
</html>
