<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>.lrc files for download</title>
    <link rel="stylesheet" href="/assets/index.css">
    <link rel="stylesheet" href="/assets/bingo/bingo.css">
    <!--link rel="stylesheet" href="https://satyrn.dev/assets/index.css">
    <link rel="stylesheet" href="https://satyrn.dev/assets/bingo/bingo.css"-->
</head>

<body>
    <div class="content">
        synced lyrics for y'all:
        <div class="spacer"></div>
        <div class="flex-content">
        <?php
        $dir = __DIR__ . "/../assets/bingo/dist";

        if (!is_dir($dir)) {
            echo "<p>Directory not found.</p>";
        }
        foreach (scandir($dir) as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $path = pathinfo($file);

            echo '<a class="download-box ' . $path['extension'] . '-file" download href="https://satyrn.dev/assets/bingo/dist/' . $file . '" target="_blank"><span>' . $file . '</span></a>';
        }
        ?>
        </div>
        <div class="spacer"></div>
        <p>Lyrics are provided for your personal use and enjoyment. Each .zip file contains synchronized lyrics in .lrc format for use with your media player of choice. See <a href="https://wikipedia.org/wiki/LRC_(file_format)">the .lrc file format wiki page</a> for technical details about the format. Synced lyrics can be inserted into music file tags in either a "LYRICS" Vorbis comment or <a href="https://mutagen-specs.readthedocs.io/en/latest/id3/id3v2.4.0-frames.html#sylt">SYLT frame</a>.<br><br>I haven't tried adding synced lyrics to tags yet to see if it works, so please let me know if you try it! Correspondence / comments: <a href="mailto:isabel@satyrn.dev">isabel@satyrn.dev</a>, or find @saturniidae in Galaxy Pals.</p>
    </div>

    <div class="copyright">
        <p>All lyrics © Wolfgun, 2011-2026 and beyond. <a href="https://wolfgun.bandcamp.com/">Get the music here!</a><br>File icons by <a href="https://www.flaticon.com/authors/shuvodas" title="Shuvo.Das">Shuvo.Das</a> on <a href="https://www.flaticon.com/" title="Flaticon">flaticon.com</a></p>
    </div>
</body>

</html>
