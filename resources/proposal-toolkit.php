<?php
$page_title = 'Proposal Toolkit';
include '../includes/header.php';
include '../includes/navbar.php';

$templates = [
    ['name' => 'HEC NRPU Proposal Template',    'format' => 'DOCX', 'size' => '245 KB', 'file' => '#', 'category' => 'Proposal'],
    ['name' => 'PSF Research Proposal Format',   'format' => 'DOCX', 'size' => '180 KB', 'file' => '#', 'category' => 'Proposal'],
    ['name' => 'Budget Template',                'format' => 'XLSX', 'size' => '120 KB', 'file' => '#', 'category' => 'Financial'],
    ['name' => 'Gantt Chart Template',           'format' => 'XLSX', 'size' => '95 KB',  'file' => '#', 'category' => 'Planning'],
    ['name' => 'CV Format for PIs',              'format' => 'DOCX', 'size' => '65 KB',  'file' => '#', 'category' => 'Personnel'],
    ['name' => 'Collaboration Letter Template',  'format' => 'DOCX', 'size' => '45 KB',  'file' => '#', 'category' => 'Personnel'],
];

try {
    $rows = fetchAll(
        "SELECT id, title, file_path, external_link, file_type, file_size
         FROM downloads WHERE status = 'published'
         AND category IN ('Forms & Templates','Research Proposal Forms','Financial & Budget Forms','Researcher CV & Team Forms','General')
         ORDER BY sort_order ASC, title ASC
         LIMIT 12"
    );
    if (!empty($rows)) {
        $templates = array_map(function ($r) {
            $ext = strtoupper($r['file_type'] ?: pathinfo($r['file_path'] ?? '', PATHINFO_EXTENSION) ?: 'FILE');
            $size = '';
            if ($r['file_size']) {
                $kb = $r['file_size'] / 1024;
                $size = $kb < 1024 ? round($kb) . ' KB' : round($kb / 1024, 1) . ' MB';
            }
            $href = '#';
            if (!empty($r['id'])) {
                $href = 'download-track.php?id=' . (int) $r['id'];
            } elseif (!empty($r['external_link'])) {
                $href = $r['external_link'];
            }
            return ['name' => $r['title'], 'format' => $ext, 'size' => $size, 'file' => $href, 'category' => 'General'];
        }, $rows);
    }
} catch (Exception $e) { /* use fallback */ }

function fileTheme(string $fmt): array {
    return match(strtolower($fmt)) {
        'docx','doc'  => ['icon'=>'fa-file-word',       'bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'badge'=>'bg-blue-100 text-blue-700'],
        'xlsx','xls'  => ['icon'=>'fa-file-excel',      'bg'=>'bg-green-100',  'text'=>'text-green-700',  'badge'=>'bg-green-100 text-green-700'],
        'pdf'         => ['icon'=>'fa-file-pdf',        'bg'=>'bg-red-100',    'text'=>'text-red-700',    'badge'=>'bg-red-100 text-red-700'],
        'pptx','ppt'  => ['icon'=>'fa-file-powerpoint', 'bg'=>'bg-orange-100', 'text'=>'text-orange-700', 'badge'=>'bg-orange-100 text-orange-700'],
        default       => ['icon'=>'fa-file-alt',        'bg'=>'bg-gray-100',   'text'=>'text-gray-600',   'badge'=>'bg-gray-100 text-gray-600'],
    };
}
?>

<style>
/* ── Stage timeline circles ─────────────────────────────── */
.stage-circle {
    width: 3rem; height: 3rem;
    border-radius: 9999px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1rem;
    flex-shrink: 0;
}
.stage-circle.green  { background:#16a34a; box-shadow:0 0 0 4px #bbf7d0; }
.stage-circle.blue   { background:#2563eb; box-shadow:0 0 0 4px #bfdbfe; }
.stage-circle.purple { background:#7c3aed; box-shadow:0 0 0 4px #ddd6fe; }
.stage-circle.amber  { background:#d97706; box-shadow:0 0 0 4px #fde68a; }

/* ── Template download button ──────────────────────────── */
.dl-btn {
    width: 2.25rem; height: 2.25rem;
    border-radius: 9999px;
    background: #dcfce7;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: background .25s, transform .25s;
}
.dl-btn i { color: #15803d; font-size: 0.75rem; }
.template-card:hover .dl-btn { background: #15803d; transform: scale(1.1); }
.template-card:hover .dl-btn i { color: #fff; }

/* ── CTA card ───────────────────────────────────────────── */
.cta-box {
    background: linear-gradient(135deg,#15803d 0%,#14532d 100%);
    border-radius: 1.5rem;
    padding: 3.5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(21,128,61,.3);
}
.cta-box::before {
    content:''; position:absolute; top:-60px; right:-60px;
    width:200px; height:200px; border-radius:9999px;
    background:rgba(255,255,255,.07);
}
.cta-box::after {
    content:''; position:absolute; bottom:-50px; left:-50px;
    width:160px; height:160px; border-radius:9999px;
    background:rgba(255,255,255,.07);
}
.cta-inner { position:relative; z-index:1; }
.cta-icon {
    width:4rem; height:4rem; border-radius:1rem;
    background:rgba(255,255,255,.15);
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 1.25rem;
}
.cta-title {
    font-family:'Poppins',sans-serif;
    font-size:1.6rem; font-weight:700;
    color:#fff; margin-bottom:.75rem;
}
.cta-desc {
    color:rgba(255,255,255,.85);
    font-size:.95rem; line-height:1.65;
    max-width:34rem; margin:0 auto 2rem;
}
.cta-btn-white {
    display:inline-flex; align-items:center; gap:.5rem;
    background:#fff; color:#14532d;
    font-weight:600; padding:.75rem 1.6rem;
    border-radius:.75rem; text-decoration:none;
    transition:background .2s,transform .2s;
}
.cta-btn-white:hover { background:#f0fdf4; transform:translateY(-2px); }
.cta-btn-outline {
    display:inline-flex; align-items:center; gap:.5rem;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.35);
    color:#fff; font-weight:600; padding:.75rem 1.6rem;
    border-radius:.75rem; text-decoration:none;
    transition:background .2s,transform .2s;
}
.cta-btn-outline:hover { background:rgba(255,255,255,.22); transform:translateY(-2px); }
</style>

<main id="main-content">

    <!-- ── PAGE HEADER ──────────────────────────────────────── -->
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php" class="hover:text-white transition">Home</a></li>
                    <li class="breadcrumb-separator">/</li>
                    <li class="breadcrumb-item"><a href="downloads.php" class="hover:text-white transition">Resources</a></li>
                    <li class="breadcrumb-separator">/</li>
                    <li class="breadcrumb-item active" aria-current="page">Proposal Toolkit</li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div class="max-w-2xl">
                    <h1 class="text-4xl md:text-5xl font-bold mb-3 font-poppins" data-aos="fade-up">Proposal Toolkit</h1>
                    <p class="text-lg text-green-100" data-aos="fade-up" data-aos-delay="100">
                        Everything you need to write a winning grant proposal — templates, checklists, and expert tips in one place.
                    </p>
                </div>
                <!-- Quick-stat chips (inline styles avoid compiled-Tailwind gaps) -->
                <div class="flex gap-3 shrink-0" data-aos="fade-up" data-aos-delay="150">
                    <?php foreach ([['n'=>count($templates),'l'=>'Templates'],['n'=>6,'l'=>'Pro Tips'],['n'=>4,'l'=>'Stages']] as $chip): ?>
                    <div style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.28);border-radius:.75rem;padding:.65rem 1.1rem;text-align:center;min-width:72px;">
                        <div class="text-2xl font-bold"><?php echo $chip['n']; ?></div>
                        <div style="color:rgba(255,255,255,.75);font-size:.7rem;margin-top:2px;"><?php echo $chip['l']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ── PROPOSAL STAGES TIMELINE ────────────────────────── -->
    <section class="bg-white border-b border-gray-100" aria-label="Proposal Stages">
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-4xl mx-auto">
                <p class="text-center text-xs font-semibold text-gray-400 uppercase tracking-widest mb-10" data-aos="fade-up">
                    Proposal Journey
                </p>
                <div class="relative" data-aos="fade-up" data-aos-delay="100">
                    <!-- connector -->
                    <div class="hidden md:block absolute h-0.5 bg-green-100 z-0"
                         style="top:1.5rem;left:12.5%;right:12.5%;"></div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 relative z-10">
                        <?php
                        $stages = [
                            ['label'=>'Research','desc'=>'Identify funding call & read guidelines',  'icon'=>'fa-search',      'color'=>'green',  'txt'=>'text-green-700'],
                            ['label'=>'Draft',   'desc'=>'Use templates to build your proposal',     'icon'=>'fa-pen-nib',     'color'=>'blue',   'txt'=>'text-blue-700'],
                            ['label'=>'Review',  'desc'=>'Internal peer review & ORIC consultation', 'icon'=>'fa-user-check',  'color'=>'purple', 'txt'=>'text-purple-700'],
                            ['label'=>'Submit',  'desc'=>'Final sign-off and official submission',   'icon'=>'fa-paper-plane', 'color'=>'amber',  'txt'=>'text-amber-700'],
                        ];
                        foreach ($stages as $s): ?>
                        <div class="flex flex-col items-center text-center">
                            <div class="stage-circle <?php echo $s['color']; ?>">
                                <i class="fas <?php echo $s['icon']; ?> text-white"></i>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wide mb-1 <?php echo $s['txt']; ?>"><?php echo $s['label']; ?></span>
                            <p class="text-gray-400 text-xs leading-relaxed"><?php echo $s['desc']; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── TEMPLATES ───────────────────────────────────────── -->
    <section class="content-section bg-gray-50" aria-label="Templates">
        <div class="container mx-auto px-4">

            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider mb-3">Ready to Use</span>
                <h2 class="text-3xl font-bold text-gray-800 font-poppins">Download Templates</h2>
                <p class="text-gray-500 mt-2">Click any card to download the file instantly</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 max-w-6xl mx-auto">
                <?php foreach ($templates as $index => $tpl):
                    $th = fileTheme($tpl['format']);
                    $ph = $tpl['file'] === '#';
                ?>
                <a href="<?php echo htmlspecialchars($tpl['file']); ?>"
                   class="template-card group bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
                   data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 60; ?>"
                   <?php if ($ph): ?>onclick="return false;" title="Coming soon"<?php endif; ?>>

                    <div class="w-14 h-14 <?php echo $th['bg']; ?> rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas <?php echo $th['icon']; ?> <?php echo $th['text']; ?> text-2xl"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800 text-sm leading-snug group-hover:text-green-700 transition-colors"
                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            <?php echo htmlspecialchars($tpl['name']); ?>
                        </h3>
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold <?php echo $th['badge']; ?>">
                                <?php echo htmlspecialchars($tpl['format']); ?>
                            </span>
                            <?php if (!empty($tpl['size'])): ?>
                            <span class="text-xs text-gray-400"><?php echo htmlspecialchars($tpl['size']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($tpl['category']) && $tpl['category'] !== 'General'): ?>
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full"><?php echo htmlspecialchars($tpl['category']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="dl-btn">
                        <i class="fas fa-download"></i>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <p class="text-center text-gray-400 text-xs mt-6" data-aos="fade-up">
                <i class="fas fa-info-circle mr-1"></i>
                Files will be available once uploaded by the admin.
            </p>
        </div>
    </section>

    <!-- ── WRITING TIPS ─────────────────────────────────────── -->
    <section class="content-section bg-white" aria-label="Proposal Writing Tips">
        <div class="container mx-auto px-4">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider mb-3">Expert Advice</span>
                <h2 class="text-3xl font-bold text-gray-800 font-poppins">Proposal Writing Tips</h2>
                <p class="text-gray-500 mt-2">Follow these best practices to strengthen your application</p>
            </div>

            <?php
            $tips = [
                ['icon'=>'fa-clock',     'color'=>'green',  'title'=>'Start Early',          'body'=>'Begin preparation at least 2–3 months before the deadline. Rushing is the most common reason for rejection.'],
                ['icon'=>'fa-book-open', 'color'=>'blue',   'title'=>'Read Every Guideline', 'body'=>'Follow all instructions precisely — reviewers penalise non-compliant submissions immediately.'],
                ['icon'=>'fa-bullseye',  'color'=>'purple', 'title'=>'SMART Objectives',     'body'=>'Define objectives that are Specific, Measurable, Achievable, Relevant, and Time-bound.'],
                ['icon'=>'fa-calculator','color'=>'amber',  'title'=>'Justify Every Rupee',  'body'=>'Prepare a detailed budget aligned to each activity. Unexplained line items are a red flag.'],
                ['icon'=>'fa-users',     'color'=>'teal',   'title'=>'Build a Strong Team',  'body'=>'Assemble co-investigators with complementary skills. Team capability matters as much as the idea.'],
                ['icon'=>'fa-comments',  'color'=>'rose',   'title'=>'Seek Peer Review',     'body'=>"Have a colleague outside your field review the draft. If they can't follow it, reviewers won't either."],
            ];
            $tc = [
                'green'  => ['bg'=>'bg-green-50',  'ib'=>'bg-green-100',  'it'=>'text-green-700',  'bd'=>'border-green-200'],
                'blue'   => ['bg'=>'bg-blue-50',   'ib'=>'bg-blue-100',   'it'=>'text-blue-700',   'bd'=>'border-blue-200'],
                'purple' => ['bg'=>'bg-purple-50', 'ib'=>'bg-purple-100', 'it'=>'text-purple-700', 'bd'=>'border-purple-200'],
                'amber'  => ['bg'=>'bg-amber-50',  'ib'=>'bg-amber-100',  'it'=>'text-amber-700',  'bd'=>'border-amber-200'],
                'teal'   => ['bg'=>'bg-teal-50',   'ib'=>'bg-teal-100',   'it'=>'text-teal-700',   'bd'=>'border-teal-200'],
                'rose'   => ['bg'=>'bg-rose-50',   'ib'=>'bg-rose-100',   'it'=>'text-rose-700',   'bd'=>'border-rose-200'],
            ];
            ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <?php foreach ($tips as $i => $tip):
                    $c = $tc[$tip['color']];
                ?>
                <div class="<?php echo $c['bg']; ?> border <?php echo $c['bd']; ?> rounded-2xl p-6 hover:shadow-md transition-shadow"
                     data-aos="fade-up" data-aos-delay="<?php echo ($i % 3) * 80; ?>">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 <?php echo $c['ib']; ?> rounded-xl flex items-center justify-center shrink-0">
                            <i class="fas <?php echo $tip['icon']; ?> <?php echo $c['it']; ?> text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1"><?php echo $tip['title']; ?></h4>
                            <p class="text-gray-600 text-sm leading-relaxed"><?php echo $tip['body']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ── PRE-SUBMISSION CHECKLIST ────────────────────────── -->
    <section class="content-section bg-gray-50" aria-label="Submission Checklist">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider mb-3">Before You Submit</span>
                    <h2 class="text-3xl font-bold text-gray-800 font-poppins">Pre-Submission Checklist</h2>
                </div>

                <?php
                $checklist = [
                    ['section'=>'Document Completeness','items'=>[
                        'Project title and abstract (within word limit)',
                        'Background and literature review section included',
                        'Methodology clearly described with timelines',
                        'Expected outcomes and impact statement written',
                    ]],
                    ['section'=>'Budget & Team','items'=>[
                        'Budget template filled with justifications for each item',
                        'CV of PI and all co-investigators attached',
                        'Collaboration letters (if inter-institutional) included',
                        'Institutional endorsement / sign-off obtained',
                    ]],
                    ['section'=>'Formatting & Compliance','items'=>[
                        'Correct template / funder-specified format used',
                        'Page limits and font size requirements met',
                        'All figures, tables, and references properly formatted',
                        'Plagiarism declaration signed',
                    ]],
                ];
                ?>

                <div class="space-y-5">
                    <?php foreach ($checklist as $gi => $group): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
                         data-aos="fade-up" data-aos-delay="<?php echo $gi * 80; ?>">
                        <div class="bg-green-700 px-5 py-3 flex items-center gap-2">
                            <i class="fas fa-clipboard-check text-green-200 text-sm"></i>
                            <span class="font-semibold text-white text-sm"><?php echo $group['section']; ?></span>
                        </div>
                        <ul class="divide-y divide-gray-50">
                            <?php foreach ($group['items'] as $item): ?>
                            <li class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <span class="w-5 h-5 rounded border-2 border-gray-300 flex items-center justify-center shrink-0 text-gray-300">
                                    <i class="fas fa-check text-xs"></i>
                                </span>
                                <?php echo htmlspecialchars($item); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ── CTA ─────────────────────────────────────────────── -->
    <section class="content-section bg-white" aria-label="Get Help">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto cta-box" data-aos="zoom-in">
                <div class="cta-inner">
                    <div class="cta-icon">
                        <i class="fas fa-hands-helping text-white text-2xl"></i>
                    </div>
                    <p class="cta-title">Need Personalised Help?</p>
                    <p class="cta-desc">
                        Our ORIC team can review your draft, advise on suitable funding calls, and guide you through the full submission process.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="../contact.php" class="cta-btn-white">
                            <i class="fas fa-envelope"></i> Contact ORIC
                        </a>
                        <a href="links.php" class="cta-btn-outline">
                            <i class="fas fa-external-link-alt"></i> Funding Links
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include '../includes/footer.php'; ?>