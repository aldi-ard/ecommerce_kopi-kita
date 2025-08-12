<?php
session_start()

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+20&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>  
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .main-content{
            height: 100vh;
            width: 100vw;
            /* background-image: url(assets/img/background/pngtree-coffee-beans-coffee-powder-coffee-background-image_2267916.jpg); */
            background: #ffffff;
            background: linear-gradient(226deg,rgb(255, 102, 0) 0%, rgb(255, 102, 0) 50%, rgb(255, 255, 255) 0%);
            background-repeat: no-repeat;
            background-size: cover;
        }
        .container{
            height: 70%;
            width: 50%;
            background: #ffffff;
            border: .6px solid rgb(255, 102, 0);
            box-shadow: 3px 3px 10px rgb(255, 115, 0);
            border-radius: .8rem;
       }
       .container-png, .container-form{
            height: 90%;
            width: 48%;

        /* background-color: aqua; */
       }
       .container-png{
        background-image: url(assets/svg/sign-up-form.svg);
        background-repeat: no-repeat;
        background-size: cover;
       }
       .container-card-login{
            width: 100%;
            height: 90%;
            /* background: #000; */
       }
       .input-username{
        margin: auto;
        input{
            color: rgb(0, 0, 0);
        }
       }
       input:not(:placeholder-shown) {
        background-color: #ffffff;
        color: rgb(247, 111, 0);
        }

       input::placeholder{
        color: rgb(88, 88, 88);
       }
        input:focus{
            border:none;
            outline: none;
       }
        input:active{
            border:none;
            
       }
       .btn-login{
            width: 100%;
            background-color: var(--primary) !important;
            color: white;
            /* padding: 0% !important; */
            }
    </style>
</head>
<body>
    <div class="main-content d-flex justify-content-center align-items-center">
        <div class="container p-5">
            <div>
                <h1 class="jersey-25-regular" style="color: rgb(255, 145, 0);text-decoration: underline;">Register</h1>
            </div>
            <div class="container-card-login justify-content-between align-content-center d-flex row" >
                <div class="container-form gap-5" style=" border: 1.1px solid rgb(255, 255, 255);border-radius: 1rem; background-color: rgb(255, 255, 255);box-shadow: 1px 1px 10px rgb(255, 255, 255);">
                    <form action="proses/register.php" method="POST" class="gap-5" style="width: 100%; position: relative;">
                        <div class="input-username d-flex pt-3 row" style="width: 100%;">
                            <!-- <label for="username" style="padding: 0%;">username</label> -->
                            <input type="text" class="" placeholder="username" name="username" style="border: none;border-bottom: 1px solid orange; height: 50px;">
                        </div>
                        <div class="input-username d-flex pt-2 row" style="width: 100%;">
                            <!-- <label for="username" style="padding: 0%;">username</label> -->

                            <input
                                type="text"
                                name="email"
                                style="border: none; border-bottom: 1px solid orange; height: 50px;"
                                placeholder="email"
                            >
                        </div>
                        <div class="input-username d-flex pt-2 row" style="width: 100%;">
                            <!-- <label for="username" style="padding: 0%;">username</label> -->
                            <input type="text" placeholder="password" name="password" style="border: none;border-bottom: 1px solid orange; height: 50px;">
                        </div>
                        <div class="d-flex pt-3 pb-5 align-items-center p-2 col gap-2" style="width: 90%; ">
                            <input type="checkbox" class="" id="checkbox" style="border: none;border-bottom: 1px solid orange; height: 20px;">
                            <label for="checkbox" style="padding: 0%; color: #585858;">ingat password</label>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-login"style=" height: 50px;">Register</button>  
                        </div>
                      
                    </form>
                    <div class="register d-flex justify-content-center align-content-center pt-3">
                        <div class="or"><p class="">Or</p></div>
                    </div>
                    <div class="">
                        <button type="submit" class="btn btn-login d-flex justify-content-center align-items-center gap-3"style="background-color: white !important;height: 50px; border:1px solid black; color:black;">
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="30" height="30" viewBox="0 0 48 48">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            <div class="d-flex justify-content-center text-center align-items-center " style="height: 100%;">
                                <p class="m-auto">sign up dengan google</p>  
                            </div>
                        </button>  
                    </div>
                </div>
                <div class="container-png">
                    
                </div>
            </div>
        </div>
    </div>
</body>
</html>