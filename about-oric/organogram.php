<?php
$page_title = 'Organogram';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
/* ── Connector lines ── */
.org-connector {
    position: relative;
    margin: 0 auto;
}
.org-line {
    position: absolute;
    background: #4ade80; /* green-400 */
}
.org-line-blue   { background: #60a5fa; } /* blue-400  */
.org-line-purple { background: #c084fc; } /* purple-400*/
.org-line-v  { width: 2px; }
.org-line-h  { height: 2px; }

/* ── Node cards ── */
.org-node {
    border-radius: 0.875rem;
    transition: box-shadow .2s, transform .2s;
}
.org-node:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,.12); }

/* Mobile: hide connectors, stack vertically */
@media (max-width: 767px) {
    .org-connector { display: none !important; }
    .org-level { flex-direction: column !important; align-items: center !important; gap: 1rem !important; }
    .org-level > * { width: 100% !important; max-width: 320px; }
}
</style>

<main id="main-content">

    <!-- Page Header -->
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">About ORIC</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Organogram</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Organogram</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Organizational structure of ORIC at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- ═══════════════ ORGANOGRAM ═══════════════ -->
    <section class="content-section bg-white overflow-x-auto" aria-label="Organogram">
        <div class="container mx-auto px-4">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-3 font-poppins">Organizational Structure</h2>
                <p class="text-gray-500">Reporting hierarchy and departmental structure of ORIC, UAF</p>
            </div>

            <div class="max-w-5xl mx-auto" style="min-width:320px;">

                <!-- ── Level 1 : Vice Chancellor ── -->
                <div class="flex justify-center" data-aos="fade-down">
                    <div class="org-node w-72 text-white shadow-xl p-6 text-center" style="background:linear-gradient(to right,#166534,#15803d);">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3" style="background:rgba(255,255,255,0.2);">
                            <i class="fas fa-university text-2xl text-white"></i>
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-green-100 mb-1">Level 1</p>
                        <h3 class="text-lg font-bold font-poppins text-white">Vice Chancellor</h3>
                        <p class="text-green-100 text-xs mt-1">University of Agriculture, Faisalabad</p>
                    </div>
                </div>

                <!-- connector: VC → Director -->
                <div class="org-connector" style="height:40px; width:2px; background:#4ade80; margin:0 auto;"></div>

                <!-- ── Level 2 : Director ORIC ── -->
                <div class="flex justify-center" data-aos="fade-down" data-aos-delay="100">
                    <div class="org-node w-72 text-white shadow-lg p-6 text-center" style="background:linear-gradient(to right,#15803d,#16a34a);">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3" style="background:rgba(255,255,255,0.2);">
                            <i class="fas fa-user-tie text-2xl text-white"></i>
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-green-100 mb-1">Level 2</p>
                        <h3 class="text-lg font-bold font-poppins text-white">Director ORIC</h3>
                        <p class="text-green-100 text-xs mt-1">Office of Research, Innovation &amp; Commercialization</p>
                    </div>
                </div>

                <!-- connector: Director → DD Research + DD Innovation -->
                <!-- Total width = max-w-5xl; DDs in col-span-2 of grid-cols-4 → centers at 25% & 75% -->
                <div class="org-connector" style="position:relative; height:48px;">
                    <!-- vertical from director -->
                    <div class="org-line org-line-v" style="top:0;left:50%;transform:translateX(-50%);height:24px;"></div>
                    <!-- horizontal bar 25%→75% -->
                    <div class="org-line org-line-h" style="top:24px;left:25%;right:25%;"></div>
                    <!-- drop to DD Research -->
                    <div class="org-line org-line-v" style="top:24px;left:25%;transform:translateX(-50%);height:24px;"></div>
                    <!-- drop to DD Innovation -->
                    <div class="org-line org-line-v" style="top:24px;left:75%;transform:translateX(-50%);height:24px;"></div>
                </div>

                <!-- ── Level 3 : Deputy Directors ── -->
                <div class="org-level grid grid-cols-4 gap-4" data-aos="fade-up" data-aos-delay="150">
                    <!-- DD Research spans cols 1-2 -->
                    <div class="col-span-2 flex justify-center">
                        <div class="org-node w-full max-w-xs text-white shadow-lg p-5 text-center" style="background:linear-gradient(to right,#1d4ed8,#2563eb);">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2" style="background:rgba(255,255,255,0.2);">
                                <i class="fas fa-flask text-xl text-white"></i>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:#dbeafe;">Level 3 — Research</p>
                            <h3 class="text-base font-bold font-poppins text-white">Deputy Director</h3>
                            <p class="text-xs mt-1" style="color:#dbeafe;">Research Coordination &amp; Management</p>
                        </div>
                    </div>
                    <!-- DD Innovation spans cols 3-4 -->
                    <div class="col-span-2 flex justify-center">
                        <div class="org-node w-full max-w-xs text-white shadow-lg p-5 text-center" style="background:linear-gradient(to right,#6b21a8,#9333ea);">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2" style="background:rgba(255,255,255,0.2);">
                                <i class="fas fa-lightbulb text-xl text-white"></i>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:#f3e8ff;">Level 3 — Innovation</p>
                            <h3 class="text-base font-bold font-poppins text-white">Deputy Director</h3>
                            <p class="text-xs mt-1" style="color:#f3e8ff;">Innovation &amp; Commercialization</p>
                        </div>
                    </div>
                </div>

                <!-- connector: DDs → Managers
                     4-col grid → manager centers at 12.5%, 37.5%, 62.5%, 87.5%
                     DD Research  center 25%  → bar from 12.5% to 37.5%
                     DD Innovation center 75% → bar from 62.5% to 87.5% -->
                <div class="org-connector" style="position:relative; height:48px;">
                    <!-- DD Research vertical drop -->
                    <div class="org-line org-line-v org-line-blue"  style="top:0;left:25%;transform:translateX(-50%);height:24px;"></div>
                    <!-- DD Research horizontal bar -->
                    <div class="org-line org-line-h org-line-blue"  style="top:24px;left:12.5%;width:25%;"></div>
                    <!-- Manager 1 drop (12.5%) -->
                    <div class="org-line org-line-v org-line-blue"  style="top:24px;left:12.5%;transform:translateX(-50%);height:24px;"></div>
                    <!-- Manager 2 drop (37.5%) -->
                    <div class="org-line org-line-v org-line-blue"  style="top:24px;left:37.5%;transform:translateX(-50%);height:24px;"></div>

                    <!-- DD Innovation vertical drop -->
                    <div class="org-line org-line-v org-line-purple" style="top:0;left:75%;transform:translateX(-50%);height:24px;"></div>
                    <!-- DD Innovation horizontal bar -->
                    <div class="org-line org-line-h org-line-purple" style="top:24px;left:62.5%;width:25%;"></div>
                    <!-- Manager 3 drop (62.5%) -->
                    <div class="org-line org-line-v org-line-purple" style="top:24px;left:62.5%;transform:translateX(-50%);height:24px;"></div>
                    <!-- Manager 4 drop (87.5%) -->
                    <div class="org-line org-line-v org-line-purple" style="top:24px;left:87.5%;transform:translateX(-50%);height:24px;"></div>
                </div>

                <!-- ── Level 4 : Managers ── -->
                <div class="org-level grid grid-cols-4 gap-4" data-aos="fade-up" data-aos-delay="200">
                    <?php
                    $managers = [
                        ['icon'=>'fa-project-diagram','label'=>'Research Projects', 'color'=>'blue'],
                        ['icon'=>'fa-hand-holding-usd','label'=>'Grants &amp; Funding','color'=>'blue'],
                        ['icon'=>'fa-exchange-alt',    'label'=>'Technology Transfer','color'=>'purple'],
                        ['icon'=>'fa-brain',           'label'=>'IP Management',      'color'=>'purple'],
                    ];
                    $mgColours = ['blue'=>'bg-blue-50 border-blue-200 text-blue-900','purple'=>'bg-purple-50 border-purple-200 text-purple-900'];
                    $mgIcon    = ['blue'=>'text-blue-600 bg-blue-100','purple'=>'text-purple-600 bg-purple-100'];
                    foreach ($managers as $m):
                        $c = $m['color'];
                    ?>
                    <div class="org-node border-2 <?php echo $mgColours[$c]; ?> p-4 text-center shadow-sm">
                        <div class="w-10 h-10 <?php echo $mgIcon[$c]; ?> rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas <?php echo $m['icon']; ?> text-sm"></i>
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-0.5">Manager</p>
                        <p class="text-sm font-bold font-poppins leading-tight"><?php echo $m['label']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- connector: Managers → Support Staff (each gets single vertical drop) -->
                <div class="org-connector" style="position:relative; height:32px;">
                    <div class="org-line org-line-v org-line-blue"   style="top:0;left:12.5%;transform:translateX(-50%);height:32px;"></div>
                    <div class="org-line org-line-v org-line-blue"   style="top:0;left:37.5%;transform:translateX(-50%);height:32px;"></div>
                    <div class="org-line org-line-v org-line-purple" style="top:0;left:62.5%;transform:translateX(-50%);height:32px;"></div>
                    <div class="org-line org-line-v org-line-purple" style="top:0;left:87.5%;transform:translateX(-50%);height:32px;"></div>
                </div>

                <!-- ── Level 5 : Support Staff ── -->
                <div class="org-level grid grid-cols-4 gap-4" data-aos="fade-up" data-aos-delay="250">
                    <?php
                    $support = [
                        ['icon'=>'fa-users',     'label'=>'Research Coordinators', 'sub'=>'Faculty-wise',    'border'=>'border-blue-200'],
                        ['icon'=>'fa-file-alt',  'label'=>'Grants Officers',        'sub'=>'Proposal Review', 'border'=>'border-blue-200'],
                        ['icon'=>'fa-handshake', 'label'=>'Liaison Officers',       'sub'=>'Industry Links',  'border'=>'border-purple-200'],
                        ['icon'=>'fa-gavel',     'label'=>'IPR Officers',           'sub'=>'Patent Filing',   'border'=>'border-purple-200'],
                    ];
                    foreach ($support as $s):
                    ?>
                    <div class="org-node border-2 <?php echo $s['border']; ?> bg-gray-50 p-3 text-center shadow-sm">
                        <i class="fas <?php echo $s['icon']; ?> text-gray-600 text-lg mb-1 block"></i>
                        <p class="text-xs font-bold text-gray-800 font-poppins leading-tight"><?php echo $s['label']; ?></p>
                        <p class="text-xs text-gray-600 mt-0.5"><?php echo $s['sub']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div><!-- /max-w-5xl -->

            <!-- Legend -->
            <div class="flex flex-wrap justify-center gap-6 mt-14" data-aos="fade-up">
                <?php
                $legend = [
                    ['color'=>'bg-green-700',  'label'=>'Senior Leadership'],
                    ['color'=>'bg-blue-600',   'label'=>'Research Division'],
                    ['color'=>'bg-purple-600', 'label'=>'Innovation Division'],
                    ['color'=>'bg-gray-300',   'label'=>'Support Staff'],
                ];
                foreach ($legend as $l):
                ?>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span class="w-3 h-3 rounded-full <?php echo $l['color']; ?> inline-block"></span>
                    <?php echo $l['label']; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════ KEY FUNCTIONS ═══════════════ -->
    <section class="content-section bg-gray-50" aria-label="Key Functions">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Key Functions by Division</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Responsibilities distributed across ORIC's two core divisions</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Research Division -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-5 flex items-center gap-4" style="background:linear-gradient(to right,#1d4ed8,#3b82f6);">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.2);">
                            <i class="fas fa-flask text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide" style="color:#dbeafe;">Deputy Director</p>
                            <h3 class="text-white text-lg font-bold font-poppins">Research Division</h3>
                        </div>
                    </div>
                    <ul class="p-6 space-y-3">
                        <?php foreach ([
                            'Research project coordination',
                            'Grant proposal development',
                            'Funding opportunity identification',
                            'Research ethics compliance',
                            'Publication &amp; dissemination support',
                        ] as $item): ?>
                        <li class="flex items-start gap-3 text-gray-600 text-sm">
                            <i class="fas fa-check-circle text-blue-500 mt-0.5 flex-shrink-0"></i>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Innovation Division -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-5 flex items-center gap-4" style="background:linear-gradient(to right,#6b21a8,#9333ea);">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.2);">
                            <i class="fas fa-lightbulb text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide" style="color:#f3e8ff;">Deputy Director</p>
                            <h3 class="text-white text-lg font-bold font-poppins">Innovation Division</h3>
                        </div>
                    </div>
                    <ul class="p-6 space-y-3">
                        <?php foreach ([
                            'Technology transfer &amp; licensing',
                            'Intellectual property management',
                            'Startup incubation support',
                            'Industry &amp; government partnerships',
                            'Commercialization of research outcomes',
                        ] as $item): ?>
                        <li class="flex items-start gap-3 text-gray-600 text-sm">
                            <i class="fas fa-check-circle text-purple-500 mt-0.5 flex-shrink-0"></i>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include '../includes/footer.php'; ?>
