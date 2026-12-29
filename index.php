<?php
declare(strict_types=1);

use PboPertemuan15\Config\AppConfig;
use PboPertemuan15\Models\CodeReviewChecklist;
use PboPertemuan15\Models\PeerAssessment;
use PboPertemuan15\Models\ProjectPresentation;
use PboPertemuan15\Models\TeachingScenario;
use PboPertemuan15\Services\EvaluationRepository;

spl_autoload_register(static function (string $class): void {
    $prefix = 'PboPertemuan15\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $baseDir = __DIR__ . '/';

    $candidates = [
        $baseDir . 'config/' . basename($relative) . '.php',
        $baseDir . 'src/' . $relative . '.php',
    ];

    foreach ($candidates as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$repo = new EvaluationRepository();

$repo->add(new ProjectPresentation(
    title: 'Demo Aplikasi OOP PHP',
    score: 92.0,
    repositoryUrl: 'https://github.com/username/pbo-2424031635-pertemuan15',
    improvementPlan: [
        'Rapikan validasi input pada form',
        'Lengkapi dokumentasi UML & SOLID untuk laporan akhir UAS',
    ],
    notes: 'Siap dikembangkan untuk luaran UAS pekan 16.'
));

$repo->add(new CodeReviewChecklist(
    title: 'Review Repository Kelompok Lain',
    targetRepository: 'https://github.com/kelompok-lain/pbo-project',
    checklist: [
        'psr_autoloading' => true,
        'encapsulation_and_interfaces' => true,
        'readme_documentation' => true,
        'git_commit_history' => false,
    ],
    notes: 'Sarankan penambahan commit message yang lebih deskriptif.'
));

$repo->add(new PeerAssessment(
    title: 'Peer Assessment & Refleksi',
    reviewerNim: AppConfig::NIM,
    score: 90.0,
    reflection: 'Kolaborasi Git dan code review membantu menemukan celah struktur class lebih awal.',
    notes: 'Refleksi individu pertemuan 15.'
));

$repo->add(new TeachingScenario(
    title: 'Mengajarkan OOP di SMK',
    targetLevel: 'SMK Kelas XI RPL',
    learningSteps: [
        'Analogi dunia nyata (class & object)',
        'Live coding inheritance & interface',
        'Mini code review antar siswa',
    ],
    score: 91.0,
    notes: 'Fokus pada pemahaman konsep sebelum pattern lanjutan.'
));

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'identitas' => [
        'nama' => AppConfig::STUDENT_NAME,
        'nim' => AppConfig::NIM,
        'prodi' => AppConfig::STUDY_PROGRAM,
        'fakultas' => AppConfig::FACULTY,
        'universitas' => AppConfig::UNIVERSITY,
    ],
    'mata_kuliah' => AppConfig::COURSE,
    'pertemuan' => AppConfig::MEETING,
    'rata_rata_skor' => $repo->averageScore(),
    'rekap' => array_map(static fn($item) => $item->toSummaryArray(), $repo->all()),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
