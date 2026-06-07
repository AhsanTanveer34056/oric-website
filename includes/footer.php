<?php
// Get recent news/announcements for footer
$recent_news = getRecentNews(3);
?>
    <!-- Footer -->
    <footer class="bg-primary-900 text-white py-12 relative" aria-label="Footer">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10 pointer-events-none" 
             style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Logo & About -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <!-- Footer Logo -->
                    <div class="mb-5">
                        <a href="<?php echo getBaseUrl(); ?>index.php" aria-label="UAF ORIC Home"
                           class="inline-block bg-white rounded-xl p-2">
                            <picture>
                                <source srcset="<?php echo getBaseUrl(); ?>assets/images/LOGOS/footer-logo.webp" type="image/webp">
                                <img src="<?php echo getBaseUrl(); ?>assets/images/LOGOS/footer-logo.png"
                                     alt="UAF ORIC – Office of Research, Innovation & Commercialization"
                                     width="800" height="260"
                                     class="h-14 w-auto"
                                     style="filter: brightness(1.07);"
                                     loading="lazy">
                            </picture>
                        </a>
                    </div>
                    
                    <p class="text-primary-200 text-sm leading-relaxed mb-4">
                        Driving research excellence, innovation, and commercialization to transform agricultural 
                        education and contribute to national development through cutting-edge research.
                    </p>
                    
                    <!-- Social Icons -->
                    <div class="flex space-x-3">
                        <a href="https://facebook.com/uaf.official" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-10 h-10 rounded-full flex items-center justify-center bg-primary-800 hover:bg-blue-600 transition-all duration-300 focus-visible hover:scale-110 hover:shadow-lg hover:shadow-blue-500/30"
                           aria-label="UAF on Facebook">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="https://twitter.com/uaf_official" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-10 h-10 rounded-full flex items-center justify-center bg-primary-800 hover:bg-sky-500 transition-all duration-300 focus-visible hover:scale-110 hover:shadow-lg hover:shadow-sky-500/30"
                           aria-label="UAF on Twitter">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="https://linkedin.com/school/uaf" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-10 h-10 rounded-full flex items-center justify-center bg-primary-800 hover:bg-blue-700 transition-all duration-300 focus-visible hover:scale-110 hover:shadow-lg hover:shadow-blue-700/30"
                           aria-label="UAF on LinkedIn">
                            <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                        <a href="https://youtube.com/uaf" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-10 h-10 rounded-full flex items-center justify-center bg-primary-800 hover:bg-red-600 transition-all duration-300 focus-visible hover:scale-110 hover:shadow-lg hover:shadow-red-500/30"
                           aria-label="UAF on YouTube">
                            <i class="fab fa-youtube" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-lg font-bold mb-4 font-poppins">Quick Links</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>research/projects.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Research Portal</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>funding/hec-grants.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Funding Opportunities</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>policies/research-policy.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Policies & Guidelines</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>events/workshops.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Events Calendar</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>research/success-stories.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Success Stories</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>contact.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Contact Directory</a>
                        </li>
                    </ul>
                </div>

                <!-- Column 3: Resources -->
                <div data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-lg font-bold mb-4 font-poppins">Resources</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>resources/proposal-toolkit.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Proposal Toolkit</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>policies/ethics-policy.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Ethics Committee</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>innovation/ip-management.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">IP Management</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>research/publications.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Publications Database</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>resources/downloads.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Forms & Templates</a>
                        </li>
                        <li>
                            <a href="<?php echo getBaseUrl(); ?>resources/links.php" class="text-primary-200 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1 -ml-2 text-sm">Useful Links</a>
                        </li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-lg font-bold mb-4 font-poppins">Stay Updated</h3>
                    <p class="text-primary-200 mb-4 text-sm leading-relaxed">
                        Subscribe to our newsletter for the latest research opportunities, events, and announcements.
                    </p>
                    
                    <form class="space-y-3" id="newsletter-form" action="<?php echo getBaseUrl(); ?>subscribe.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="flex">
                            <input type="email" 
                                   name="email"
                                   placeholder="Enter your email" 
                                   required
                                   class="flex-1 px-4 py-3 rounded-l-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:border-accent-500 transition-colors text-sm">
                            <button type="submit"
                                    class="bg-accent-500 text-primary-900 px-4 rounded-r-lg hover:bg-accent-400 transition-all duration-300 focus-visible font-semibold flex items-center gap-2 whitespace-nowrap"
                                    aria-label="Subscribe to newsletter">
                                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                <span class="hidden sm:inline text-sm">Subscribe</span>
                            </button>
                        </div>
                        <p class="text-xs text-primary-200/70">
                            <i class="fas fa-lock mr-1" aria-hidden="true"></i>
                            We respect your privacy. Unsubscribe anytime.
                        </p>
                    </form>
                    
                    <!-- Contact Info Mini -->
                    <div class="mt-6 pt-6 border-t border-white/10">
                        <div class="flex items-center text-sm text-primary-200 mb-2">
                            <i class="fas fa-envelope mr-3 text-accent-500" aria-hidden="true"></i>
                            <span>oric@uaf.edu.pk</span>
                        </div>
                        <div class="flex items-center text-sm text-primary-200">
                            <i class="fas fa-phone mr-3 text-accent-500" aria-hidden="true"></i>
                            <span>+92 41 920 0161</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/10 pt-8 mt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-primary-300 text-sm text-center md:text-left">
                        &copy; <?php echo date('Y'); ?> University of Agriculture, Faisalabad. All rights reserved.
                    </p>
                    <div class="flex space-x-6 text-sm">
                        <a href="<?php echo getBaseUrl(); ?>privacy-policy.php" class="text-primary-300 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1">Privacy Policy</a>
                        <a href="<?php echo getBaseUrl(); ?>terms-of-service.php" class="text-primary-300 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1">Terms of Service</a>
                        <a href="<?php echo getBaseUrl(); ?>sitemap.php" class="text-primary-300 hover:text-white transition-colors duration-300 focus-visible rounded px-2 py-1">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Page Loader -->
    <div id="page-loader" aria-hidden="true"></div>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"
            integrity="sha384-wziAfh6b/qT+3LrqebF9WeK4+J5sehS6FA10J1t3a866kJ/fvU5UwofWnQyzLtwu"
            crossorigin="anonymous"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo getBaseUrl(); ?>assets/js/main.js?v=4"></script>
    
    <?php if (!empty($extra_js)) echo $extra_js; ?>

    <!-- Back to Top -->
    <button id="back-to-top" aria-label="Back to top" title="Back to top">
        <i class="fas fa-chevron-up" aria-hidden="true"></i>
    </button>

    <?php $flash = getFlashMessage(); if ($flash): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.ORIC && window.ORIC.showNotification) {
            window.ORIC.showNotification(<?php echo json_encode($flash['message']); ?>, <?php echo json_encode($flash['type']); ?>);
        }
    });
    </script>
    <?php endif; ?>
</body>
</html>
