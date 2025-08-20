<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Template</title>
    <style>
        :root {
            --border-radius: 15px;
            --margin: 15px;
            --padding: 15px;
            --font-size: 15px;
            --bg-color: #dd7a05;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .content {
            max-width: 50%;
            margin: var(--margin) auto;
            background: #ffffff;
            border-radius: var(--border-radius);
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .mail-content-header,
        .mail-content-footer {
            text-align: center !important;
            padding: var(--padding) 0;
            background: var(--bg-color);
            color: #ffffff;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }
        .mail-content-header img,
        .mail-content-footer img {
            max-width: 180px !important;
            height: auto !important;
            display: block;
            /* margin: 10px auto; */
            margin: var(--margin) auto var(--margin) auto;
            border-radius: var(--border-radius);
        }
        .content-body {
            padding: calc(var(--padding) * 2);
            font-size: var(--font-size);
            color: #333;
            line-height: 1.6;
        }
        .mail-content-footer {
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            font-size: var(--font-size);
            background: var(--bg-color);
        }
        a {
            color: #0073e6;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="content">
        <div class="mail-content-header">
            {!! $mail_header !!}
        </div>
        <div class="content-body">
            {!! $description !!}
        </div>
        <div class="mail-content-footer">
            {!! $mail_footer !!}
        </div>
    </div>
</body>
</html>