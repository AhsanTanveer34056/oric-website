<?php
// Get current page and directory for active states
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!-- Navigation -->
<nav id="navbar" class="fixed w-full z-50 transition-all duration-500 bg-white shadow-sm py-3">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center">
            <!-- Logo Section -->
            <a href="<?php echo getBaseUrl(); ?>index.php" class="flex items-center cursor-pointer focus-visible" aria-label="UAF ORIC Home">
                <picture>
                    <source srcset="<?php echo getBaseUrl(); ?>assets/images/LOGOS/logo-navbar.webp" type="image/webp">
                    <img src="<?php echo getBaseUrl(); ?>assets/images/LOGOS/logo-navbar.png"
                         alt="UAF ORIC – Office of Research, Innovation & Commercialization"
                         class="h-16 w-auto"
                         width="800" height="260"
                         style="filter: contrast(1.15) brightness(1.04);"
                         loading="eager">
                </picture>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-1">
                <!-- Home -->
                <a href="<?php echo getBaseUrl(); ?>index.php" class="nav-link group focus-visible <?php echo $current_page == 'index' && $current_dir == 'oric-website' ? 'active' : ''; ?>">
                    <i class="fas fa-home mr-2" aria-hidden="true"></i>
                    <span>Home</span>
                    <div class="nav-underline"></div>
                </a>

                <!-- About ORIC -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>about-oric/index.php" class="nav-link group focus-visible whitespace-nowrap <?php echo $current_dir == 'about-oric' ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle mr-2" aria-hidden="true"></i>
                        <span>About ORIC</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>about-oric/index.php" class="dropdown-item">
                            <i class="fas fa-home"></i>
                            About ORIC Home
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>about-oric/introduction.php" class="dropdown-item">
                            <i class="fas fa-building"></i>
                            Introduction
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>about-oric/vision-mission.php" class="dropdown-item">
                            <i class="fas fa-bullseye"></i>
                            Vision & Mission
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>about-oric/oric-team.php" class="dropdown-item">
                            <i class="fas fa-users"></i>
                            ORIC Team
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>about-oric/organogram.php" class="dropdown-item">
                            <i class="fas fa-sitemap"></i>
                            Organogram
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>about-oric/functions.php" class="dropdown-item">
                            <i class="fas fa-tasks"></i>
                            Functions & Responsibilities
                        </a>
                    </div>
                </div>

                <!-- Research -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>research/projects.php" class="nav-link group focus-visible <?php echo $current_dir == 'research' ? 'active' : ''; ?>">
                        <i class="fas fa-flask mr-2" aria-hidden="true"></i>
                        <span>Research</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>research/projects.php" class="dropdown-item">
                            <i class="fas fa-project-diagram"></i>
                            Research Projects
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>research/centers.php" class="dropdown-item">
                            <i class="fas fa-university"></i>
                            Research Centers
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>research/publications.php" class="dropdown-item">
                            <i class="fas fa-book"></i>
                            Publications
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>research/patents.php" class="dropdown-item">
                            <i class="fas fa-certificate"></i>
                            Patents
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>research/database.php" class="dropdown-item">
                            <i class="fas fa-database"></i>
                            Research Database
                        </a>
                    </div>
                </div>

                <!-- Funding Opportunities -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>funding/hec-grants.php" class="nav-link group focus-visible <?php echo $current_dir == 'funding' ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding-usd mr-2" aria-hidden="true"></i>
                        <span>Funding</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>funding/hec-grants.php" class="dropdown-item">
                            <i class="fas fa-graduation-cap"></i>
                            HEC Grants
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>funding/psf-grants.php" class="dropdown-item">
                            <i class="fas fa-atom"></i>
                            PSF Grants
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>funding/international.php" class="dropdown-item">
                            <i class="fas fa-globe"></i>
                            International Grants
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>funding/industry.php" class="dropdown-item">
                            <i class="fas fa-industry"></i>
                            Industry Funding
                        </a>
                    </div>
                </div>

                <!-- Innovation & Commercialization -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>innovation/technology-transfer.php" class="nav-link group focus-visible <?php echo $current_dir == 'innovation' ? 'active' : ''; ?>">
                        <i class="fas fa-lightbulb mr-2" aria-hidden="true"></i>
                        <span>Innovation</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>innovation/technology-transfer.php" class="dropdown-item">
                            <i class="fas fa-cogs"></i>
                            Technology Transfer
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>innovation/commercialization.php" class="dropdown-item">
                            <i class="fas fa-chart-line"></i>
                            Commercialization
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>innovation/ip-management.php" class="dropdown-item">
                            <i class="fas fa-brain"></i>
                            Intellectual Property
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>innovation/startups.php" class="dropdown-item">
                            <i class="fas fa-rocket"></i>
                            Startups & Incubation
                        </a>
                    </div>
                </div>

                <!-- Policies & Guidelines -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>policies/research-policy.php" class="nav-link group focus-visible <?php echo $current_dir == 'policies' ? 'active' : ''; ?>">
                        <i class="fas fa-file-contract mr-2" aria-hidden="true"></i>
                        <span>Policies</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>policies/research-policy.php" class="dropdown-item">
                            <i class="fas fa-balance-scale"></i>
                            Research Policy
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>policies/ethics-policy.php" class="dropdown-item">
                            <i class="fas fa-user-shield"></i>
                            Ethics Policy
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>policies/financial-policy.php" class="dropdown-item">
                            <i class="fas fa-money-bill-wave"></i>
                            Financial Policy
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>policies/ipr-policy.php" class="dropdown-item">
                            <i class="fas fa-gavel"></i>
                            IPR Policy
                        </a>
                    </div>
                </div>

                <!-- Events -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>events/workshops.php" class="nav-link group focus-visible <?php echo $current_dir == 'events' ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-alt mr-2" aria-hidden="true"></i>
                        <span>Events</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>events/workshops.php" class="dropdown-item">
                            <i class="fas fa-microphone"></i>
                            Workshops
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>events/seminars.php" class="dropdown-item">
                            <i class="fas fa-users"></i>
                            Seminars
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>events/conferences.php" class="dropdown-item">
                            <i class="fas fa-graduation-cap"></i>
                            Conferences
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>events/announcements.php" class="dropdown-item">
                            <i class="fas fa-bullhorn"></i>
                            Announcements
                        </a>
                    </div>
                </div>

                <!-- Resources -->
                <div class="dropdown">
                    <a href="<?php echo getBaseUrl(); ?>resources/proposal-toolkit.php" class="nav-link group focus-visible <?php echo $current_dir == 'resources' ? 'active' : ''; ?>">
                        <i class="fas fa-tools mr-2" aria-hidden="true"></i>
                        <span>Resources</span>
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                        <div class="nav-underline"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo getBaseUrl(); ?>resources/proposal-toolkit.php" class="dropdown-item">
                            <i class="fas fa-file-signature"></i>
                            Proposal Writing
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>resources/guidelines.php" class="dropdown-item">
                            <i class="fas fa-book-open"></i>
                            Guidelines
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>resources/downloads.php" class="dropdown-item">
                            <i class="fas fa-download"></i>
                            Forms & Templates
                        </a>
                        <a href="<?php echo getBaseUrl(); ?>resources/links.php" class="dropdown-item">
                            <i class="fas fa-link"></i>
                            Useful Links
                        </a>
                    </div>
                </div>

                <!-- Contact -->
                <a href="<?php echo getBaseUrl(); ?>contact.php" class="nav-link group focus-visible <?php echo $current_page == 'contact' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope mr-2" aria-hidden="true"></i>
                    <span>Contact</span>
                    <div class="nav-underline"></div>
                </a>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center space-x-4">
                <!-- Search Button -->
                <div class="relative">
                    <button id="search-toggle"
                        class="p-2 text-gray-600 hover:text-primary-700 transition focus-visible rounded-full"
                        aria-label="Search"
                        aria-expanded="false">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </button>
                    <div id="search-bar" class="search-bar absolute right-0 top-full mt-2">
                        <form action="<?php echo getBaseUrl(); ?>search.php" method="GET">
                            <input type="text" name="q" placeholder="Search..."
                                class="w-64 px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </form>
                    </div>
                </div>

                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle"
                    class="lg:hidden p-2 text-gray-600 hover:text-primary-700 transition focus-visible rounded-full"
                    aria-label="Menu"
                    aria-expanded="false">
                    <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                </button>
            </div>
        </div>

    </div>
</nav>

<!-- Mobile Drawer Overlay -->
<div id="mobile-overlay" aria-hidden="true" style="display:none"></div>

<!-- Mobile Slide-in Drawer -->
<div id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Navigation menu" style="display:none">
    <!-- Drawer Header -->
    <div class="drawer-header">
        <div class="flex items-center">
            <picture>
                <source srcset="<?php echo getBaseUrl(); ?>assets/images/LOGOS/logo-navbar.webp" type="image/webp">
                <img src="<?php echo getBaseUrl(); ?>assets/images/LOGOS/logo-navbar.png"
                     alt="UAF ORIC"
                     class="h-12 w-auto"
                     width="800" height="260"
                     style="filter: contrast(1.15) brightness(1.04);">
            </picture>
        </div>
        <button id="drawer-close" class="drawer-close-btn focus-visible" aria-label="Close menu">
            <i class="fas fa-times text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Drawer Body -->
    <div class="drawer-body">
        <a href="<?php echo getBaseUrl(); ?>index.php" class="mobile-nav-link focus-visible <?php echo $current_page == 'index' && $current_dir == 'oric-website' ? 'active' : ''; ?>">
            <i class="fas fa-home w-6 text-center" aria-hidden="true"></i>
            <span>Home</span>
        </a>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'about-oric' ? 'active' : ''; ?>">
                <i class="fas fa-info-circle w-6 text-center" aria-hidden="true"></i>
                <span>About ORIC</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>about-oric/index.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">About ORIC Home</a>
                <a href="<?php echo getBaseUrl(); ?>about-oric/introduction.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Introduction</a>
                <a href="<?php echo getBaseUrl(); ?>about-oric/vision-mission.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Vision & Mission</a>
                <a href="<?php echo getBaseUrl(); ?>about-oric/oric-team.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">ORIC Team</a>
                <a href="<?php echo getBaseUrl(); ?>about-oric/organogram.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Organogram</a>
                <a href="<?php echo getBaseUrl(); ?>about-oric/functions.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Functions & Responsibilities</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'research' ? 'active' : ''; ?>">
                <i class="fas fa-flask w-6 text-center" aria-hidden="true"></i>
                <span>Research</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>research/projects.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Research Projects</a>
                <a href="<?php echo getBaseUrl(); ?>research/centers.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Research Centers</a>
                <a href="<?php echo getBaseUrl(); ?>research/publications.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Publications</a>
                <a href="<?php echo getBaseUrl(); ?>research/patents.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Patents</a>
                <a href="<?php echo getBaseUrl(); ?>research/database.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Research Database</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'funding' ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd w-6 text-center" aria-hidden="true"></i>
                <span>Funding</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>funding/hec-grants.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">HEC Grants</a>
                <a href="<?php echo getBaseUrl(); ?>funding/psf-grants.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">PSF Grants</a>
                <a href="<?php echo getBaseUrl(); ?>funding/international.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">International Grants</a>
                <a href="<?php echo getBaseUrl(); ?>funding/industry.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Industry Funding</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'innovation' ? 'active' : ''; ?>">
                <i class="fas fa-lightbulb w-6 text-center" aria-hidden="true"></i>
                <span>Innovation</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>innovation/technology-transfer.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Technology Transfer</a>
                <a href="<?php echo getBaseUrl(); ?>innovation/commercialization.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Commercialization</a>
                <a href="<?php echo getBaseUrl(); ?>innovation/ip-management.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Intellectual Property</a>
                <a href="<?php echo getBaseUrl(); ?>innovation/startups.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Startups & Incubation</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'policies' ? 'active' : ''; ?>">
                <i class="fas fa-file-contract w-6 text-center" aria-hidden="true"></i>
                <span>Policies</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>policies/research-policy.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Research Policy</a>
                <a href="<?php echo getBaseUrl(); ?>policies/ethics-policy.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Ethics Policy</a>
                <a href="<?php echo getBaseUrl(); ?>policies/financial-policy.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Financial Policy</a>
                <a href="<?php echo getBaseUrl(); ?>policies/ipr-policy.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">IPR Policy</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'events' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt w-6 text-center" aria-hidden="true"></i>
                <span>Events</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>events/workshops.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Workshops</a>
                <a href="<?php echo getBaseUrl(); ?>events/seminars.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Seminars</a>
                <a href="<?php echo getBaseUrl(); ?>events/conferences.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Conferences</a>
                <a href="<?php echo getBaseUrl(); ?>events/announcements.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Announcements</a>
            </div>
        </div>

        <div class="mobile-dropdown">
            <button class="mobile-nav-link w-full text-left focus-visible <?php echo $current_dir == 'resources' ? 'active' : ''; ?>">
                <i class="fas fa-tools w-6 text-center" aria-hidden="true"></i>
                <span>Resources</span>
                <i class="fas fa-chevron-down ml-auto transition-transform" aria-hidden="true"></i>
            </button>
            <div class="mobile-dropdown-content pl-8 hidden">
                <a href="<?php echo getBaseUrl(); ?>resources/proposal-toolkit.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Proposal Writing</a>
                <a href="<?php echo getBaseUrl(); ?>resources/guidelines.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Guidelines</a>
                <a href="<?php echo getBaseUrl(); ?>resources/downloads.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Forms & Templates</a>
                <a href="<?php echo getBaseUrl(); ?>resources/links.php" class="block py-2 text-gray-600 hover:text-primary-700 transition focus-visible">Useful Links</a>
            </div>
        </div>

        <a href="<?php echo getBaseUrl(); ?>contact.php" class="mobile-nav-link focus-visible <?php echo $current_page == 'contact' ? 'active' : ''; ?>">
            <i class="fas fa-envelope w-6 text-center" aria-hidden="true"></i>
            <span>Contact</span>
        </a>
    </div>
</div>
