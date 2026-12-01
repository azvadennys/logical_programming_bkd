<?php

function forwardMaxMatch(string $text, array $dictionary, int $maxWordLength = 15): array {
    $dictMap = array_flip(array_map('strtolower', $dictionary));
    
    $text = strtolower(trim($text));
    $result = [];
    $textLength = mb_strlen($text, 'UTF-8');
    $index = 0;

    while ($index < $textLength) {
        $matched = false;
        $limit = min($maxWordLength, $textLength - $index);

        for ($len = $limit; $len > 0; $len--) {
            $subWord = mb_substr($text, $index, $len, 'UTF-8');

            if (isset($dictMap[$subWord]) || $len === 1) {
                $result[] = $subWord;
                $index += $len;
                $matched = true;
                break;
            }
        }
    }

    return $result;
}
$kamus = [
    'aku', 'kamu', 'dia', 'kami', 'kita', 'mereka', 'anak', 'orang', 'guru', 'murid','ibu',
    'ayah', 'makan', 'minum', 'tidur', 'belajar', 'bermain', 'bekerja', 'membaca', 'menulis', 'sekolah',
    'rumah', 'kantor', 'pasar', 'taman', 'bola', 'buku', 'meja', 'kursi', 'mobil', 'motor', 'pagi', 'siang', 'sore', 'malam', 'pergi', 'datang', 'pulang'];

$teksTanpaSpasi = "akukamudiakamikitamerekaanakoranggurumuridibuayahmakanminumtidurbelajarbermainbekerjamembacamenulissekolahrumahkantorpasartamanbolabukumejakursimobilmotorpagisiangsoremalampergidatangpulang";
$hasilSegmentasi = forwardMaxMatch($teksTanpaSpasi, $kamus);

echo "Input : " . $teksTanpaSpasi . "\n";
echo "Output: " . implode(' ', $hasilSegmentasi) . "\n";
?>