<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IP</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="">
    <style>
        body {
            margin: 0;
        }
        section {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 99vh;
            padding: 0 1rem;
        }
        h1 {
            word-wrap: break-word;
            text-align: center;
        }
        html {
            font-size: calc(30px + 1vw);
        }
    </style>
</head>
<body>
    <main>
        <section>
            <h1><?php echo $_SERVER['REMOTE_ADDR']; ?></h1>
        </section>
    </main>
</body>
</html>