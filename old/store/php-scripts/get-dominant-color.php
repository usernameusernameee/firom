<?php
    echo "test1.jpg:<br />\n";
    $exif = exif_read_data('C:\xampp\htdocs\store\amazon\17-03-2026\6d61a308aaa18c38ce461e8378e0c8d0\images\71XML-6wIIL._AC_SL1500_.jpg', 'IFD0');
    echo $exif===false ? "No header data found.<br />\n" : "Image contains headers<br />\n";

    $exif = exif_read_data('tests/test2.jpg', 0, true);
    echo "test2.jpg:<br />\n";
    foreach ($exif as $key => $section) {
        foreach ($section as $name => $val) {
            echo "$key.$name: $val<br />\n";
        }
    }
?>
<?php
    $source_file = './amazon/17-03-2026/6d61a308aaa18c38ce461e8378e0c8d0/images/71XML-6wIIL._AC_SL1500_.jpg';

    // histogram options

    $maxheight = 300;
    $barwidth = 2;

    $im = imagecreatefromjpeg($source_file);
    print_r($im);
    $imgw = imagesx($im);
    $imgh = imagesy($im);

    // n = total number or pixels

    $n = $imgw*$imgh;

    $histo = array();

    for ($i=0; $i<$imgw; $i++)
    {
            for ($j=0; $j<$imgh; $j++)
            {
        
                    // get the rgb value for current pixel
                
                    $rgb = ImageColorAt($im, $i, $j);
                
                    // extract each value for r, g, b
                
                    $r = ($rgb >> 16) & 0xFF;
                    $g = ($rgb >> 8) & 0xFF;
                    $b = $rgb & 0xFF;
                
                    // get the Value from the RGB value
                
                    $V = round(($r + $g + $b) / 3);
                
                    // add the point to the histogram
                
                    $histo[$V] += $V / $n;
        
            }
    }

    // find the maximum in the histogram in order to display a normated graph

    $max = 0;
    for ($i=0; $i<255; $i++)
    {
            if ($histo[$i] > $max)
            {
                $max = $histo[$i];
            }
    }

    echo "<div style='width: ".(256*$barwidth)."px; border: 1px solid'>";
    for ($i=0; $i<255; $i++)
    {
            $val += $histo[$i];
        
            $h = ( $histo[$i]/$max )*$maxheight;

            echo "<img src=\"img.gif\" width=\"".$barwidth."\"
    height=\"".$h."\" border=\"0\">";
    }
    echo "</div>";
    ?>