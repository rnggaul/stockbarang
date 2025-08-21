<?php
session_start(); 
// koneksi ke database  
$conn = mysqli_connect("localhost","root","","webstockbarang");


// Menambah Barang Baru
if(isset($_POST['addnewbarang'])){
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $stock = $_POST['stock'];

    //Menambah Gambar
    $allowed_extension = array('png','jpg');
    $nama = $_FILES['file']['name']; // buat ambil gambar
    $dot = explode('.',$nama);
    $ekstensi = strtolower(end($dot)); //buat ambil ekstensi
    $ukuran = $_FILES['file']['size']; // buat ambil size filenya
    $file_tmp = $_FILES['file']['tmp_name']; // buat ambil lokasi filenya

    //nama  file -> enkripsi
    $image = md5(uniqid($nama, true) . time()).'.'.$ekstensi; //Menggabungkan Nama file yang di enkripsi dgn ekstensi

//Proses Upload Gambar
if(in_array($ekstensi, $allowed_extension) === true){
    
    //Validasi Ukuran File
    if($ukuran < 15000000){
        move_uploaded_file($file_tmp, 'images/'.$image);

 $addtotable = mysqli_query($conn,"insert into stock (namabarang, deskripsi, stock, image) values('$namabarang','$deskripsi','$stock','$image')");
    if($addtotable){
        header('location:index.php');

    } else {
        echo 'Gagal';
        header('location:index.php');
        
        }
     } else {
        // Jika file lebih dari 15mb
         echo '
    <script>
        alert("Ukuran File Terlalu Besar");
        window.location.href="index.php";
        </script>
        ';
    }
 } else {
    //Jika file tidak png / jpg
      echo '
    <script>
        alert("File Harus png/jpg");
        window.location.href="index.php";
        </script>
        ';
}

   
};




//Menambahkan Barang Masuk
if(isset($_POST['barangmasuk'])){
    $barangnya = $_POST['barangnya'];
    $keterangan = $_POST['keterangan'];
    $qty = $_POST['qty'];

    $cekstocksekarang = mysqli_query($conn,"select * from stock where idbarang='$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);

    $stocksekarang = $ambildatanya['stock'];
    $tambahkanstocksekarangdenganquantity = $stocksekarang+$qty;

    $addtomasuk = mysqli_query($conn,"insert into masuk (idbarang, keterangan, qty) values('$barangnya','$keterangan','$qty')");
    $updatestockmasuk = mysqli_query($conn,"update stock set stock='$tambahkanstocksekarangdenganquantity' where idbarang='$barangnya'");
     if($addtomasuk&&$updatestockmasuk){
        header('location:masuk.php');
     } else {
        echo 'Gagal';
        header('location:masuk.php');
    }
}

//Menambahkan Barang keluar
if(isset($_POST['addbarangkeluar'])){
    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstocksekarang = mysqli_query($conn,"select * from stock where idbarang='$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);

    $stocksekarang = $ambildatanya['stock'];
    $tambahkanstocksekarangdenganquantity = $stocksekarang-$qty;

    $addtokeluar = mysqli_query($conn,"insert into keluar (idbarang, penerima, qty) values('$barangnya','$penerima','$qty')");
    $updatestockmasuk = mysqli_query($conn,"update stock set stock='$tambahkanstocksekarangdenganquantity' where idbarang='$barangnya'");
     if($addtokeluar&&$updatestockmasuk){
        header('location:keluar.php');
     } else {
        echo 'Gagal';
        header('location:keluar.php');
    }
}



//Update info barang
if(isset($_POST['updatebarang'])){
    $idb = $_POST['idb'];
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];

  // Menambah Gambar
$allowed_extension = array('png','jpg');
$nama = $_FILES['file']['name']; // buat ambil gambar
$dot = explode('.',$nama);
$ekstensi = strtolower(end($dot)); // buat ambil ekstensi
$ukuran = $_FILES['file']['size']; // buat ambil size filenya
$file_tmp = $_FILES['file']['tmp_name']; // buat ambil lokasi filenya

// nama file -> enkripsi
$image = md5(uniqid($nama, true) . time()).'.'.$ekstensi; // Menggabungkan Nama file yang di enkripsi dengan ekstensi

if($ukuran == 0){
    // Jika tidak ingin upload gambar
    $update = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', deskripsi='$deskripsi' WHERE idbarang ='$idb'");
    if($update){
        header('location:index.php');
    } else {
        echo 'Gagal Update';
        header('location:index.php');
    }
} else {
    // Jika ingin upload gambar
    move_uploaded_file($file_tmp, 'images/'.$image);
    $update = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', deskripsi='$deskripsi', image='$image' WHERE idbarang ='$idb'");
    if($update){
        header('location:index.php');
    } else {
        echo 'Gagal Upload';
        header('location:index.php');
    }
}

  
}




//Menghapus barang dari stock
if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb']; // idbarang

    $gambar = mysqli_query($conn, "select * from stock where idbarang='$idb'");
    $get = mysqli_fetch_array($gambar);
    $img = 'images/'.$get['image'];
    unlink($img);

    $hapus = mysqli_query($conn, "delete from stock where idbarang='$idb'");
    if($hapus){
        header('location:index.php');
     } else {
        echo 'Gagal';
        header('location:index.php');

    }
};

//Mengubah data barang masuk
if(isset($_POST['updatebarangmasuk'])){
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $deskripsi = $_POST['keterangan'];
    $qty = $_POST['qty'];

    $lihatstock = mysqli_query($conn,"select * from stock where idbarang='$idb'");
    $stocknya = mysqli_fetch_array($lihatstock);
    $stockskrng = $stocknya['stock'];

    $qtyskrng = mysqli_query($conn,"select * from masuk where idmasuk='$idm'");
    $qtynya = mysqli_fetch_array($qtyskrng);
    $qtyskrng = $qtnya['qty'];

    if($qty>$qtyskrng){
       $selisih = $qty-$qtyskrng;
       $kurangin = $stockskrng + $selisih;
        $kurangistocknya = mysqli_query($conn, "update stock set stock='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn,"update masuk set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
        if($kurangistocknya&&$updatenya){
            header('location:masuk.php');
        } else {
            echo 'Gagal';
            header('location:masuk.php');
        }
            
  }else{
      $selisih = $qtyskrng-$qty;
       $kurangin = $stockskrng - $selisih;
        $kurangistocknya = mysqli_query($conn, "update stock set stock='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn,"update masuk set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
        if($kurangistocknya&&$updatenya){
            header('location:masuk.php');
        } else {
            echo 'Gagal';
            header('location:masuk.php');
        }
    }

}


//Menghapus barang masuk
if(isset($_POST['hapusbarangmasuk'])){
    $idb = $_POST['idb'];
    $qty = $_POST['kty'];
    $idm = $_POST['idm'];
    
    $getdatastock = mysqli_query($conn,"select * from  stock where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];

    $selisih = $stock-$qty;

    $update = mysqli_query($conn,"update stock set stock='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn,"delete from masuk where idmasuk='$idm'");

    if($update&&$hapusdata){
        header('location.masuk.php');
    } else {
        header('location.masuk.php');
    
    }
}

//Mengubah data barang keluar
if(isset($_POST['updatebarangkeluar'])){
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $lihatstock = mysqli_query($conn,"select * from stock where idbarang='$idb'");
    $stocknya = mysqli_fetch_array($lihatstock);
    $stockskrng = $stocknya['stock'];

    $qtyskrng = mysqli_query($conn,"select * from keluar where idkeluar='$idk'");
    $qtynya = mysqli_fetch_array($qtyskrng);
    $qtyskrng = $qtnya['qty'];

    if($qty>$qtyskrng){
       $selisih = $qty-$qtyskrng;
       $kurangin = $stockskrng - $selisih;
        $kurangistocknya = mysqli_query($conn, "update stock set stock='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn,"update keluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
        if($kurangistocknya&&$updatenya){
            header('location:keluar.php');
        } else {
            echo 'Gagal';
            header('location:keluar.php');
        }
            
  }else{
      $selisih = $qtyskrng-$qty;
       $kurangin = $stockskrng + $selisih;
        $kurangistocknya = mysqli_query($conn, "update stock set stock='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn,"update keluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
        if($kurangistocknya&&$updatenya){
            header('location:keluar.php');
        } else {
            echo 'Gagal';
            header('location:keluar.php');
        }
    }

}


//Menghapus barang keluar
if(isset($_POST['hapusbarangkeluar'])){
    $idb = $_POST['idb'];
    $qty = $_POST['kty'];
    $idk = $_POST['idk'];
    
    $getdatastock = mysqli_query($conn,"select * from  stock where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];

    $selisih = $stock+$qty;

    $update = mysqli_query($conn,"update stock set stock='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn,"delete from keluar where idkeluar='$idk'");

    if($update&&$hapusdata){
        header('location.keluar.php');
    } else {
        header('location.keluar.php');
    
    }
}




    ?>