<html>
<head>
 	<style >
        .page_break { page-break-before: always; }

        div.page_break + div.page_break {
            page-break-before: always;
        }
		body{
			margin: 0px;
		}
		* {
            font-family: Verdana, Arial, sans-serif;
        }
		table{
			width: 100%;
			margin-left: 15px;
			border-collapse: collapse;
			empty-cells: show;
		}
		table tr td{
			font-size: 9pt;
			padding-left:5px;
			padding-right: 2px;
            border: 1px solid black;
		}
		table tr th{
			font-size: 10pt;
            font-weight: bold;
			vertical-align: middle;
			text-align: center;
            border: 1px solid black;
		}
		table tr{
			position: relative;
			margin-right: -20px;
		}
		.text-en{
			font-style: italic;
			font-weight: normal;
		}
		.text-title{
			text-align: center; 
			font-size: 14pt;
		}

        table#no-border tr th{
			border: 0px;
		}
		table#no-border tr td{
			border: 0px;
            text-align: left; 
		}

	</style>
    </head>
    <body>
        <table id="no-border">
            <tr >
                <th colspan="3" class="text-title" style="text-align:center; width:100%">Laporan Transaksi Pengujian</th>
            </tr>
            <tr>
                <td style="width:95px">Dibuat oleh</td>
                <td style="width:2px">:</td>
                <td >{{$oleh}}</td>
            </tr>
            <tr>
                <td style="width:95px">Tanggal</td>
                <td style="width:2px">:</td>
                <td >{{$tgl}}</td>
            </tr>
            <tr>
                <td style="width:95px">Periode</td>
                <td style="width:2px">:</td>
                <td >{{$periode}}</td>
            </tr>
        </table>
        <table >
            <tr>
                <th style="text-align:center; width:4%">No.</th>
                <th style="text-align:center; ">Nomor Order</th>
                <th style="text-align:center; ">Tgl Pengajuan</th>
                <th style="text-align:center; ">Jenis Pengujian</th>
                <th style="text-align:center; ">Keterangan Uji</th>
                <th style="text-align:center; ">Jenis Tarif</th>
                <th style="text-align:center; ">Status Pengajuan</th>
            </tr>
			<?php
				$i =1;
				if(!empty($draft)){
					foreach($draft as $n1){
			
						$status = "<div style='background-color:red;color:white;'>Draft</div>";
						

                        if($n1->jns_pengujian=="Pengujian"){
							$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n1->jns_pengujian . "</div>";
						 } else { 
							 $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n1->jns_pengujian . "</div>";
						 }	 
						 

						echo '<tr>';
						echo '<td align="center" style="vertical-align: top;">'.$i++.'.</td>';
						echo '<td style="vertical-align: top;">'.$n1->no_berita_acara.'</td>';
						echo '<td style="vertical-align: top;">'.$n1->created_at.'</td>';
						echo '<td style="vertical-align: top;">' . $jenisUji . '</td>';
						echo '<td style="vertical-align: top;">'.$n1->uraian_pengujian.'</td>';
                        echo '<td style="vertical-align: top;">'.$n1->jns_tarif.'</td>';
						echo '<td style="vertical-align: top;">'.$status.' </td>';

						echo '</tr>';
					}
			  }

				 if(!empty($pengajuan)){
					foreach($pengajuan as $n){
						if ($n->state == 4)
						{
                            $status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";
						}
                        else
                        {
						    $status = $n->output;
						}

                        if($n->jns_pengujian=="Pengujian"){						   
                            $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                        } else { 
                            $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                        }

                        echo '<tr>';
                        echo '<td align="center" style="vertical-align: top;">'.$i++.'.</td>';
                        echo '<td style="vertical-align: top;">'.$n->no_berita_acara.'</td>';
                        echo '<td style="vertical-align: top;">'.$n->created.'</td>';
                        echo '<td style="vertical-align: top;">' . $jenisUji . '</td>';
                        echo '<td style="vertical-align: top;">'.$n->uraian_pengujian.'</td>';
                        echo '<td style="vertical-align: top;">'.$n->jns_tarif.'</td>';
                        echo '<td style="vertical-align: top;">'.$status.' </td>';

                        echo '</tr>';
                    }
                }
			?>
	    </table>
    </body>
</html>
 