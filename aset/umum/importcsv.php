<?php
include "koneksi.php";
?>
<html>
<head>
</head>
<body>
<h3>Import Data</h3>
<hr>
<form action="import.php" method="post" enctype="multipart/form-data">
<table width="100%" border="0">
<tr>
 <td width="150">Pilih File CSV</td>
 <td><input type="file" name="filecsv" required></td>
</tr>
<tr>
 <td width="150"></td>
 <td><button type="submit" >Import</button></td>
</tr>
<tr>
<td width="150"></td>
<td><button><a href="denah.php">&nbsp;Back</a></button></td></tr>
</table>
</form>
</body>
</html>
