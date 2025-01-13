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
                        <th style="text-align:center; ">Tanggal Pengajuan</th>
                        <th style="text-align:center;">Kategori</th>
                        <th style="text-align:center;">Keterangan</th>
                        <th style="text-align:center;">Tgl Mulai</th>
                        <th style="text-align:center;">Status Terakhir</th>
                        <th style="text-align:center;">SLA/Waktu Selesai</th>
                    </tr>
                    <?php
                        $i =1;

                        if(!empty($pengajuan)){
                            foreach($pengajuan as $n){
                                $info = '';
                                $view = '';
                                //$waktu=date_create($n->waktu);
                                $w1 = ($n->waktu*0.5)*60;
                                $w2 = ($n->waktu*0.3)*60;
                                $w3 = ($n->waktu*0.2)*60;
                                $date1 = strtotime($n->start);
                                if($n->stat == 1)
                                {
                                $sekarang = date('Y-m-d H:i:s');
                                }else
                                {
                                $sekarang = $n->end;
                                }

                                $date2 = strtotime($sekarang);
                                $diff = abs($date2 - $date1);
                                $years = floor($diff / (365*60*60*24));
                                $months = floor(($diff - $years * 365*60*60*24)/ (30*60*60*24));
                                $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
                                $hours = floor(($diff - $years * 365*60*60*24- $months*30*60*60*24 - $days*60*60*24)/(60*60));
                                $minutes = floor(($diff - $years * 365*60*60*24- $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
                                $totalwaktu = $days*60*24 + $hours*60 + $minutes;
                                $lamakerja = round($totalwaktu / 60,2);
                                $history = DB::table('tbl_inbox')
                                ->select('tbl_inbox.*','users.name')
                                ->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id')						
                                ->where('tbl_inbox.id_pengajuan', $n->id_pengajuan)
                                ->where('tbl_inbox.status', 1)					
                                ->get();
                                //print_r($history);
                                if ($n->status == 4)
                                {
                                    $status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";					   
                                }					    
                                else
                                {
                                    $status = $n->aktivitas;	
                                    if(substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor')
                                    {
                                        $info = '';	
                                        foreach($history as $ph){
                                            $info = $info.', '.$ph->name;						
                                        }
                                        $status = "<b>Menunggu : </b>" .substr($info, 2);
                                    
                                    }else
                                    {
                                        $status = $n->aktivitas;	
                                    }							
                                }
                                
                                if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3)
                                {
                                $st ="<div style='background-color:red;color:white;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }
                                else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
                                {
                                $st ="<div style='background-color:yellow;color:red;'> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }

                                else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3)
                                {
                                $st ="<div style='background-color:green;color:white;'>  ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }
                                else
                                {
                                $st ="<div> ".$n->waktu."/".$lamakerja."-Jam</div>";
                                }

                                if($n->jns_pengujian=="Pengujian"){
                                    $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                                } else { 
                                    $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                                }

                                echo '<tr>';
                                echo '<td align="center" style="vertical-align: top;">'.$i++.'.</td>';
                                echo '<td style="vertical-align: top;">'.$n->created_at_kalibrasi.'</td>';
                                echo '<td style="vertical-align: top;">' . $jenisUji . '</td>';
                                echo '<td style="vertical-align: top;">'.$n->uraian_pengujian.'</td>';
                                echo '<td style="vertical-align: top;">'.$n->start.'</td>';
                                echo '<td style="vertical-align: top;">'.$status.' </td>';
                                echo '<td style="vertical-align: top;">'.$st.'</td>';

                                echo '</tr>';
                            }
                        }
                    ?>
            </table>
    </body>
</html>
        