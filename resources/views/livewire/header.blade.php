<div>
    <header class="fixed top-0 left-0 right-0 z-50 py-2 md:py-3 bg-gray-50/95 backdrop-blur-sm transition-transform duration-300" id="header">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex-shrink-0">
                    <a href="/" wire:navigate.hover title="TechStop - Web Development & IT Services" class="flex rounded outline-none focus:ring-1 focus:ring-gray-900 focus:ring-offset-2">
                        <img class="mt-1 w-auto h-11 sidebar-logo" src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/ts-logo-rm.png" alt="TechStop" loading="eager" width="110" height="44" decoding="sync" fetchpriority="high" />
                    </a>
                </div>

                <div class="flex lg:hidden">
                    <button id="headerHamburger" class="group flex h-12 w-12 cursor-pointer items-center justify-center rounded-2xl bg-gray-50 p-2 hover:bg-gray-100 transition-colors duration-200" onclick="HeaderController.toggleMobileMenu(event)" aria-label="Toggle mobile menu" aria-expanded="false">
                        <div class="space-y-1.5">
                            <span class="header-hamburger-line block h-0.5 w-6 origin-center rounded-full bg-gray-600 transition-transform ease-in-out duration-300"></span>
                            <span class="header-hamburger-line block h-0.5 w-5 origin-center rounded-full bg-gray-700 transition-transform ease-in-out duration-300"></span>
                        </div>
                    </button>
                </div>

                <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-center">
                    <div class="flex items-center space-x-12">
                        <a href="/" wire:navigate title="TechStop - Web Development & IT Services" class="relative text-base font-medium text-gray-900 transition-all duration-200 rounded focus:outline-none font-pj hover:text-opacity-50 focus:ring-1 focus:ring-gray-900 focus:ring-offset-2 group"> 
                            Home 
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 transition-all duration-300 group-hover:w-full" style="background-color: #156373;"></span>
                        </a>

                        <a href="/services" wire:navigate title="TechStop Services - Web Development, Cloud Solutions, IT Consulting" class="relative text-base font-medium text-gray-900 transition-all duration-200 rounded focus:outline-none font-pj hover:text-opacity-50 focus:ring-1 focus:ring-gray-900 focus:ring-offset-2 group"> 
                            Services 
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 transition-all duration-300 group-hover:w-full" style="background-color: #156373;"></span>
                        </a>

                        <a href="/about" wire:navigate title="About TechStop - Technology Solutions Company" class="relative text-base font-medium text-gray-900 transition-all duration-200 rounded focus:outline-none font-pj hover:text-opacity-50 focus:ring-1 focus:ring-gray-900 focus:ring-offset-2 group"> 
                            About 
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 transition-all duration-300 group-hover:w-full" style="background-color: #156373;"></span>
                        </a>

                        <a href="/blog" wire:navigate title="TechStop Blog - Technology Insights & Tutorials" class="relative text-base font-medium text-gray-900 transition-all duration-200 rounded focus:outline-none font-pj hover:text-opacity-50 focus:ring-1 focus:ring-gray-900 focus:ring-offset-2 group"> 
                            Blog 
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 transition-all duration-300 group-hover:w-full" style="background-color: #156373;"></span>
                        </a>

                        <a href="/contact" wire:navigate title="Contact TechStop - Get Free Consultation" class="relative text-base font-medium text-gray-900 transition-all duration-200 rounded focus:outline-none font-pj hover:text-opacity-50 focus:ring-1 focus:ring-gray-900 focus:ring-offset-2 group"> 
                            Contact 
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 transition-all duration-300 group-hover:w-full" style="background-color: #156373;"></span>
                        </a>
                    </div>
                </div>
                
                <div class="hidden lg:flex">
                    <a href="{{ route('contact') }}" wire:navigate title="Get Free Technology Consultation from TechStop" class="inline-flex items-center px-4 py-2 text-sm font-medium transition-all duration-200 bg-transparent rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 hover:opacity-90" style="color: #156373; border: 1px solid #156373;" onmouseover="this.style.backgroundColor='#156373'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#156373';" role="button">Free Consultation</a>
                </div>
            </div>
        </div>
    </header>

    <style>
    .header-hamburger-active .header-hamburger-line:nth-child(1) { transform: translateY(4px) rotate(45deg); width: 1.5rem; }
    .header-hamburger-active .header-hamburger-line:nth-child(2) { transform: translateY(-4px) rotate(-45deg); width: 1.5rem; }
    </style>

    @script
    <script>
        (() => {
            let headerInitialized = false;
            
            window.HeaderController = {
                elements: {},
                lastScrollY: 0,
                
                init() {
                    if (headerInitialized) return;
                    headerInitialized = true;
                    
                    this.cacheElements();
                    this.bindScrollEvents();
                },
                
                cacheElements() {
                    this.elements = {
                        header: document.getElementById('header'),
                        hamburger: document.getElementById('headerHamburger')
                    };
                },
                
                bindScrollEvents() {
                    window.addEventListener('scroll', () => {
                        const currentScrollY = window.scrollY;
                        const { header } = this.elements;
                        
                        if (!header) return;
                        
                        if (currentScrollY > this.lastScrollY && currentScrollY > 100) {
                            header.style.transform = 'translateY(-100%)';
                        } else {
                            header.style.transform = 'translateY(0)';
                        }
                        
                        this.lastScrollY = currentScrollY;
                    });
                },
                
                toggleMobileMenu(e) {
                    if (e) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    
                    const { hamburger } = this.elements;
                    
                    if (!hamburger) return;
                    
                    // Toggle hamburger animation
                    hamburger.classList.toggle('header-hamburger-active');
                    
                    // Communicate with sidebar
                    if (window.SidebarController) {
                        if (hamburger.classList.contains('header-hamburger-active')) {
                            window.SidebarController.openSidebar();
                        } else {
                            window.SidebarController.closeSidebar();
                        }
                    }
                }
            };
            
            const initHeader = () => window.HeaderController.init();
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initHeader);
            } else {
                initHeader();
            }
            
            document.addEventListener('livewire:navigated', initHeader);
        })();
    </script>
    @endscript
</div>