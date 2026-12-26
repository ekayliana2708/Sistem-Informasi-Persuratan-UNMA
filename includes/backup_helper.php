<?php
/**
 * includes/backup_helper.php
 * Helper modular untuk backup (ekspor .sql) dan restore (impor .sql) via PDO.
 */

/**
 * Menghasilkan dump SQL lengkap dari seluruh tabel base di database.
 */
function backupGenerateSql(PDO $pdo, string $dbName): string
{
    $lines   = [];
    $lines[] = '-- Backup Database: `' . $dbName . '`';
    $lines[] = '-- Tanggal: ' . date('Y-m-d H:i:s');
    $lines[] = '';
    $lines[] = 'SET NAMES utf8mb4;';
    $lines[] = 'SET FOREIGN_KEY_CHECKS = 0;';
    $lines[] = '';

    $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);

    foreach ($tables as $tRow) {
        $table = (string) $tRow[0];
        $lines[] = '-- --------------------------------------------------------';
        $lines[] = '-- Struktur tabel `' . $table . '`';
        $lines[] = '-- --------------------------------------------------------';
        $lines[] = 'DROP TABLE IF EXISTS `' . $table . '`;';

        $createStmt = $pdo->query('SHOW CREATE TABLE `' . $table . '`')->fetch(PDO::FETCH_NUM);
        if ($createStmt && isset($createStmt[1])) {
            $lines[] = $createStmt[1] . ';';
        }
        $lines[] = '';

        $rows = $pdo->query('SELECT * FROM `' . $table . '`')->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($rows)) {
            $cols = array_map(static fn($c) => '`' . $c . '`', array_keys($rows[0]));
            $colList = implode(', ', $cols);

            foreach ($rows as $row) {
                $vals = [];
                foreach ($row as $v) {
                    $vals[] = ($v === null) ? 'NULL' : $pdo->quote((string) $v);
                }
                $lines[] = 'INSERT INTO `' . $table . '` (' . $colList . ') VALUES (' . implode(', ', $vals) . ');';
            }
            $lines[] = '';
        }
    }

    $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';
    $lines[] = '';

    return implode("\n", $lines);
}

/**
 * Menjalankan isi file .sql untuk restore database.
 * Mengembalikan ['ok' => bool, 'count' => int, 'error' => ?string].
 */
function backupRestoreSql(PDO $pdo, string $sqlContent): array
{
    $sqlContent = preg_replace('/^\xEF\xBB\xBF/', '', $sqlContent) ?? $sqlContent;
    $sqlLines   = preg_split('/\r\n|\r|\n/', $sqlContent) ?: [];

    $statements = [];
    $buffer     = '';
    $inString   = false;
    $quoteChar  = '';

    foreach ($sqlLines as $line) {
        $trimmed = ltrim($line);
        if (!$inString && ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#'))) {
            continue;
        }
        if (!$inString && preg_match('/^DELIMITER\s+/i', $trimmed)) {
            continue;
        }

        $len = strlen($line);
        for ($i = 0; $i < $len; $i++) {
            $ch   = $line[$i];
            $prev = $i > 0 ? $line[$i - 1] : '';

            if ($inString) {
                if ($ch === $quoteChar && $prev !== '\\') {
                    $inString = false;
                }
            } else {
                if ($ch === "'" || $ch === '"') {
                    $inString  = true;
                    $quoteChar = $ch;
                } elseif ($ch === ';') {
                    $stmt = trim($buffer);
                    if ($stmt !== '') {
                        $statements[] = $stmt;
                    }
                    $buffer = '';
                    continue;
                }
            }
            $buffer .= $ch;
        }
        $buffer .= "\n";
    }

    $tail = trim($buffer);
    if ($tail !== '') {
        $statements[] = $tail;
    }

    if (empty($statements)) {
        return ['ok' => false, 'count' => 0, 'error' => 'File SQL kosong atau tidak memiliki perintah yang valid.'];
    }

    $executed = 0;
    try {
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($statements as $stmt) {
            $pdo->exec($stmt);
            $executed++;
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        return ['ok' => true, 'count' => $executed, 'error' => null];
    } catch (PDOException $e) {
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        return ['ok' => false, 'count' => $executed, 'error' => 'Gagal menjalankan restore SQL: ' . $e->getMessage()];
    }
}
