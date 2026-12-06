<?php
// Velora Mobility: automatically find and download car photos from Wikimedia Commons.
// Place this file inside: carrental/admin/auto-car-images.php

require_once 'includes/auth.php';
require_once '../includes/db.php';

$message = '';
$results = [];

function commons_request(array $params): ?array
{
    $url = 'https://commons.wikimedia.org/w/api.php?' . http_build_query($params);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 35,
        CURLOPT_USERAGENT => 'Velora MobilityCarRentalStudentProject/1.0 (local XAMPP project)',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false || $status !== 200) {
        return null;
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : null;
}

function download_commons_image(string $url, string $destination): ?string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_USERAGENT => 'Velora MobilityCarRentalStudentProject/1.0 (local XAMPP project)',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $data = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($data === false || $status !== 200 || strlen($data) > 8 * 1024 * 1024) {
        return null;
    }

    $tmp = $destination . '.tmp';
    if (file_put_contents($tmp, $data) === false) {
        return null;
    }

    $info = @getimagesize($tmp);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        @unlink($tmp);
        return null;
    }

    $extension = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2]];
    $finalPath = preg_replace('/\.tmp$/', '.' . $extension, $tmp);
    if (!rename($tmp, $finalPath)) {
        @unlink($tmp);
        return null;
    }
    return basename($finalPath);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $message = 'Your session expired. Refresh this page and try again.';
    } elseif (!function_exists('curl_init')) {
        $message = 'PHP cURL is not enabled. In XAMPP, enable extension=curl in php.ini, restart Apache, then try again.';
    } else {
        $cars = $conn->query('SELECT id, name, brand, model_year FROM cars ORDER BY id')->fetch_all(MYSQLI_ASSOC);
        $imageDir = __DIR__ . '/../images/cars/';
        $creditFile = $imageDir . 'commons-credits.json';
        $credits = [];
        if (is_file($creditFile)) {
            $oldCredits = json_decode((string) file_get_contents($creditFile), true);
            if (is_array($oldCredits)) {
                $credits = $oldCredits;
            }
        }

        foreach ($cars as $car) {
            $searchTerms = [
                $car['name'] . ' car',
                $car['brand'] . ' ' . $car['name'] . ' automobile',
            ];
            $chosen = null;

            foreach ($searchTerms as $term) {
                $data = commons_request([
                    'action' => 'query',
                    'format' => 'json',
                    'formatversion' => 2,
                    'generator' => 'search',
                    'gsrsearch' => $term,
                    'gsrnamespace' => 6,
                    'gsrlimit' => 10,
                    'prop' => 'imageinfo',
                    'iiprop' => 'url|extmetadata|mime|size',
                    'iiurlwidth' => 1200,
                ]);

                foreach (($data['query']['pages'] ?? []) as $page) {
                    $ii = $page['imageinfo'][0] ?? null;
                    if (!$ii || empty($ii['thumburl']) || !in_array($ii['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
                        continue;
                    }
                    if (($ii['width'] ?? 0) < 400 || ($ii['height'] ?? 0) < 250) {
                        continue;
                    }
                    $chosen = ['page' => $page, 'info' => $ii, 'query' => $term];
                    break;
                }
                if ($chosen) {
                    break;
                }
            }

            if (!$chosen) {
                $results[] = ['car' => $car['name'], 'status' => 'No suitable Commons photo found; existing picture kept.'];
                continue;
            }

            $baseName = 'commons-car-' . (int)$car['id'];
            $savedName = download_commons_image($chosen['info']['thumburl'], $imageDir . $baseName);
            if (!$savedName) {
                $results[] = ['car' => $car['name'], 'status' => 'Download failed; existing picture kept.'];
                continue;
            }

            $stmt = $conn->prepare('UPDATE cars SET image = ? WHERE id = ?');
            $carId = (int)$car['id'];
            $stmt->bind_param('si', $savedName, $carId);
            $stmt->execute();

            $meta = $chosen['info']['extmetadata'] ?? [];
            $credits[(string)$carId] = [
                'car' => $car['name'],
                'file_title' => $chosen['page']['title'] ?? '',
                'source_page' => $chosen['info']['descriptionurl'] ?? '',
                'photographer' => strip_tags($meta['Artist']['value'] ?? ($meta['Credit']['value'] ?? 'Unknown')),
                'license' => strip_tags($meta['LicenseShortName']['value'] ?? 'Check source page'),
                'license_url' => strip_tags($meta['LicenseUrl']['value'] ?? ''),
                'search_used' => $chosen['query'],
                'local_file' => $savedName,
            ];
            $results[] = ['car' => $car['name'], 'status' => 'Downloaded: ' . $savedName];
        }

        file_put_contents($creditFile, json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $message = 'Automatic image search finished. Check each picture on the website because search results may not match the exact model/year.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Automatic Car Pictures - Velora Mobility</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f6fa;color:#222;margin:0;padding:30px}
.wrap{max-width:850px;margin:auto;background:#fff;padding:26px;border-radius:12px;box-shadow:0 4px 18px #0001}
h1{margin-top:0}.notice{padding:12px;background:#eef5ff;border-radius:8px;margin:16px 0;line-height:1.5}
button,a{display:inline-block;padding:11px 17px;border:0;border-radius:7px;background:#db345e;color:#fff;text-decoration:none;cursor:pointer;font-size:15px}
a{background:#555;margin-left:8px}.result{padding:10px;border-bottom:1px solid #eee}.muted{color:#666;font-size:14px}
</style>
</head>
<body>
<div class="wrap">
<h1>Automatic Car Pictures</h1>
<p>This tool searches Wikimedia Commons for each car, downloads a suitable photo into <code>images/cars/</code>, and updates that car's image filename in the database.</p>
<div class="notice"><strong>Important:</strong> The search may find a similar car rather than the exact trim or model year. After downloading, open the Cars page and check the pictures. Source, photographer and license details are saved in <code>images/cars/commons-credits.json</code>.</div>
<?php if ($message !== ''): ?><div class="notice"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" onsubmit="return confirm('Search and download pictures for all cars? Existing image filenames in the database will be replaced where a download succeeds.');">
<?= csrf_field() ?>
<button type="submit">Find and download pictures for all cars</button>
<a href="cars.php">Back to Cars</a>
</form>
<?php foreach ($results as $r): ?>
<div class="result"><strong><?= htmlspecialchars($r['car'], ENT_QUOTES, 'UTF-8') ?></strong> — <?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?></div>
<?php endforeach; ?>
<p class="muted">Photos are retrieved from Wikimedia Commons. Follow the individual license and attribution details recorded for each image.</p>
</div>
</body>
</html>
