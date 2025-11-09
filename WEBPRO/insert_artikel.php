<?php
include "koneksi.php";

		$judul			        =$_POST['judul'];
		$desk_singkat			=$_POST['desk_singkat'];
		$detail_desk			=$_POST['detail_desk'];
		$kategori				=$_POST['kategori'];
		$foto					=$_POST['foto'];

		
		//kode upload
		$lokasi_file = $_FILES['foto']['tmp_name'];
		$foto   	 = $_FILES['foto']['name'];
		$tipe_file   = $_FILES['foto']['type'];
		$ukuran_file = $_FILES['foto']['size'];
		
		/*
		kode untuk mengganti spasi dan kareakter pada nama file
		serta karakter non alphabet menjadi garis bawah
		*/

		$nama_baru=preg_replace("/\s+/","_",$foto); //preg_replace: gunakan untuk mengganti karakter yang tidak di inginkan
		$direktori="gambar/$nama_baru";
		
		$MAX_FILE_SIZE=50000; //50kb
		
		//cek apakah file kosong
		if(strlen($foto)<1)
			{
				header("Location:form_input_artikel.php?status=1");
				exit();
			}
		
		//cek apakah format file adalah format gambar
		$formatgambar=array("image/jpg","image/jpeg","image/gif","image/png");
		if(!in_array($tipe_file,$formatgambar))
			{
				header("Location:form_input_artikel.php?status=2");
				exit();
			}
		
		//cek apakah ukuran file diatas 50kb
		if($ukuran_file > $MAX_FILE_SIZE)
			{
				header("Location:form_input_artikel.php?status=3");
				exit();
			}

		//kode untuk menyalin file ke folder foto
		move_uploaded_file($lokasi_file, $direktori);
		
		//penyimpanan
		$sql="INSERT INTO artikel (judul,desk_singkat,detail_desk,kategori,foto) 
	          VALUES ('$judul','$desk_singkat','$detail_desk','$kategori','$nama_baru')";


		if (mysqli_query($conn, $sql)) 
			{
				echo "Berhasil disimpan <meta http-equiv='refresh' content='1;url=form_data_artikel.php'>";			
			}
		else
			{
				echo "Gagal simpan <meta http-equiv='refresh' content='1;url=file_data_artikel.php'>";
			}
	
		mysqli_close($conn);
?>