<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Craft Haven</title>
    <style>
        body, html {
            font-family: Arial, sans-serif;
            overflow: visible;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 5%;
            padding: 10px;
            left: 0;
            height: 100px;
            right: 0;
            background-color: white;
        }

        .container p {
            margin-right: 200px;
            display: inline;
            font-size: 25px;
        }

        .container a {
            display: block;
            text-decoration: none;
            color: #333333;
            transition: all 0.3s ease;
            font-size: 15px;
            background-color: white;
        }

        .container a:hover {
            color: #007bff;
        }

        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: flex-start;
                padding: 10px 20px;
            }

            .container a {
                margin: 10px 0;
            }
        }

        #carousel {
            margin: 20% 0% 0% -1%;
            width: 75vw;
        }
        #carousel img {
            position: absolute;
            width: 100%;
            height: 400px;
            transition: all .6s;
            opacity: 0;
        }
        .imgActive {
            opacity: 1 !important;
        }

        #dynamicText {
            margin-top: 50%;
            margin-right: 6px;
            z-index: 1;
            display: none;
            font-size: 35px;
        }

        #orderNowButton {
            margin-top: 1050px;
            background-color: cornflowerblue;
            display: block;
            color: #ffffff;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #orderNowButton:hover {
            background-color: #0056b3;
        }

    </style>
</head>
<body>
<div class="container">
    <div class="text-container">
        <p>Craft Haven</p>
    </div>
    <a href="/">Home</a>
    <a href="/order">Order</a>
    <a href="/users/login">Login</a>
    <a href="/about_us">About Us</a>
</div>

<div id="carousel">
    <img src="/img/HTML/sample.png">
    <img src="/img/HTML/img.png">
    <!-- 按钮组 -->
    <div id="leftArrow" class="iconfont icon-arrow-lift"></div>
    <div id="rightArrow" class="iconfont icon-arrow-right"></div>
    <div id="sliderBtn"></div>
</div>
<p id="dynamicText">Welcome to our Jewelry Store</p>
<button id="orderNowButton">Shop Now</button>

</body>
<script type="text/javascript">
    var imgArr = [];
    var curIndex = 0;
    var timer = null;
    var btnList = [];

    function slide(targetIndex = curIndex + 1) {
        curIndex = targetIndex % imgArr.length;
        imgArr.forEach((v, i) => {
            v.className = (i === curIndex) ? "imgActive" : "";
            btnList[i].classList.toggle("btnActive", i === curIndex);
        });

        if (curIndex === 0) {
            document.getElementById("dynamicText").style.display = "none";
        } else {
            document.getElementById("dynamicText").style.display = "block";
        }
    }

    function createBtnGroup(carousel, config) {
        document.getElementById("leftArrow").addEventListener('click', (e) => {
            clearInterval(timer);
            slide(curIndex - 1);
            timer = setInterval(() => { slide() }, config.interval);
        })
        document.getElementById("rightArrow").addEventListener('click', (e) => {
            clearInterval(timer);
            slide(curIndex + 1);
            timer = setInterval(() => { slide() }, config.interval);
        })
        var sliderBtn = document.getElementById("sliderBtn");
        imgArr.forEach((v, i) => {
            let btn = document.createElement("div");
            btn.className = "unitBtn";
            btn.addEventListener('click', (e) => {
                clearInterval(timer);
                slide(i);
                timer = setInterval(() => { slide() }, config.interval);
            })
            btnList.push(btn);
            sliderBtn.appendChild(btn);
        })
    }

    function eventDispose(carousel,config){
        document.addEventListener('visibilitychange',function(){
            if(document.visibilityState=='hidden') clearInterval(timer);
            else timer = setInterval(() => {slide()},config.interval);
        });
        carousel.addEventListener('mouseover',function(){
            clearInterval(timer); // 页面隐藏清除定时器
        });
        carousel.addEventListener('mouseleave',function(){
            timer = setInterval(() => {slide()},config.interval);
        });
    }

    (function start() {
        var config = {
            height: "100%",
            interval: 4700
        }
        var carousel = document.getElementById("carousel");
        carousel.style.height = config.height;
        document.querySelectorAll("#carousel img").forEach((v,i) => {
            imgArr.push(v);
            v.className = i === 0 ?  "imgActive" : "";
        });
        eventDispose(carousel,config);
        createBtnGroup(carousel,config);
        timer = setInterval(() => {slide()},config.interval);
    })();

    document.getElementById("orderNowButton").addEventListener('click', function() {
        window.location.href = "/order";
    });

</script>
</html>
