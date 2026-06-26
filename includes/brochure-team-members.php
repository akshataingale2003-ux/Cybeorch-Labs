<?php
declare(strict_types=1);

/** Relative path under project root for brochure team photos. Drop files here to update PDF/website team avatars. */
function brochureTeamPhotoDirectory(): string
{
    return 'assets/brochure/images/team';
}

/** @return list<array{name: string, initials: string, role: string, bio: string, photo_file: string}> */
function brochureTeamMembersData(): array
{
    return [
        [
            'name'       => 'Akshata Ingale',
            'initials'   => 'AI',
            'role'       => 'Software Developer',
            'bio'        => 'Focused on building modern, scalable, and user-friendly applications. Passionate about solving complex problems, learning new technologies, and creating innovative software solutions with real-world impact.',
            'photo_file' => 'Akshata_Ingale.jpeg',
        ],
        [
            'name'       => 'Kalpesh Patil',
            'initials'   => 'KP',
            'role'       => 'UI/UX Designer',
            'bio'        => 'Works on intuitive digital experiences with accessibility and clean visual design, collaborating closely with engineering teams to convert ideas into polished user-centered interfaces.',
            'photo_file' => 'Kalpesh_Patil.jpg',
        ],
        [
            'name'       => 'Monali Patil',
            'initials'   => 'MP',
            'role'       => 'DevOps Engineer',
            'bio'        => 'Builds CI/CD pipelines and cloud infrastructure with a focus on automation, monitoring, scalability, and secure deployments.',
            'photo_file' => 'Monali_Patil.jpg',
        ],
        [
            'name'       => 'Vaibhav Dhotre',
            'initials'   => 'VD',
            'role'       => 'Cybersecurity Analyst',
            'bio'        => 'Focused on threat detection, vulnerability assessment, and security best practices for web and cloud systems.',
            'photo_file' => 'Vaibhav_Dhotre.jpg',
        ],
        [
            'name'       => 'Kalyani',
            'initials'   => 'K',
            'role'       => 'Full Stack Developer',
            'bio'        => 'Works on end-to-end web applications using modern JavaScript and PHP stacks, including APIs, performance optimization, and business-oriented feature delivery.',
            'photo_file' => 'Kalyani.jpg',
        ],
    ];
}

function brochureTeamPhotoRelativePath(string $photoFile): string
{
    return brochureTeamPhotoDirectory() . '/' . ltrim($photoFile, '/');
}

function brochureTeamPhotoExists(string $photoFile): bool
{
    $photoFile = trim($photoFile);
    if ($photoFile === '') {
        return false;
    }

    $fullPath = rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, brochureTeamPhotoRelativePath($photoFile));

    return is_file($fullPath);
}

function brochureTeamPhotoPublicPath(string $photoFile): ?string
{
    return brochureTeamPhotoExists($photoFile) ? brochureTeamPhotoRelativePath($photoFile) : null;
}

function brochureTeamPhotoUrl(string $brochureBase, string $photoFile): ?string
{
    if (!brochureTeamPhotoExists($photoFile)) {
        return null;
    }

    return rtrim($brochureBase, '/') . '/images/team/' . rawurlencode($photoFile);
}

/** @param array{name: string, initials: string, role: string, bio: string, photo_file: string} $member */
function renderBrochureTeamAvatar(string $brochureBase, array $member): void
{
    $name = htmlspecialchars((string) ($member['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $initials = htmlspecialchars((string) ($member['initials'] ?? '?'), ENT_QUOTES, 'UTF-8');
    $photoUrl = brochureTeamPhotoUrl($brochureBase, (string) ($member['photo_file'] ?? ''));

    if ($photoUrl !== null) {
        echo '<img src="' . htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . $name . '" class="team-card-avatar">';

        return;
    }

    echo '<div class="team-card-avatar team-card-avatar--placeholder">' . $initials . '</div>';
}

/** @return array<string, string|null> name => photo relative path */
function brochureTeamPhotoPathMap(): array
{
    $map = [];
    foreach (brochureTeamMembersData() as $member) {
        $map[(string) $member['name']] = brochureTeamPhotoPublicPath((string) $member['photo_file']);
    }

    return $map;
}

function ensureBrochureTeamPhotoAssets(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $teamDir = rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, brochureTeamPhotoDirectory());
    if (!is_dir($teamDir)) {
        @mkdir($teamDir, 0775, true);
    }

    $profileSource = rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images'
        . DIRECTORY_SEPARATOR . 'Team_Profile' . DIRECTORY_SEPARATOR . 'Akshata_Ingale.jpeg';
    $brochureDest = $teamDir . DIRECTORY_SEPARATOR . 'Akshata_Ingale.jpeg';
    if (is_file($profileSource) && (!is_file($brochureDest) || filemtime($profileSource) > filemtime($brochureDest))) {
        @copy($profileSource, $brochureDest);
    }

    $placeholders = [
        'Kalpesh_Patil.jpg' => 'KP',
        'Monali_Patil.jpg'  => 'MP',
        'Vaibhav_Dhotre.jpg'=> 'VD',
        'Kalyani.jpg'       => 'K',
    ];

    foreach ($placeholders as $filename => $initials) {
        $dest = $teamDir . DIRECTORY_SEPARATOR . $filename;
        if (is_file($dest)) {
            continue;
        }
        brochureTeamCreatePlaceholderPhoto($dest, $initials);
    }

    $staticTeamDir = rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR . 'company-profile'
        . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'team';
    if (!is_dir($staticTeamDir)) {
        @mkdir($staticTeamDir, 0775, true);
    }

    foreach (glob($teamDir . DIRECTORY_SEPARATOR . '*') ?: [] as $sourceFile) {
        if (!is_file($sourceFile)) {
            continue;
        }
        $destFile = $staticTeamDir . DIRECTORY_SEPARATOR . basename($sourceFile);
        if (!is_file($destFile) || filemtime($sourceFile) > filemtime($destFile)) {
            @copy($sourceFile, $destFile);
        }
    }
}

function brochureTeamRemoveStoredPhoto(string $photoFile): void
{
    $photoFile = trim($photoFile);
    if ($photoFile === '') {
        return;
    }

    $relativePaths = [
        brochureTeamPhotoRelativePath($photoFile),
        'assets/images/Team_Profile/' . $photoFile,
        'company-profile/assets/images/team/' . $photoFile,
    ];

    foreach ($relativePaths as $relativePath) {
        $fullPath = rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

function brochureTeamCreatePlaceholderPhoto(string $absolutePath, string $initials): bool
{
    if (!function_exists('imagecreatetruecolor')) {
        return false;
    }

    $size = 400;
    $image = imagecreatetruecolor($size, $size);
    if ($image === false) {
        return false;
    }

    $graphite = imagecolorallocate($image, 45, 45, 45);
    $gold = imagecolorallocate($image, 201, 162, 77);
    imagefilledrectangle($image, 0, 0, $size, $size, $graphite);

    $text = strtoupper(substr(trim($initials), 0, 2));
    $font = 5;
    $textWidth = imagefontwidth($font) * strlen($text);
    $textHeight = imagefontheight($font);
    imagestring(
        $image,
        $font,
        (int) (($size - $textWidth) / 2),
        (int) (($size - $textHeight) / 2),
        $text,
        $gold
    );

    $saved = imagejpeg($image, $absolutePath, 90);
    imagedestroy($image);

    return $saved;
}
