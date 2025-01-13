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
                <th colspan="3" class="text-title" style="text-align:center; width:100%">Laporan Transaksi Kalibrasi</th>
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
        <table >
            <tr>
                        
              <th style="text-align:center; width:4%">No.</th>
              <th style="text-align:center; ">Nomor Order</th>
              <th style="text-align:center; ">Nama Pelanggan</th>
              <th style="text-align:center; ">Tanggal Order</th>
              <th style="text-align:center; ">Tanggal Selesai</th>
              <th style="text-align:center; ">Satker</th>
              <th style="text-align:center; ">Keterangan Pengujian</th>
              <th style="text-align:center; ">Uraian</th>
              <th style="text-align:center; ">Keterangan Lainya</th>						
              <th style="text-align:center; ">Nilai</th>						
            </tr>
            <?php
            $i = 1;
            if (!empty($pengajuan)) {
              foreach ($pengajuan as $n) {
        
                if($n->jns_pengujian=="Pengujian"){
                  $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                } else { 
                  $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                }
                echo '<tr>';
                echo '<td align="center" style="vertical-align: top;">' . $i++ . '.</td>';
                echo '<td style="vertical-align: top;">'. $n->no_berita_acara . '</td>';
                echo '<td style="vertical-align: top;">'. $n->nama_pelanggan . '</td>';
                echo '<td style="vertical-align: top;">'.date("d-m-Y", strtotime($n->tanggal)).'</td>';
                echo '<td style="vertical-align: top;">'.date("d-m-Y", strtotime($n->tanggal_selesai)).'</td>';
                echo '<td style="vertical-align: top;">' . $n->nama_satker. '</td>';
                echo '<td style="vertical-align: top;">'. $n->merek_sample . '</td>';
                echo '<td style="vertical-align: top;">'.$n->ket_pengujian . '</td>';
                echo '<td style="vertical-align: top;">'. $n->uraian_pengujian . '</td>';						
                              echo '<td style="vertical-align: top;text-align:right;">'. number_format($n->total_bayar, 0,",","."). '</td>';							
                echo '</tr>';
              }
            }
            ?>
          </tbody>
        </table>
        </body>
</html>
