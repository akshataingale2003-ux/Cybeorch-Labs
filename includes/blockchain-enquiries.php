<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/** @return list<string> */
function blockchainEnquiryStatusOptions(): array
{
    return ['New', 'In Review', 'Contacted', 'Proposal Sent', 'Closed'];
}

function ensureBlockchainProjectEnquiriesSchema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_project_enquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(120) NOT NULL,
        company_name VARCHAR(180) DEFAULT NULL,
        email VARCHAR(180) NOT NULL,
        phone VARCHAR(24) NOT NULL,
        country VARCHAR(120) DEFAULT NULL,
        project_type VARCHAR(180) NOT NULL,
        industry VARCHAR(180) DEFAULT NULL,
        budget_range VARCHAR(120) DEFAULT NULL,
        timeline VARCHAR(120) DEFAULT NULL,
        project_details TEXT NOT NULL,
        preferred_contact_method VARCHAR(80) DEFAULT NULL,
        attachment_path VARCHAR(255) DEFAULT NULL,
        attachment_original VARCHAR(255) DEFAULT NULL,
        status VARCHAR(40) NOT NULL DEFAULT 'New',
        admin_notes TEXT DEFAULT NULL,
        ip_address VARCHAR(64) DEFAULT NULL,
        user_agent VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_bpe_created (created_at),
        INDEX idx_bpe_status (status),
        INDEX idx_bpe_email (email(120))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

/**
 * @param array<string, mixed> $data
 */
function insertBlockchainProjectEnquiry(array $data): int
{
    ensureBlockchainProjectEnquiriesSchema();
    $status = trim((string) ($data['status'] ?? 'New'));
    if (!in_array($status, blockchainEnquiryStatusOptions(), true)) {
        $status = 'New';
    }

    $id = (int) db()->insert(
        'INSERT INTO blockchain_project_enquiries
        (full_name, company_name, email, phone, country, project_type, industry, budget_range, timeline,
         project_details, preferred_contact_method, attachment_path, attachment_original, status, admin_notes, ip_address, user_agent)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [
            $data['full_name'],
            $data['company_name'] ?? null,
            $data['email'],
            $data['phone'],
            $data['country'] ?? null,
            $data['project_type'],
            $data['industry'] ?? null,
            $data['budget_range'] ?? null,
            $data['timeline'] ?? null,
            $data['project_details'],
            $data['preferred_contact_method'] ?? null,
            $data['attachment_path'] ?? null,
            $data['attachment_original'] ?? null,
            $status,
            $data['admin_notes'] ?? null,
            $data['ip_address'] ?? null,
            $data['user_agent'] ?? null,
        ]
    );

    require_once __DIR__ . '/form-submissions.php';
    recordFormSubmission([
        'form_key'          => 'blockchain-project',
        'form_label'        => 'Start a blockchain project',
        'source_page'       => 'start-blockchain-project.php',
        'full_name'         => $data['full_name'],
        'email'             => $data['email'],
        'phone'             => $data['phone'] ?? null,
        'summary'           => ($data['project_type'] ?? 'Blockchain') . ' — ' . ($data['company_name'] ?? $data['full_name']),
        'payload'           => $data,
        'storage_table'     => 'blockchain_project_enquiries',
        'storage_record_id' => $id,
    ]);

    return $id;
}

function updateBlockchainProjectEnquiry(int $id, string $status, string $adminNotes = ''): bool
{
    ensureBlockchainProjectEnquiriesSchema();
    if ($id < 1) {
        return false;
    }
    if (!in_array($status, blockchainEnquiryStatusOptions(), true)) {
        $status = 'New';
    }
    db()->execute(
        'UPDATE blockchain_project_enquiries SET status = ?, admin_notes = ?, updated_at = NOW() WHERE id = ?',
        [$status, $adminNotes, $id]
    );
    return true;
}

/**
 * @param array{status?: string, q?: string, limit?: int} $filters
 * @return array<int, array<string, mixed>>
 */
function adminFetchBlockchainProjectEnquiries(array $filters = []): array
{
    ensureBlockchainProjectEnquiriesSchema();
    require_once __DIR__ . '/admin-actions.php';
    ensureAdminActionsSchema();

    $status = $filters['status'] ?? 'active';
    $q = trim((string) ($filters['q'] ?? ''));
    $limit = max(1, min(500, (int) ($filters['limit'] ?? 500)));

    $where = [];
    $params = [];

    if ($status === 'deleted') {
        $where[] = 'b.deleted_at IS NOT NULL';
    } else {
        $where[] = adminSqlActive('b');
    }

    if ($q !== '') {
        $where[] = '(b.full_name LIKE ? OR b.email LIKE ? OR b.company_name LIKE ? OR b.project_type LIKE ?)';
        $like = '%' . $q . '%';
        $params = array_merge($params, [$like, $like, $like, $like]);
    }

    return db()->fetchAll(
        'SELECT b.* FROM blockchain_project_enquiries b WHERE ' . implode(' AND ', $where)
        . ' ORDER BY b.created_at DESC LIMIT ' . $limit,
        $params
    );
}

function getBlockchainProjectEnquiryById(int $id): ?array
{
    ensureBlockchainProjectEnquiriesSchema();
    if ($id < 1) {
        return null;
    }
    $row = db()->fetchOne('SELECT * FROM blockchain_project_enquiries WHERE id = ?', [$id]);
    return $row ?: null;
}

function getBlockchainProjectEnquiryCount(): int
{
    ensureBlockchainProjectEnquiriesSchema();
    return (int) (db()->fetchOne('SELECT COUNT(*) AS c FROM blockchain_project_enquiries')['c'] ?? 0);
}

function blockchainEnquiryUploadDir(): string
{
    return rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'blockchain';
}

function blockchainEnsureEnquiryUploadDir(): void
{
    $dir = blockchainEnquiryUploadDir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

/**
 * @return array{ok: bool, path?: string, original?: string, error?: string}
 */
function blockchainStoreEnquiryAttachment(array $file): array
{
    if (empty($file['name'])) {
        return ['ok' => true];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Could not upload attachment.'];
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Attachment must be 5 MB or smaller.'];
    }

    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        return ['ok' => false, 'error' => 'Allowed attachment types: PDF, DOC, DOCX, PNG, JPG, WEBP.'];
    }

    blockchainEnsureEnquiryUploadDir();
    $safeBase = preg_replace('/[^a-z0-9\-]+/i', '-', pathinfo((string) $file['name'], PATHINFO_FILENAME)) ?: 'attachment';
    $filename = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = blockchainEnquiryUploadDir() . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Failed to save attachment.'];
    }

    return [
        'ok'       => true,
        'path'     => 'uploads/blockchain/' . $filename,
        'original' => (string) $file['name'],
    ];
}

/** @return list<string> */
function blockchainProjectTypeOptions(): array
{
    return [
        'Smart Contract Development',
        'RWA Tokenization',
        'Enterprise Blockchain Solutions',
        'Web3 App Development',
        'Crypto Wallet Development',
        'Exchange Development',
        'DeFi Development',
        'NFT / Digital Asset Platform',
        'Blockchain + AI Solution',
        'Blockchain for Energy & Sustainability',
        'Other',
    ];
}

function handleBlockchainProjectEnquiryPost(string $redirectPath): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return;
    }

    startSession();

    $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 0 && $_POST === [] && ($_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        redirectWith($redirectPath, 'error', 'Upload too large or the request was incomplete. Please use a file under 5 MB and try again.');
    }

    if (!verifyCSRF((string) ($_POST['csrf_token'] ?? ''))) {
        redirectWith($redirectPath, 'error', 'Invalid form submission. Please refresh the page and try again.');
    }

    $fullName = sanitize($_POST['full_name'] ?? '');
    $company = sanitize($_POST['company_name'] ?? '');
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = sanitize($_POST['phone'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $projectType = sanitize($_POST['project_type'] ?? '');
    $industry = sanitize($_POST['industry'] ?? '');
    $budget = sanitize($_POST['budget_range'] ?? '');
    $timeline = sanitize($_POST['timeline'] ?? '');
    $details = trim((string) sanitize($_POST['project_details'] ?? ''));
    $contactMethod = sanitize($_POST['preferred_contact_method'] ?? '');

    $errors = [];
    if (strlen($fullName) < 2) {
        $errors[] = 'Full name is required.';
    }
    if (!isValidEmail($email)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen(preg_replace('/\D+/', '', $phone) ?? '') < 8) {
        $errors[] = 'Phone / WhatsApp is required.';
    }
    if ($projectType === '') {
        $errors[] = 'Please select a project type / service.';
    }
    if (strlen($details) < 20) {
        $errors[] = 'Please provide project details (at least 20 characters).';
    }

    $attachmentPath = '';
    $attachmentOriginal = '';
    if (empty($_FILES['attachment']['name'])) {
        $errors[] = 'Please upload your resume/CV.';
    } else {
        $upload = blockchainStoreEnquiryAttachment($_FILES['attachment']);
        if (!$upload['ok']) {
            $errors[] = $upload['error'] ?? 'Resume/CV upload failed.';
        } else {
            $attachmentPath = (string) ($upload['path'] ?? '');
            $attachmentOriginal = (string) ($upload['original'] ?? '');
        }
    }

    if ($errors !== []) {
        redirectWith($redirectPath, 'error', implode(' ', $errors));
    }

    insertBlockchainProjectEnquiry([
        'full_name'                => $fullName,
        'company_name'             => $company,
        'email'                    => $email,
        'phone'                    => $phone,
        'country'                  => $country,
        'project_type'             => $projectType,
        'industry'                 => $industry,
        'budget_range'             => $budget,
        'timeline'                 => $timeline,
        'project_details'          => $details,
        'preferred_contact_method' => $contactMethod,
        'attachment_path'          => $attachmentPath,
        'attachment_original'      => $attachmentOriginal,
        'ip_address'               => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
        'user_agent'               => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    ]);
    redirectWith($redirectPath, 'success', 'Thank you — your blockchain project enquiry has been submitted. Our team will review your requirements and get in touch soon.');
}
