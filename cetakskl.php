<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Cetak SKL</title>
<style>
    @media print
{    
    .no-print, .no-print *
    {
        display: none !important;
    }
}
</style>

<style type="text/css">
body{
	font-family:Times New Roman;
}

</style>


  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<!--  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">   -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
<div align="right"><button class="no-print" style="width:100%;height:40px;" onclick="window.print();">Cetak</button></div>

<?php
	include "phpqrcode/qrlib.php";
	include('database.php');
	$que = mysqli_query($db_conn, "SELECT * FROM data_konfig");
	$hsl = mysqli_fetch_array($que);
	
	$nisn = $_GET['nisn'];
	//$q = mysqli_query("SELECT * FROM data_siswa where noujian = '$noujian'");
	$q = mysqli_query($db_conn,"SELECT * FROM data_siswa WHERE nisn='$nisn'");
	if(mysqli_num_rows($q) > 0){
				$data = mysqli_fetch_array($q);
	
//	while($r = mysql_fetch_array($q))
//	{
  echo '<table width="800" align="center">
			<tbody>
				<tr>
					<td style="width: 77px;" rowspan="4"><img src="logo_jepara.png" alt=""  height="86" /></td>
					<td style="text-align: center;font-size:20px;"><b>'.$hsl['pemerintah'].'</b></td>
					<td style="width: 77px;" rowspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td style="text-align: center;font-size:20px;"><b>'.$hsl['dinas'].'</b></td>
				</tr>
				<tr>
					<td style="text-align: center;font-size:20px;"><b>'.$hsl['sekolah'].'</b></td>
				</tr>
				<tr>
					<td style="text-align: center;">'.$hsl['alamat'].'</td>
				</tr>
			</tbody>
		</table>
		<hr width="800" style="height:2px;border-width:2;color:gray;background-color:gray">	';
			
	echo '<table width="800" align="center">';
		
  
   echo '<tr>
    <td colspan="4"><div align="center">
      <p><b><u>SURAT KETERANGAN LULUS</u></b>
      <br>NOMOR : 122/ '.$data['no_surat'].' / JUNI /'.$hsl['tahun'].'</p>
    </div></td>
  </tr>';
  
  echo '<tr>
    <td colspan="4"><div align="justify">
      <br>
      <p>Yang bertanda tangan di bawah ini, Kepala SMP Negeri 2 Kedung menerangkan bahwa :</p>

    </div></td>
  </tr>';
  echo '<tr>
    <td height="26">&nbsp;</td>
    <td>Nama</td>
    <td colspan="2">: '.$data['nama'].' </td>
  </tr>';
  echo '<tr>
    <td height="26">&nbsp;</td>
    <td>Tempat, Tanggal Lahir</td>
    <td colspan="2">: '.$data['tempat_lahir'].', '.$data['tanggal_lahir'].' </td>
  </tr>';
  echo '<tr>
    <td height="26">&nbsp;</td>
    <td>Nama Orang tua/Wali</td>
    <td colspan="2">: '.$data['kelas'].'</td>
  </tr>';
  echo '<tr>
    <td  height="26" width="70">&nbsp;</td>
    <td width="165">NISN</td>
    <td colspan="2">: '.$data['nisn'].' </td>
  </tr>';  

  echo '<tr>
    <td colspan="4"><div align="justify">
      <p>dinyatakan <b>';

		if( $data['status'] == 1 ){echo 'LULUS';} else {echo 'TIDAK LULUS';}	  
	echo '</b> dari satuan pendidikan berdasarkan kriteria kelulusan SMP Negeri 2 Kedung Tahun Pelajaran 2019/2020';
		
		if( $data['agama'] == "" and $data['ppkn'] == "" and $data['bindo'] == "" and $data['mm'] == ""){
							echo '.';
						}
						else {  echo ', dengan nilai sebagai berikut :</p></div></td>
		  </tr>';					
						}					

if( $data['agama'] == "" and $data['ppkn'] == "" and $data['bindo'] == "" and $data['mm'] == ""){
					echo '<br/>';
				}
				else {  
  echo '<tr>
  <td colspan="4"><div align="justify">
  <table width="650" style="border: 1px solid black; border-collapse: collapse; margin-left: auto; margin-right: auto;">
    <tbody>
		<tr>
        <td style="border: 1px solid black;">NO</th>
		<td  style="border: 1px solid black;" align="center">MATA PELAJARAN</td>
        <td style="border: 1px solid black;" align="center">NILAI UJIAN SEKOLAH</td>
      </tr>
      <tr>
        <td style="border: 1px solid black;">1.</td>
		<td style="border: 1px solid black;">Pendidikan Agama dan Budi Pekerti</td>
        <td style="border: 1px solid black;" align="center">'.$data['agama'].'</td>
      </tr>
      <tr>
        <td style="border: 1px solid black;">2.</td>
		<td style="border: 1px solid black;">Pendidikan Pancasila dan Kewarganegaraan</td>
        <td style="border: 1px solid black;" align="center">'.$data['ppkn'].'</td>
      </tr>
      <tr>
        <td style="border: 1px solid black;">3.</td>
		<td style="border: 1px solid black;">Bahasa Indonesia</td>
        <td style="border: 1px solid black;" align="center">'.$data['bindo'].'</td>
      </tr>
        <td style="border: 1px solid black;">4.</td>
		<td style="border: 1px solid black;">Matematika</td>
        <td style="border: 1px solid black;" align="center">'.$data['mm'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">5.</td>
		<td style="border: 1px solid black;">Ilmu Pengetahuan Alam</td>
        <td style="border: 1px solid black;" align="center">'.$data['ipa'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">6.</td>
		<td style="border: 1px solid black;">Ilmu Pengetahuan Sosial</td>
        <td style="border: 1px solid black;" align="center">'.$data['ips'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">7.</td>
		<td style="border: 1px solid black;">Bahasa Inggris</td>
        <td style="border: 1px solid black;" align="center">'.$data['bing'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">8.</td>
		<td style="border: 1px solid black;">Seni Budaya</td>
        <td style="border: 1px solid black;" align="center">'.$data['senbud'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">9.</td>
		<td style="border: 1px solid black;">Pendidikan Jasmani, Olahraga dan Kesehatan</td>
        <td style="border: 1px solid black;" align="center">'.$data['penjas'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;">10.</td>
		<td style="border: 1px solid black;">Prakarya</td>
        <td style="border: 1px solid black;" align="center">'.$data['prakarya'].'</td>
      </tr>
	  </tr>
        <td style="border: 1px solid black;"></td>
		<td style="border: 1px solid black;" align="center">Rata-rata</td>
        <td style="border: 1px solid black;" align="center">'.$data['rata_rata'].'</td>
      </tr>
    </tbody>
	</table>
	</div></td>
	</tr>';
}
  echo '<tr>
    <td colspan="4"><div align="justify">
      <p>Surat Keterangan Lulus ini berlaku sementara sampai dengan diterbitkannya
         Ijazah Tahun Pelajaran 2019/2020, untuk menjadikan maklum bagi yang berkepentingan.</p>
      <p></p>
    </div></td>
  </tr>';
  
  
  echo '<tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td width="223" align="right"><img src="images/'.$data['nisn'].'.png" /></td>
    <td width="321"><br />
		<img src="images/ttdStempel.png" />  <br />
   
  </tr>';
  $namaSave = 'https://'.$_SERVER['SERVER_NAME'].'/cetakskl.php?nisn='.$data['nisn'];
  $lokasi2 = 'QRCODE/'.$data['nisn'].'.png';
  
  QRcode::png($namaSave, $lokasi2, QR_ECLEVEL_L, 5, 0);
  echo '<tr>
    <td colspan="4"><div align="justify">
      <p><img src='.$lokasi2.' /></p>
    </div></td>
  </tr>';

  echo '<tr>
    <td colspan="4"><p>&nbsp;</p>
    <p>Catatan :  <br />- Bagi siswa yang belum menyelesaikan administrasi harap segera diselesaikan.</td>
  </tr>';
echo '</table>';
}
?>
</body>
</html>