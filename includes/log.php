<?php
/**
 * includes/log.php
 * Helper pencatatan aktivitas ke tbl_log_persuratan.
 */

/**
 * Mencatat aktivitas persuratan ke tbl_log_persuratan.
 */
function catatLogPersuratan(
    PDO $pdo,
    string $entitas,
    ?int $idEntitas,
    string $aksi,
    ?string $statusBaru,
    string $deskripsi,
    ?int $idUser
): void {
    $stmt = $pdo->prepare(
        'INSERT INTO tbl_log_persuratan (entitas, id_entitas, aksi, status_baru, deskripsi, id_user)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$entitas, $idEntitas, $aksi, $statusBaru, $deskripsi, $idUser]);
}
