<html>
<head>
  <style>
    @page {size: 7cm 12cm portrait; }
  </style>
</head>
<body>
  <table>
   <tr>
     <td style='text-align:middle;vertical-align:middle;padding-left:20px;'>
	 <p class="text-title">
	<span style="font-size:7pt;">TRACKING ORDER </span>					
	</p>
	 <?php
	 $url = URL('tracking/'.$kode);	
	 ?>
	 <img height="120" width="120" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" />
	  </td>
    </tr>
    </table> 
</body>
</html>