<?php
header('Content-Type: application/xml; charset=utf-8');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'];
$script   = dirname($_SERVER['SCRIPT_NAME']);
$base     = $protocol . '://' . $host . rtrim($script, '/') . '/';

$today = date('Y-m-d');

$static = [
    ['loc' => '',                               'priority' => '1.0',  'freq' => 'daily'],
    ['loc' => 'about-oric/index.php',            'priority' => '0.8',  'freq' => 'monthly'],
    ['loc' => 'about-oric/introduction.php',    'priority' => '0.8',  'freq' => 'monthly'],
    ['loc' => 'about-oric/vision-mission.php',  'priority' => '0.7',  'freq' => 'monthly'],
    ['loc' => 'about-oric/oric-team.php',       'priority' => '0.7',  'freq' => 'monthly'],
    ['loc' => 'about-oric/organogram.php',      'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'research/projects.php',          'priority' => '0.9',  'freq' => 'weekly'],
    ['loc' => 'research/publications.php',      'priority' => '0.9',  'freq' => 'weekly'],
    ['loc' => 'research/patents.php',           'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'research/centers.php',           'priority' => '0.7',  'freq' => 'monthly'],
    ['loc' => 'research/success-stories.php',   'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'research/database.php',          'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'funding/hec-grants.php',         'priority' => '0.9',  'freq' => 'weekly'],
    ['loc' => 'funding/psf-grants.php',         'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'funding/international.php',      'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'funding/industry.php',           'priority' => '0.7',  'freq' => 'weekly'],
    ['loc' => 'innovation/technology-transfer.php', 'priority' => '0.7', 'freq' => 'monthly'],
    ['loc' => 'innovation/startups.php',        'priority' => '0.7',  'freq' => 'monthly'],
    ['loc' => 'innovation/ip-management.php',   'priority' => '0.7',  'freq' => 'monthly'],
    ['loc' => 'innovation/commercialization.php','priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'events/workshops.php',           'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'events/seminars.php',            'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'events/conferences.php',         'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'events/announcements.php',       'priority' => '0.8',  'freq' => 'weekly'],
    ['loc' => 'resources/downloads.php',        'priority' => '0.7',  'freq' => 'weekly'],
    ['loc' => 'resources/guidelines.php',       'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'resources/proposal-toolkit.php', 'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'policies/research-policy.php',   'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'policies/ethics-policy.php',     'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'policies/financial-policy.php',  'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'policies/ipr-policy.php',        'priority' => '0.6',  'freq' => 'monthly'],
    ['loc' => 'contact.php',                    'priority' => '0.8',  'freq' => 'monthly'],
    ['loc' => 'search.php',                     'priority' => '0.5',  'freq' => 'weekly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($static as $page): ?>
    <url>
        <loc><?php echo htmlspecialchars($base . $page['loc']); ?></loc>
        <lastmod><?php echo $today; ?></lastmod>
        <changefreq><?php echo $page['freq']; ?></changefreq>
        <priority><?php echo $page['priority']; ?></priority>
    </url>
<?php endforeach; ?>
</urlset>