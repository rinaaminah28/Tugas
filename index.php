<?php
$base_url = "https://opendata.jatimprov.go.id/api/cleaned-bigdata/rumah_sakit_umum_daerah_husada_prima/jumlah_hari_perawatan_rawat_inap_berdasarkan_kelas_14";
$page = 1;
$per_page = 10;

$all_data = [];

do {
    $url = $base_url . "?sort=id:asc&page=$page&per_page=$per_page&where=%7B%22periode_update%22%3A%5B%222026-03%22%5D%7D&where_or=%7B%7D";

    // pakai cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Accept-Language: en-US,en;q=0.9',
        'Referer: https://opendata.jatimprov.go.id/'
    ]);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // jika ada masalah SSL

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    // cek apakah ada data
    if (!empty($result['data'])) {
        $all_data = array_merge($all_data, $result['data']);
        $page++; // lanjut ke halaman berikutnya
    } else {
        break; // berhenti kalau data habis
    }

} while (true);

// tampilkan hasil
echo "\n";
print("Rina Nur Aminah - 04224016 \n");
print_r($all_data);
echo "</pre>";
?>
