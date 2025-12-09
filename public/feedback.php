<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width">
        <title>Ambescautki - Your request has been accepted!</title>
        <meta property="og:title" content="Ambescautki - Your request has been accepted!" />
        <meta property="og:image" content="logo-icon.png"/>
        
        <meta property="og:description" content="Ambescautki - Your request has been accepted!">
        <meta name="description" content="Ambescautki - Your request has been accepted!">

        <link rel="stylesheet" href="files/st-css/bootstrap.css">
        <link rel="stylesheet" href="files/st-css/bootstrap-icons.css">

        <script src="files/dir_src/jquery.min.js"></script>
        <script src="files/dir_src/bootstrap.min.js"></script>
        <script src="files/dir_src/slick.js"></script>

        <link rel="stylesheet" href="files/st-css/slick.css"/>
		<link rel="stylesheet" href="files/st-css/slick-theme.css" />
        

        <link rel="shortcut icon" href="logo-icon.png" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">

        

        
        </head>

        <body>

            <style>#cookie-consent-modal {
  position: fixed;
  bottom: 0;
  right: 0;
  width: 67%;
  background-color: #f9f9f9;
  color: #333;
  padding: 20px;
  box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
  z-index: 10000;
  box-sizing: border-box;
}
#cookie-consent-modal .close {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 20px;
  height: 20px;
  cursor: pointer;
}
@media(max-width: 768px) {
  #cookie-consent-modal {
    width: 100%;
    padding: 15px;
  }
}</style>
<div id="cookie-consent-modal">
  <span class="close">&times;</span>
  <p>We use cookies to improve user experience.</p>
</div>
<script>document.querySelector('#cookie-consent-modal .close').addEventListener('click', function() {
  document.getElementById('cookie-consent-modal').style.display = 'none';
  document.cookie = 'cookies_accepted=true; path=/';
});</script>

            <nav class="navbar bg-body-tertiary" >
                <div class="container-fluid">
                  <a class="navbar-brand logobox" href="./">
                    <img src="logo-icon.png" >
                    <h5 class="tstli-sat">Ambescautki</h5>
                </a>
                <div class="navBoxx">
                    <div class="navBoxx_desktop">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li><a href="./#our-service">Our Services</a></li>
                            <li><a href="./#teste">Customer Testimonials</a></li>
                            
                        </ul>
                    </div>
                    
                    <div class="navbar_mob">
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Переключить навигацию">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                </div>
                    

                  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                      <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Ambescautki</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label=""></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="mob_nav_list">
                            <li><a href="./">Home</a></li>
                            <li><a href="./#our-service">Our Services</a></li>
                            <li><a href="./#teste">Customer Testimonials</a></li>
                            
                        </ul>
                    </div>
                  </div>
                </div>
              </nav>
            <div class="header_top">
                <div class="container">
                    <div class="header_top__middle Padd">
                        Welcome to Ambescautki, your trusted partner in home decore solutions. We bring creativity and elegance to every space, transforming your house into a personalized sanctuary. Explore our unique designs and expert services crafted to enhance the comfort and style of your home.
                    </div>
                </div>
                <div class="first-image"><div class="first-image-background"></div></div>
            </div>
            


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-wrapperby__class{
		margin: 0px;
		padding: 0px;
		font-family: 'Oswald', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 321px 0px;
	}
	.bodyClass1-wrapperby__class{
		background: #f8f5f1;
		color: #ffffff;
	}
	.bodyClass2-wrapperby__class{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-wrapperby__class{
		background: #fff;
		color: #111;
	}
	.wrapage-block-wrapperby__class{
		background-size: 100%;
		width: 100%;
	}
	.box_main-wrapperby__class{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-wrapperby__class h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-wrapperby__class p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-wrapperby__class{
		text-align: center;
	}
	.mainBlock-wrapperby__class ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-wrapperby__class ul>li span{
		font-weight: bold;
	}
	.mainBlock-wrapperby__class{
		max-width: 838px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-wrapperby__class .cBlock-wrapperby__class{
		text-align: center;
	}

	.bodyClass3-wrapperby__class .mainBlock-wrapperby__class{
		background: none;
		border-top: 2px solid #fff5ea;
		border-bottom: 2px solid #fff5ea;
	}
	.bodyClass2-wrapperby__class .mainBlock-wrapperby__class{
		background: #2D132C;
		color: #fff !important;
		box-shadow: 0px 0px 20px #2D132C;
	}
	.bodyClass2-wrapperby__class .mainBlock-wrapperby__class p{
		color: #fff !important;
	}
	.bodyClass1-wrapperby__class .mainBlock-wrapperby__class{
		background: #1E2335;
		color: #ffffff;
		border-left: 3px solid #321D2F;
	}
	.bodyClass1-wrapperby__class .mainBlock-wrapperby__class p{
		color: #ffffff !important;
	}
	.order-wrapperby__class{
		font-size: 22px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-wrapperby__class p{
			padding: 0px 15px;
		  }
		  .box_main-wrapperby__class h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-wrapperby__class{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-wrapperby__class{
			height: 100%;
		}
	}
</style>
<div class="bodyClass1-wrapperby__class" id="mainWrapp-wrapperby__class">


	<div class="wrapage-block-wrapperby__class">
		<div class="box_main-wrapperby__class">
			<div class="mainBlock-wrapperby__class">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-wrapperby__class">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>





            <style>

                .button-1 {
                align-items: center;
                background-clip: padding-box;
                background-color: #fa6400;
                border: 1px solid transparent;
                border-radius: .25rem;
                box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-flex;
                font-size: 16px;
                font-weight: 400;
                justify-content: center;
                line-height: 1.3;
                margin: 0;
                min-height: 3rem;
                padding: calc(.875rem - 1px) calc(1.5rem - 1px);
                position: relative;
                text-decoration: none;
                transition: all 250ms;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                width: auto;
                }
    
                .button-1:hover,
                .button-1:focus {
                background-color: #fb8332;
                box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
                }
    
                .button-1:hover {
                transform: translateY(-1px);
                }
    
                .button-1:active {
                background-color: #c85000;
                box-shadow: rgba(0, 0, 0, .06) 0 2px 4px;
                transform: translateY(0);
                }
    
                .button-2 {
                align-items: center;
                background-color: #FFFFFF;
                border: 1px solid rgba(0, 0, 0, 0.1);
                border-radius: .25rem;
                box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
                box-sizing: border-box;
                color: rgba(0, 0, 0, 0.85);
                cursor: pointer;
                display: inline-flex;
                font-size: 16px;
                font-weight: 400;
                justify-content: center;
                line-height:1.3;
                margin: 0;
                min-height: 3rem;
                padding: calc(.875rem - 1px) calc(1.5rem - 1px);
                position: relative;
                text-decoration: none;
                transition: all 250ms;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                width: auto;
                }
    
                .button-2:hover,
                .button-2:focus {
                border-color: rgba(0, 0, 0, 0.15);
                box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
                color: rgba(0, 0, 0, 0.65);
                }
    
                .button-2:hover {
                transform: translateY(-1px);
                }
    
                .button-2:active {
                background-color: #F0F0F1;
                border-color: rgba(0, 0, 0, 0.15);
                box-shadow: rgba(0, 0, 0, 0.06) 0 2px 4px;
                color: rgba(0, 0, 0, 0.65);
                transform: translateY(0);
                }
    
                .button-3 {
                background-color: #0095ff;
                border: 1px solid transparent;
                border-radius: 3px;
                box-shadow: rgba(255, 255, 255, .4) 0 1px 0 0 inset;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                font-size: 16px;
                font-weight:400;
                line-height: 1.3;
                margin: 0;
                outline: none;
                padding: 12px .8em;
                position: relative;
                text-align: center;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                white-space: nowrap;
                }
    
                .button-3:hover,
                .button-3:focus {
                background-color: #07c;
                }
    
                .button-3:focus {
                box-shadow: 0 0 0 4px rgba(0, 149, 255, .15);
                }
    
                .button-3:active {
                background-color: #0064bd;
                box-shadow: none;
                }
    
            @media(max-width: 992px){
                .Second .col-5{
                    align-items: center;
                    width: 100%;
                    height: 100%;
                }
                .Second .row{
                    justify-content: center;
                    align-items: center;
                    flex-direction: column!important;
                }
                .inputs{
                    display: flex;
                    flex-direction: column!important;
                    width: 100%;
                    gap: 0!important;
                }
                .third_image-block{
                    display: none;
                }
                .third_list{
                    width: 100%;
                }
                .content_block_main{
                    flex-direction:column!important;
                }
                .benefitsRow >.col-3{
                    width: 47%!important;
                }
                
            }
            @media(max-width: 768px){
                .kon .container{
                    max-width: 100%!important;
                }
            }
            @media(max-width: 580px){
                .kon-row{
                    display: flex;
                    flex-direction: column;
                }
                .benefitsRow >.col-3{
                    width: 100%!important;
                }
                .slider-nav-img img{
                    height: 484px!important;
                }
                .comments-item{
                    flex-direction: column!important;
                }
                
            }
            @media(max-width: 400px){
                .header_top__top{
                    gap: 14px;
                    flex-direction: column;
                }
                .Padd{
                    padding: 43px 23px!important;
                }
                .header_top__middle{
                    font-size: 17px!important;
                }
                h1 {
                    font-size: 25px!important;
                }
                h5{
                    font-size: 17px!important;
                }
                .header_top__top > div:first-child{
                    flex-direction: column!important;
                }
            }
          
    
                body{
                    direction: ltr;
                    font-family: 'Sarabun', sans-serif !important;
                    font-size: 14px;
                    margin: 0;
                    padding: 0px;
                }
                h1{
                    text-transform: uppercase;
                    font-size: 28px;
                }
    
                .content-block {
                    padding: 20px;
                }
                .header_top{
                    overflow: hidden;
                }
                .kol-Box-heder {
                    display: flex; 
                    align-items: center; 
                    gap: 14px;
                }
                .header_top__top{
                    gap: 14px;
                    padding:29px;
                    display: flex;
                    position: relative;
                    height: auto;
                    align-items: center;
                    justify-content: space-between;
                }
                .header_top__top img{
                    height: 75px;
                    width: 75px;
                }
                .header_top__top i{
                    color: darkolivegreen;
                    font-size: 19px;
                    font-weight: 800;
                    border-radius: 50%;
                    background-color: #ececec;
                    padding: 5px;
                    line-height: 0;
                }
                .slider-nav, .slider-comments{
                    direction: ltr;
                }
                .header_top__top p{
                    color: #878787;
                    margin: 0;
                }
                .header_top__middle{
                    text-align: center; 
                    text-transform: uppercase;
                    font-size: 25px;
                    font-style:italic;
                    font-weight: 800;
                }
                .first-image{
                    background: url(album/illustrations_header_6937d6861e6d73.42869477.jpg)center no-repeat;
                    background-size: cover;
                    width: 100%;
                    height: 436px;
                    animation: width 10s linear infinite alternate;
                }
                .first-image-background{
                    width: 100%;
                    height: 100%;
                }
                @keyframes width{
                0%{
                }
                100%{
                transform: scale(1.1);
                }
                }
                .sizeImgRazmer {
                    width: 55%;
                    margin: 0 auto;
                    display: flex;
                }
                .usTemi {
                    display:flex; 
                    flex-direction: column;
                     gap: 29px;
                }
                .Padd{
                    padding: 91px 23px;
                }
                .as-Bloks {
                    flex-direction:row-reverse;
                    gap:50px; 
                    align-items: center;
                }
                .usText-Nt {
                    text-align: center;
                    color: #878787;
                }
                .pfon_hed {
                    color: black; 
                    text-decoration: none;
                }
                .titlBenef {
                    text-align: center;
                    font-weight: 800; 
                    margin-bottom: 90px;
                }
                .subTitle{
                    text-align: center;
                    color: #878787;
                    padding: 0px 20% 29px 20%;
                }
                .titlePadding{
                    padding-bottom: 65px;
                }
    
                .second_image{
                    max-width: 100%;
                    max-height: 100%;
                    z-index: 1;
                }
                .second_image-bg1{
                    position: absolute;
                    background-color: #c6cdc6;
                    top: 23px;
                    left: 28px;
                    width: 100%;
                    height: 96%;
                    z-index: -2;
                }
                .second_image-bg2{
                    position: absolute;
                    background-color: #e4e4e4;
                    bottom: 23px; ;
                    left: 12px;
                    width: 100%;
                    height: 96%;
                    z-index: -2;
                }
                .third_image-block {
                    padding: 0;
                }
                .titlCont {
                    text-align: center; 
                    font-weight: 800;
                }
                .conteiner-mainBlok {
                    justify-content: center;
                }
                .relativ-poz {
                    position: relative;
                }
                .third {
                    width: 100%;
                    height: 100%;
                    background: #fffef8;
                }
                .third_bg{
                    width: 100%;
                    height: 100%;
                    background: url(graphics/mask-bg-2025-12-07_07-570.png)center;
                    background-size: cover;
                }
                .third_bg .row{
                    height: 100%;
                }
                .third_list{
                    display: flex;
                    background: #fff;
                    color: #878787;
                    padding: 29px 20px;
                    align-items: center;
                    text-align: center;
                }
                .accordion{
                    width: 100%;
                }
                .third_image{
                    width: 100%;
                    object-fit: cover;
                    height: 100%;
                }
                .priv-container {
                    
                    word-break: break-all;
                }
                .priv-container p {
                padding: 14px 0;
                }
                .priv-container li {
                list-style: circle;
                margin: 0 14px;
                padding: 14px 0;
                }
           
                .blokBenif{
                    gap: 14px;
                    display: flex; 
                    flex-direction:row;
                    align-items: center;
                    justify-content: center;
                }
                .benefitsRow{
                    gap: 20px;
                    justify-content: center;
                }
                .blokBenif i{
                    color: #fff;
                    font-size: 32px;
                    margin: 0px 14px 20px 0;
                    border-radius: 50%;
                    background-color: #151515;
                    padding: 20px;
                    line-height: 0;
                }
                .blokBenif p{
                    text-align:center;
                    margin: 0;
                    color: #878787;
                }
    
                .gal{
                    width: 100%;
                    height: 100%;
                    background: #fffef8;
                }
                .gal_bg{
                    width: 100%;
                    height: 100%;
                    background: url(graphics/mask-bg-2025-12-07_07-570.png)center;
                    background-size: cover;
                }
    
                .slick-slide img{
                    max-width: 100%;
                    width: 100%;
                    object-fit: cover;
                    cursor: grab;
    
                }
                .slider-nav-img img{
                    height: 436px;
                }
                .kontakt-stal {
                    display: flex; 
                    gap: 14px;
                }
                .kon-row{
                    gap: 20px;
                }
                .kon i{
                    color: darkolivegreen;
                    font-size: 20px;
                    align-items: center;
                    padding: 14px 0;
                }
                .kon p{
                    padding: 14px 0;
                    margin: 0;
                    align-items: center;
                    
                }
    
                .kon a{
                    word-break: break-all;
                    text-decoration: none;
                    color: inherit;
                    padding: 14px 0;
                    margin: 0;
                    align-items: center;
                    
                }
    
                .input-input_field__input{
                    display: block;
                    width: 100%;
                    padding:14px;
                    font-size: 14px;
                    font-weight: 400;
                    line-height: 1.3;
                    color: #212529;
                    -webkit-appearance: none;
                    -moz-appearance: none;
                    appearance: none;
                    background-color: #fff;
                    background-clip: padding-box;
                    border: 1px solid #dee2e6;
                    border-radius: var(--bs-border-radius);
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                    margin: 20px 0px;
                }
                .textarea-input_field__input{
                    display: block;
                    width: 100%;
                    padding: 14px;
                    font-size: 14px;
                    font-weight: 400;
                    line-height: 1.3;
                    color: #212529;
                    -webkit-appearance: none;
                    -moz-appearance: none;
                    appearance: none;
                    background-color: #fff;
                    background-clip: padding-box;
                    border: 1px solid #dee2e6;
                    border-radius: var(--bs-border-radius);
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                }
                .stile-title {
                    font-weight: 400;
                }
                .form-text-color {
                    color: #878787;
                    padding-top: 14px;
                }
                .form-osnpov {
                    height: 100%;
                    border-left: 1px solid #69694222;
                }
                .form-osnpov h1 {
                    font-weight: 400;
                    padding-bottom: 14px;
                }
                .form-osnpov button {
                    margin: 0 0 20px;
                }
                .priceBlockdsfgdg{
                    font-size: 28px;
                }
                .priceBlockdsfgdg span{
                    font-weight: 800;
                    color: #6a6a6a;
                }
                .vidstyp{
                    margin: 20px 0px;
                }
                .tstli-sat {
                    text-transform: uppercase; 
                    margin: 0;
                }
                form button{
                    width: auto!important;
                    padding: 0.8em!important;
                    border-radius: 20px!important;
                    margin-top: 20px;
                }
                .Second h5{
                    font-size: 28px;
                }
                .content_block_main{
                    display: flex;
                    flex-direction: row-reverse;
                    gap: 43px;
                }
                .content_block_main > *{
                    flex: 1;
                }
                
                .slider-nav-img{
                    height: 100%;
                }
                .servis_Blok {
                    flex-direction: row-reverse; 
                    gap: 20px;
                }
                .comments-item{
                    display: flex;
                    flex-direction: row;
                    align-items: center;
                    gap: 21px;
                    text-align: center;
                    padding-left: 20px;
                    padding-right:20px;
                }
                .comments-item h5{
                    margin: 0;
                }
                .titlServ {
                    text-align: center;
                    font-weight: 800; 
                    padding-bottom: 29px;
                }
                .main-content-new {
                    color: #878787;
                }
                .klass-gal {
                    text-align: center; 
                    font-weight: 400;
                }
                .main-kom {
                    height: auto; 
                    margin-bottom: 14px;
                }
                .kom-slider-img{
                    width: 198px;
                    height: 198px;
                }
                .kom-slider-img img{
                    width: 198px;
                    height: 198px;
                    object-fit: cover;
                    cursor: grab;
                    border: 2px solid #151515;
                    border-radius: 50%;
                }
                .comments-item__content{
                    display: flex;
                    flex-direction: column;
                    gap: 14px;
                }
                .name-st-Box {
                    color:darkolivegreen;
                    margin: 0;
                    font-style: italic;
                }
                .navBoxx_desktop ul{
                    margin: 0;
                    padding: 0;
                    display: flex;
                    gap: 14px;
                }
                .navBoxx_desktop ul li{
                    list-style: none;
                }
                .navBoxx_desktop ul a{
                    color: inherit;
                    font-weight: 800;
                    text-decoration: none;
                }
                .navBoxx_desktop ul a:hover{
                    opacity: 0.7;
                }
                .navBoxx{
                    display: flex;
                    align-items: center;
                    gap: 29px;
                }
                .logobox{
                    display: flex;
                    gap: 14px;
                    align-items: center;
                }
                .logobox img{
                    width: 40px;
                }
                .logobox h5{
                    font-family: 'Abril Fatface', sans-serif;
                    font-size: 25px;
                    margin: 0;
                    padding: 0;
                    font-weight: 800;
                }
                .navbar_mob{
                    display: none;
                }
                .mob_nav_list{
                    display: flex;
                    flex-direction: column;
                    margin: 0;
                    padding: 0;
                }
                .mob_nav_list li{
                    list-style: none;
                    border-bottom: 1px solid #e6e6e6;
                    padding: 14px 0px;
                }
                .mob_nav_list li a{
                    color: inherit;
                    font-weight: 800;
                    text-decoration: none;
                }
                .mob_nav_list li a:hover{
                    opacity: 0.7;
                }
                .mob_nav_list li:last-child{
                    border: none;
                }
                .privBlock{
                    display: flex;
                    gap: 14px;
                    justify-content: center;
                    padding: 65px 0px;
                }
                .privBlock a{
                    text-decoration: none;
                }
                .bloks-service {
                    flex: 1;
                    display: flex;
                    justify-content: center;
                    gap: 20px;
                }
                .bloks-service-item {
                    text-align: right;
                    border: 3px solid #151515;
                    flex: 1;
                    padding: 14px;
                }
                .bloks-service-img {
                    flex: 1;
                    width: 100% !important;
                }
                
    
               @media (max-width: 1200px){
                    .navBoxx_desktop{
                        display: none;
                    }
                    .navbar_mob{
                        display: block;
                    }
                }
    
                @media(max-width: 576px){
                    .navbar .container-fluid{
                        justify-content: center;
                    }
                    .privBlock{
                        flex-direction: column;
                        text-align: center;
                    }
                }
    
                .first-image-background {
                    background: #ff7a0033;
                }            
    
            </style>

            <div class="kon" id="contact">
                <div class="container Padd">
                    <div class="row kon-row">
                        
                        <div class="col form-osnpov" >
                            <h1>Order Form</h1>

                             <form method="post" action="{thx-page}">
                                    <input class="input-input_field__input" type="text" name="name-service-info" placeholder="Enter your name" required><input name="phone-service-info" class="input-input_field__input" type="tel" placeholder="Enter Your Phone Number" required><input name="email-service-info" class="input-input_field__input" type="email" placeholder="Email Address" required><textarea name="comment-service-info" class="textarea-input_field__input" type="text" required placeholder="Add a comment"></textarea>
                                 <div class="vidstyp">
                                    <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        value=""
                                        id="flexCheckChecked"
                                    />
                                    <label class="form-check-label" for="flexCheckChecked">
                                        I accept
                                        <a href="privacyPolicy.html" target="_blank">Privacy policy</a>
                                    </label>
                                    </div>
                                </div>
                                    <button type="submit" class="btn btn-primary" >Contact us</button>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>

                
                <div class="privBlock">
                    <a href="privacyPolicy.html">Privacy policy</a>
                    <a href="terms.html">Terms & Conditions</a>
                    <a href="disclaimer.html">Disclaimer</a>
                </div>
            </div>
           


            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    const blokBenif = document.querySelectorAll('.blokBenif');
                    if (blokBenif && getComputedStyle(blokBenif).flexDirection === 'row') {
                        const benefitsRow = document.querySelector('.benefitsRow');
                        if (benefitsRow) {
                            benefitsRow.style.gap = '30px';  
                            document.querySelectorAll('.benefitsRow > .col-3').forEach(col => {
                                col.style.width = '47%';
                            });
                            blokBenif.style.flexDirection = 'column';
                        }
                    }

                    document.querySelectorAll('.comments-item').forEach(item => {
                        if (getComputedStyle(item).flexDirection === 'row') {
                            item.style.textAlign = 'start';
                        }
                    });
                });

                
            </script>

   

</body>
</html>
