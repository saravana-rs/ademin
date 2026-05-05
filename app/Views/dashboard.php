<?php $this->extend('common/layout/layout') ?>


<?php 

$user_id     = getUserID();
$user_detail = getuserdetails($user_id);
$date = date('d-m-Y H:i:s', strtotime($user_detail['logged_in']));
$WelcometoADEmin = "WelcometoADEmin";
$WelcomeToADEminPanel = "Welcome To ADEmin Panel";
$LastLoginDetails = "Last Login Details"; 



?>

<?php $this->section('content') ?>	
<div class="contentTop"> 
    <span class="pageTitle">       
        <?php echo $WelcometoADEmin; ?>
    </span> 
    <div class="clear"></div>
</div> 

<div id="content" class="home-sec">
    <div class="wrapper">
        <h1><?php echo $WelcomeToADEminPanel; ?></h1>
        <div class="sitemap-right">
            <div class="sitemap-right-content" style="background:#DDDDDD !important;">
                <h4 style="color:#000000 !important;"><?php echo $LastLoginDetails; ?></h4>
                <div class="login-details">				  
                    <label><?php echo $LastLoginDetails." : "; ?> </label> 
                    <span class="lineheight-sitemap"><?php echo $date; ?></span><br />				  
                </div>
            </div>
        </div>
        <div class="clear"></div>
    </div>
</div>

<?php $this->endSection(); ?>

