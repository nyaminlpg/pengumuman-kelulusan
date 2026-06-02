<?php
include "database.php";
$que = mysqli_query($db_conn, "SELECT * FROM data_konfig");
$hsl = mysqli_fetch_array($que);
$timestamp = strtotime($hsl['tgl_pengumuman']);
//echo $timestamp;

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="aplikasi sederhana untuk menampilkan pengumuman hasil ujian nasional secara online">
    <meta name="author" content="slamet.bsan@gmail.com">
    <title>Pengumuman Kelulusan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/jasny-bootstrap.min.css" rel="stylesheet">
	<link href="css/kelulusan.css" rel="stylesheet">


	
</head>

<body>
                
	<div class="row" >
		<table class="table" >
			<tr>
				<td align="center"><img src="logosmp.png"  height="116" />
					<h3><b><?php echo $hsl['sekolah']; ?></b></h3>
					<p>PENGUMUMAN KELULUSAN <?=$hsl['tahun'] ?></p></td>
			</tr>
		</table>
	</div>	

    
    <div class="container">
		<!-- countdown -->
		
		<div id="clock" class="lead"></div>
		
		<div id="xpengumuman">
		<?php
		if(isset($_REQUEST['submit'])){
			//tampilkan hasil queri jika ada
			$nisn = $_REQUEST['nomor'];
			
			$hasil = mysqli_query($db_conn,"SELECT * FROM data_siswa WHERE nisn='$nisn'");
			if(mysqli_num_rows($hasil) > 0){
				$data = mysqli_fetch_array($hasil);
				
		?>
			<table class="table table-bordered">
				<tr><td width=35%>Nama Siswa</td><td><?php echo $data['nama']; ?></td></tr>
				<tr><td>NISN</td><td><?php echo $data['nisn']; ?></td></tr>
				<tr><td>Tempat, Tanggal lahir</td><td><?php echo $data['tempat_lahir'].', '.$data['tanggal_lahir']; ?></td></tr>
				<tr><td>Nama Orang tua/Wali</td><td><?php echo $data['kelas']; ?></td></tr>
				<tr><td>Jenis Kelamin</td><td><?php echo $data['jk']; ?></td></tr>
			<?php
				if( $data['no_ujian'] == !"" ){
					echo '<tr><td>Nomor Ujian</td><td>'.$data['no_ujian'].'</td></tr>';
				}
			?>		
			</table>
			
			<?php
				if( $data['agama'] == "" and $data['ppkn'] == "" and $data['bindo'] == "" and $data['mm'] == ""){
					echo '<br/>';
				
				}
				else {
			?>		
					<table class="table table-bordered">
						<tr><td><b>Mata Pelajaran</b></td><td align="center"><b>Nilai rata-rata</b></td></tr>
						<tr><td>Pendidikan Agama dan Budi Pekerti</td><td align="center"><?php echo $data['agama']; ?></td></tr>
						<tr><td>Pendidikan Pancasila dan Kewarganegaraan</td><td align="center"><?php echo $data['ppkn']; ?></td></tr>
						<tr><td>Bahasa Indonesia</td><td align="center"><?php echo $data['bindo']; ?></td></tr>
						<tr><td>Matematika</td><td align="center"><?php echo $data['mm']; ?></td></tr>
						<tr><td>Ilmu Pengetahuan Alam</td><td align="center"><?php echo $data['ipa']; ?></td></tr>
						<tr><td>Ilmu Pengetahuan Sosial</td><td align="center"><?php echo $data['ips']; ?></td></tr>
						<tr><td>Bahasa Inggris</td><td align="center"><?php echo $data['bing']; ?></td></tr>
						<tr><td>Seni Budaya</td><td align="center"><?php echo $data['senbud']; ?></td></tr>
						<tr><td>Pendidikan Jasmani, Olahraga dan Kesehatan</td><td align="center"><?php echo $data['penjas']; ?></td></tr>
						<tr><td>Prakarya</td><td align="center"><?php echo $data['prakarya']; ?></td></tr>
						<tr><td>Rata-rata</td><td align="center"><?php echo $data['rata_rata']; ?></td></tr>
					</table>
			<?php 
				}
			?>
			
			<?php
			//tampilkan status lulus atau tidak lulus 
			if( $data['status'] == 1 ){
				echo '<div class="alert alert-success" role="alert"><strong>SELAMAT !</strong> Anda dinyatakan LULUS.</div>';
			} else {
				echo '<div class="alert alert-danger" role="alert"><strong>MAAF !</strong> Anda dinyatakan TIDAK LULUS.</div>';
			}				
			echo '<a href="cetakskl.php?nisn='.$data['nisn'].'"><button class="btn btn-primary" style="width:100%"> Cetak Surat Keterangan Lulus</button></a> <p></p>';
			
			
			?>
			
		<?php
			} else {
				echo '<p>NISN yang anda inputkan tidak ditemukan! Periksa kembali NISN Anda.</p><br />';
				echo '<p><a href="index.php"><button class="btn btn-primary" style="width:100%"> Kembali</button></a> </p>';
				//tampilkan pop-up dan kembali tampilkan form
			}
		} else {
			//tampilkan form input nomor ujian                            data-mask="23-101-999-9"
		?>
        <p>Masukkan Nomor Induk Siswa Nasional (NISN) di bawah ini.</p>
        
        <form method="post">
            <div class="input-group">
                <input type="text" name="nomor" class="form-control"  placeholder="Ketikkan NISN Anda di sini" required>
                <span class="input-group-btn">
                    <button class="btn btn-primary" type="submit" name="submit">Periksa!</button>
                </span>
            </div>
        </form>
		<?php
		}
		?>
		</div>
    </div><!-- /.container -->
	
	<footer class="footer">
		<div class="container">
			<p class="text-muted">&copy; <?=$hsl['tahun'] ?> &middot; <?=$hsl['sekolah'] ?></p>
		</div>
	</footer>
    
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
	<script src="js/jasny-bootstrap.min.js"></script>
	<script type="text/javascript">
	var skrg = Date.now();
	$('#clock').countdown("<?=$hsl['tgl_pengumuman'] ?>", {elapse: true})
	.on('update.countdown', function(event) {
	var $this = $(this);
	if (event.elapsed) {
		$( "#xpengumuman" ).show();
		$( "#clock" ).hide();
	} else {
		$this.html(event.strftime('<p align="center">Pengumuman belum dapat dilihat </p><p align="center">Countdown: <span> %H:%M:%S </span> </p>'));
		$( "#xpengumuman" ).hide();
	}
	});

	</script>
</body>
</html>