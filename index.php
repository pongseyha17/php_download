<?php

function download_video($url) {
    $id = uniqid();
    $output = "downloads/video_" . $id . ".mp4";

    // Build yt-dlp command
    $cmd = "yt-dlp.exe -o \"$output\" -f \"bestvideo+bestaudio/best\" \"$url\" 2>&1";

    // Execute command
    exec($cmd, $result, $return_code);

    if ($return_code === 0) {
        return $output;
    } else {
        return false;
    }
}

// -------------------- Handle Form Submit --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = $_POST['url'];

    if (!empty($url)) {
        $file = download_video($url);

        if ($file !== false) {
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="video.mp4"');
            readfile($file);
            exit;
        } else {
            $error = "Failed to download video!";
        }
    } else {
        $error = "URL cannot be empty.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Video Downloader</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
            margin-top: 70px;
        }
        .box {
            width: 450px;
            background: white;
            padding: 25px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.2);
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border-radius: 6px;
        }
        button:hover {
            background: #005fcc;
        }
        .error {
            color: red;
            margin-top: 12px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>FB / TikTok / YouTube HD Downloader</h2>

    <form action="" method="POST">
        <input type="text" name="url" placeholder="Paste video URL..." required>
        <button type="submit">Download Video</button>
    </form>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
