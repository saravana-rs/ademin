<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Ademin</title>
    <link href="<?= base_url() ?>assets/public/css/styles.css?<?= time(); ?>" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="<?= base_url() ?>public/js/plugins/wizards/jquery.validate.js"></script>
    <script src="<?= base_url() ?>public/js/plugins/wizards/jquery.form.js"></script>
</head>
<body>
<?php if (session()->has('error')) : ?>
    <div class="alert alert-danger"><?= session('error') ?></div>
<?php endif; ?>

    <div class="loginWrapper">
        <div class="loginPic">
            <span><img src="<?= base_url() ?>/assets/public/images/ademin-logo.png" height="150" width="200"></span>
        </div>
        <form action="<?= base_url('/ademin_action') ?>" method="post" class="form">
            <p class="lg-head">User Login</p>
            <div class="user-wrap">
                <label>Username</label>
                <input type="text" name="user_name" id="user_name" placeholder="Enter your Username" class="loginUsername" />
            </div>
            <div class="user-wrap">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Password" class="loginPassword" />
            </div>
            <div class="logControl">
                <input type="submit" name="submit" value="Login" class="buttonM bBlue" />
                <div class="clear"></div>
            </div>
        </form>
    </div>
    <script>
        $(function(){
            $('.form').validate({
                rules: {
                    user_name: {
                        required: true
                    },
                    password: {
                        required: true
                    }
                },
                messages: {
                    user_name: {
                        required: "Username is required."
                    },
                    password: {
                        required: "Password is required."
                    }
                }
            });
        });
    </script>
</body>
</html>
