<?php
require_once(__DIR__ . '/config.php');
$nav_title = "client-review";
$meta = [
    'title' => 'SmiloData - Client Content & Asset Review',
    'description' => 'Client review page for pending content, legal, branding, and asset requests.',
    'keywords' => 'smilodata client review checklist content assets',
    'author' => 'SmiloData'
];

$csvFile = __DIR__ . DIRECTORY_SEPARATOR . 'CONTENT_AND_ASSET_REQUESTS.csv';
$rows = [];
$headers = [];
$priorityCounts = [];

if (is_file($csvFile) && ($handle = fopen($csvFile, 'r')) !== false) {
    $headers = fgetcsv($handle) ?: [];
    while (($data = fgetcsv($handle)) !== false) {
        if (count($data) === 0) {
            continue;
        }
        $row = [];
        foreach ($headers as $index => $header) {
            $row[$header] = $data[$index] ?? '';
        }
        $rows[] = $row;
        $priority = trim($row['Priority'] ?? '');
        if ($priority !== '') {
            $priorityCounts[$priority] = ($priorityCounts[$priority] ?? 0) + 1;
        }
    }
    fclose($handle);
}

ksort($priorityCounts);
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once(__DIR__ . '/plugins/head.php'); ?>
<body class="index-page">
<?php require_once(__DIR__ . '/plugins/header.php'); ?>

<main class="main">
    <section class="section pt-5 pb-4">
        <div class="container">
            <div class="section-title text-center mb-4">
                <h2 style="color:#2D087A!important;">Client Review Checklist</h2>
                <p class="mb-1">This page lists pending content and asset inputs needed for final website sign-off.</p>
                <p class="text-muted mb-0">Last updated from <strong>CONTENT_AND_ASSET_REQUESTS.csv</strong></p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title mb-2">Total Requests</h5>
                            <p class="display-6 mb-0"><?= count($rows); ?></p>
                        </div>
                    </div>
                </div>
                <?php foreach ($priorityCounts as $priority => $count): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="card-title mb-2">Priority <?= htmlspecialchars($priority); ?></h5>
                                <p class="display-6 mb-0"><?= (int)$count; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Area/Page</th>
                        <th>Requested Item</th>
                        <th>Current Status</th>
                        <th>Required Format</th>
                        <th>Owner</th>
                        <th>Priority</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (count($rows) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center">No records found in CONTENT_AND_ASSET_REQUESTS.csv</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['ID'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($item['Area/Page'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($item['Requested Item'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($item['Current Status/Placeholder'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($item['Required Format'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($item['Suggested Owner'] ?? ''); ?></td>
                                <td><strong><?= htmlspecialchars($item['Priority'] ?? ''); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<?php
require_once(__DIR__ . '/plugins/footer.php');
require_once(__DIR__ . '/plugins/script.php');
?>
</body>
</html>
