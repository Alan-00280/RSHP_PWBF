<?php
session_start();
include_once('../../../connection.php');
if (!isset($_SESSION['user_data'])) {
    header('Location: ../../../login/');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSHP UNAIR</title>
    <link rel="stylesheet" href="./style-reset.css">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png"
        type="image/png">
</head>

<body>
    <?php include('../../nav/nav.php'); ?>

    <section class="main">
        <a href="../" class="btn-submit">Kembali</a>

        <div class="reset-wrapper">
            <div class="reset-card">
                <h1 class="reset-title">Reset Password</h1>
                <p class="reset-subtitle">Masukkan password lama dan atur sandi baru Anda.</p>

                <form class="reset-form" action="./prosess_reset.php" method="POST">
                    <input type="hidden" name="id" value=<?= $_GET['id']?>>

                    <div class="input-group">
                        <label for="rp-email">Password lama</label>
                        <input id="rp-email" type="password" placeholder="ketik password lama" name="old-password" required>
                    </div>

                    
                    <div class="input-group">
                        <label for="rp-code">Password baru</label>
                        <input id="rp-code" type="text" placeholder="Ketik password baru" minlength="6" name="new-password" value="<?php if(isset($_SESSION['random_pass'])) {
                            echo $_SESSION['random_pass'];
                            unset($_SESSION['random_pass']);
                        } ?>" required>
                        <ul class="hints">
                            <li>Min. 6 karakter</li>
                            <li>Tambah simbol untuk lebih kuat</li>
                        </ul>

                        <label for="rp-pass">Ulangi Password Baru</label>
                        <input id="rp-pass" type="password" placeholder="Ketik password baru lagi" name="new-password-retype" minlength="6" required>                        
                    </div>

                    <div class="resp_message">
                        <?php 
                            $msg_class = "";
                            $msg_mess = "";

                            if(isset($_SESSION['resp-msg']) && $_SESSION['resp-msg']['err_code'] == "0"){
                                $msg_class = "msg-success";
                                $msg_mess = $_SESSION['resp-msg']['msg'];
                                unset($_SESSION['resp-msg']);
                            } elseif (isset($_SESSION['resp-msg']) && $_SESSION['resp-msg']['err_code'] == "1") {
                                $msg_class = "msg-warning";
                                $msg_mess = $_SESSION['resp-msg']['msg'];
                                unset($_SESSION['resp-msg']);
                            } elseif (isset($_SESSION['resp-msg']) && $_SESSION['resp-msg']['err_code'] == "2") {
                                $msg_class = "msg-warning";
                                $msg_mess = $_SESSION['resp-msg']['msg'];
                                unset($_SESSION['resp-msg']);
                            } elseif (isset($_SESSION['resp-msg']) && $_SESSION['resp-msg']['err_code'] == "3") {
                                $msg_class = "msg-success";
                                $msg_mess = $_SESSION['resp-msg']['msg'];
                                unset($_SESSION['resp-msg']);
                            }

                            echo "<span class=".$msg_class.">".$msg_mess."</span>";
                        ?>
                        
                    </div>

                    <div class="btn-row">
                        <input type="submit" value="Simpan Password" class="btn-submit">
                        <a href="./random_pass.php?id=<?= $_GET['id']?>" class="btn-submit">Random Password</a>
                    </div>
                </form>
            </div>
        </div>


    </section>

    <footer>
        <div class="copyright">Copyright 2024 Universitas Airlangga. All Rights Reserved </div>
        <div class="information">
            <span class="title">RUMAH SAKIT HEWAN PENDIDIKAN</span>
            <span class="building">GEDUNG RS HEWAN PENDIDIKAN</span>
            <span class="email">rshp@fkh.unair.ac.id</span>
            <span class="phone">Telp: 032 342312412</span>
            <span class="address">Kampus C Universitas Airlangga Surabaya 60115, Jawa Timur</span>
        </div>
    </footer>
</body>

</html>