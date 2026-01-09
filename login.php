    <?php
        $host = "localhost";
        $user_con ="root";
        $pass_con ="";
        $db ="td";

        $conn = mysqli_connect($host, $user_con, $pass_con, $db);
        mysqli_set_charset($conn,"utf8");
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Document</title>
        <style>
            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body{
                    color: #fff;
                    font-family: "Roboto", sans-serif;
                    width: 100%;
                    height: 100vh;
                    background: url('pictures/bg2.jpg');
                    background-size: cover;
                    background-position: center;
                
                    display: flex;
                    justify-content: center;
                    align-items: center;

            }

            form{
                width: 330px;
                height: 360px;
                background: linear-gradient(#ffffff34,#ffffff27);
                backdrop-filter: blur(7px);
                border: 1px solid #ffffff83;
                border: 0 8px 32px #0000008a;

                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
            }

            form h1{
                margin-bottom: 10px;
            }

            .user1{
                position: relative;
            }

            .user2{
                position: relative;
                margin-bottom: 12px;
            }

            form .txt{
                width: 250px;
                height: 40px;
                outline: none;
                background-color: transparent;
                border: 1px solid #ffffffac;
                border-radius: 30px;
                margin-top: 20px;
                padding: 10px;
            }

            input::placeholder{
                color: #ffffffb9;
                font-size: 0.8rem;
                letter-spacing: 0.3px;
            }

            .fa-user{
                position: absolute;
                top: 52%;
                right: 7%;
            }

            .fa-lock{
                position: absolute;
                top: 52%;
                right: 7%;
            }

            a{
                text-decoration: none;
                color: #fff;
                font-weight: bold;
            }
            
            .mypw{
                width: 250px;
                font-size: 0.8rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .mypw input{
                width: 10px;
                outline: none;
                border: none;
            }
            button{
                outline: none;
                border: none;
                font-size: 0.8rem;
                padding: 10px 105px;
                border-radius: 30px;
                margin: 15px 0px;
                cursor: pointer;
            }
            p{
                font-size: 0.8rem;
            }
        </style>
    </head>
    <body>
        <div class="login">
            <div class="form">
                <center style="margin-top: 20px ;"><h1> LOGIN </h1></center>
                <form method="post" action="?login">
                <input type="text" name="username" placeholder="USERNAME"><br>   
                <input type="text" name="password" placeholder="PASSWORD"><br><br>
                <button type="submit" name="login" class="btn-login">LOGIN</button>
                <?php
        if(isset($_GET['login'])){
        $mysqli ="SELECT * FROM tb_account ";
        $res = mysqli_query($conn,$mysqli);
        $user = $_POST['username'];
        $pass = $_POST['password'];
        while($rw = mysqli_fetch_array($res, MYSQLI_ASSOC)){
            if ($user == $rw['username'] && $pass == $rw['password']) {
                if ($rw['level'] == 99) {
                    $_SESSION['fullname'] = $rw['fullname'];
                    header("Location: index.php");
                    exit(0);
                } else {
                    $_SESSION['fullname'] = $rw['fullname'];
                    header("Location: index2.php");
                    exit(0);
                }
            }
        }
    }
    ?>
            
    </body>
    </html>