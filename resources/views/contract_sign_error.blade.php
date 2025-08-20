<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Resume</title>
    <style>
    *{
        box-sizing:border-box;
    }
    body{
        background: #ffffff;
        background: linear-gradient(to bottom, #ffffff 0%,#e1e8ed 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#e1e8ed',GradientType=0 );
        height: 100%;
        margin: 0;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
    .wrapper-1{
        width:100%;
        height:100vh;
        display: flex;
        flex-direction: column;
    }
    .wrapper-2{
        padding :30px;
        text-align:center;
    }
    h1{
        font-family: 'Kaushan Script', cursive;
        font-size:2em;
        letter-spacing:3px;
        color:#FF0000;
        margin:0;
        /* margin-bottom:20px; */
    }
    .wrapper-2 p{
        margin:0;
        font-size:1.3em;
        color:#aaa;
        font-family: 'Source Sans Pro', sans-serif;
        letter-spacing:1px;
    }
    @media (min-width:360px){
        h1{
            font-size:2.5em;
        }
    }
    @media (min-width:600px){
        .content{
            max-width:1000px;
            margin:0 auto;
        }
        .wrapper-1{
            height: initial;
            max-width:620px;
            margin:0 auto;
            margin-top:50px;
            /* box-shadow: 4px 8px 40px 8px rgba(88, 146, 255, 0.2); */
            box-shadow: 4px 8px 40px 8px rgb(255 88 88 / 20%);
        }
    }
    </style>
</head>
<body>
    <div class=content>
        <div class="wrapper-1">
            <div class="wrapper-2">
                <h1>Something went wrong !!!</h1>
            </div>
        </div>
    </div>
</body>
</html>
