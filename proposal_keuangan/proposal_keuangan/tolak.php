<?php 
    require 'connection.php';
    $kode = null;
    if(!empty($_GET['kode']))
    {
        $kode = $_GET['kode'];
    }
    if($kode == null)
    {
        header("Location: index8551.php");
    }
	if ( !empty($_POST))
    {
              
        // post values
        //$kode  = $_POST['kode'];
        //$jenjang = $_POST['jenjang'];
        $catatan        = $_POST['catatan'];
        
		// Update data
        $query = "Update proposal set status=concat('Ditolak Keuangan : ','$catatan'), keuangan='Ditolak' where kode = '$kode' ";
        mysqli_query($con,$query);
		 header("Location: index8551.php");
    }
	else
	{
		
		$query = "SELECT * FROM proposal where kode = '$kode' ";
		$res    = mysqli_query($con,$query);
		
		$data=mysqli_fetch_array($res);
		
		//$kode  = $data['kode'];
        //$jenjang = $data['jenjang'];
        $catatan        = $data[''];
        
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Rolak Proposal</title>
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
      <h4><a href="" style='color:white;'target="_blank">Sistem Informasi Nusaputera</a></h4>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>
<!-- /.navbar -->

<div class="container">
    
    <h4 class="text-left"><kbd>Tolak Proposal</kbd></h4>
    
    
    <div class="row">
        <div class="row">
            <br>
            <hr style="height:2px;border-width:0;color:gray;background-color:gray">
            <h3>Silahkan Berikan Alasan Terkait Penolakan Proposal</h3>
        </div>
            
        <form method="POST"  action="tolak.php?kode=<?php echo $kode;?>">
		<div class="col-sm-5 col-sm-offset-3" align="center">
            
            <div class="form-group">
            <label for="suplier_terpilih">Catatan</label>
            <!--<textarea class="form-control" rows="3" id="catatan" name="catatan"></textarea>-->
            <input type="text" class="form-control" rows="3" required="required" id="catatan" value="<?php echo !empty($catatan)?$catatan:'';?>" name="catatan" placeholder="">
            </div>
    
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Update</button>
				<a class="btn btn btn-default" href="index8551.php">Back</a>
			</div>
            <br>
		</form>
		</div>
                
    </div> <!-- /row -->
</div> <!-- /container -->

</body>
</html>
