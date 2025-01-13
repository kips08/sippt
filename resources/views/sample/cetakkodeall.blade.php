<html>
<head>
<style>
t1 {
  letter-spacing: 6px;
}
</style>
</head>
<body>
<table border="0">

<?PHP

//for ($i=1; $i <= $jml; $i++) {
//echo "<tr><td>";
//echo '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG($kodesample, "C128") . '" alt="barcode"   />';
//echo "<br>";
//echo  DNS1D::getBarcodeHTML($kodesample, 'C39+',0.8,50);
//echo "<t1>".$kodesample."</t1>";
///echo "<br>";
//}
//echo "</td></tr>";
//echo "</table>";

// echo DNS1D::getBarcodeSVG('4445645656', 'PHARMA2T',3,33);
// echo DNS1D::getBarcodeHTML('4445645656', 'PHARMA2T',3,33);
// echo '<img src="' . DNS1D::getBarcodePNG('4', 'C39+',3,33) . '" alt="barcode"   />';
// echo DNS1D::getBarcodePNGPath('4445645656', 'PHARMA2T',3,33);

//echo '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG('4sssdsd4242', 'C39+',1,80) . '" alt="barcode"   />';


?>

<table width="770" border="0" width="90%">
	<tr>
	<td style="white-space:nowrap" width="5%" align="left"></td>
	<td width="40%" align="left">
	<?php
	foreach($sample as $p)	
	{
		for ($i=1; $i <= $jml; $i++) {
			echo "<br>";
			echo  DNS1D::getBarcodeHTML($p->kode_sample, 'C39+',0.8,50);
			echo "<t1>".$p->kode_sample."</t1>";
			echo "<br>";
		}
	}
	?>
	</td>
	<td style="white-space:nowrap" width="5%" align="left"></td>
	<td style="white-space:nowrap" width="40%" align="left">
	<?php
	foreach($sample1 as $p)	
	{
		for ($i=1; $i <= $jml; $i++) {
			echo "<br>";
			echo  DNS1D::getBarcodeHTML($p->kode_sample, 'C39+',0.8,50);
			echo "<t1>".$p->kode_sample."</t1>";
			echo "<br>";
		}
	}
	?>
	</td>
	<td style="white-space:nowrap" width="5%" align="left"></td>
	</tr>

</body>
</html>