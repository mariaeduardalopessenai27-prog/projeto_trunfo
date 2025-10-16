<?php
$dbFile = realpath(__DIR__ . '/../database/database.sqlite');
if (!$dbFile || !file_exists($dbFile)) {
    echo "NO_DB_FILE: looked for " . __DIR__ . "/../database/database.sqlite\n";
    exit(1);
}
$db = new SQLite3($dbFile);
$cnt = $db->querySingle('SELECT COUNT(*) FROM cartas');
echo "COUNT:$cnt\n";
$res = $db->query('SELECT id,title,author,year,pages,rarity,is_trunfo,created_at FROM cartas ORDER BY id DESC LIMIT 10');
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    echo implode(' | ', array_values($row)) . "\n";
}
