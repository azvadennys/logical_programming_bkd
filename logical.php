
    <?php

    function stringTransformation($string, array $operasi)
    {
        $result = $string;
        foreach ($operasi as $op) {
            if ($op === "upper") {
                $result = strtoupper($result);
            } elseif ($op === "lower") {
                $result = strtolower($result);
            } elseif ($op === "reverse") {
                $result = strrev($result);
            } elseif ($op === "unique") {
                $chars = str_split($result);
                $unique = array_unique($chars);
                $result = implode('', $unique);
            }
            echo $result;
            echo "\r\n";
        }
    }
    stringTransformation("string aabbcc", ["upper", "lower", "reverse", "unique"]);
    echo "\r\n";
    stringTransformation("SSTTRRIInngG", ["upper", "lower"]);
    echo "\r\n";
    stringTransformation("SSTTRRIInngG", ["reverse", "upper"]);

    ?>
