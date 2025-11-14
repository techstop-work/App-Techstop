<div>
    <div id="sidebarBackdrop" class="hidden fixed inset-0 backdrop-blur-sm z-45 lg:hidden" onclick="SidebarController.closeSidebar()" style="backdrop-filter: blur(4px);"></div>
    
    <div id="mobileSidebar" class="hidden lg:hidden fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out" style="z-index: 9999;">
        <div class="p-6">
            <div class="flex items-center justify-between mb-8">
                <a href="/" wire:navigate.hover>
                    <img class="w-auto h-10 sidebar-logo" src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/ts-logo-rm.png" alt="TechStop - Web Development, Cloud Solutions & IT Consulting" loading="eager" width="120" height="40" decoding="async" />
                </a>
                <button onclick="SidebarController.closeSidebar()" class="p-2 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <nav class="space-y-1">
                <a href="/" wire:navigate class="flex items-center px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Home
                </a>
                <a href="/services" wire:navigate class="flex items-center px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Services
                </a>
                <a href="/about" wire:navigate class="flex items-center px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    About
                </a>
                <a href="/blog" wire:navigate class="flex items-center px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                    Blog
                </a>
                <a href="/contact" wire:navigate class="flex items-center px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact
                </a>
            </nav>
            
            <div class="mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center justify-center w-full px-8 py-3 text-base font-semibold text-white rounded-lg transition-all duration-200 hover:opacity-90 mb-4" style="background-color: #156373;">
                    Free Consultation
                </a>
                <div class="flex justify-center space-x-6 text-sm text-gray-500">
                    <a href="{{ route('privacy-policy') }}" wire:navigate class="hover:text-gray-700 transition-colors">Privacy Policy</a>
                    <a href="{{ route('terms-conditions') }}" wire:navigate class="hover:text-gray-700 transition-colors">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        (() => {
            let sidebarInitialized = false;
            
            window.SidebarController = {
                elements: {},
                
                init() {
                    if (sidebarInitialized) return;
                    sidebarInitialized = true;
                    
                    this.cacheElements();
                    this.bindEvents();
                },
                
                cacheElements() {
                    this.elements = {
                        sidebar: document.getElementById('mobileSidebar'),
                        backdrop: document.getElementById('sidebarBackdrop')
                    };
                },
                
                openSidebar() {
                    const { sidebar, backdrop } = this.elements;
                    
                    if (!sidebar || !backdrop) return;
                    
                    const header = document.getElementById('header');
                    if (header) header.style.filter = 'blur(2px)';
                    
                    sidebar.classList.remove('hidden');
                    backdrop.classList.remove('hidden');
                    setTimeout(() => sidebar.classList.remove('translate-x-full'), 10);
                },
                
                closeSidebar() {
                    const { sidebar, backdrop } = this.elements;
                    
                    if (!sidebar || !backdrop) return;
                    
                    const header = document.getElementById('header');
                    if (header) header.style.filter = 'none';
                    
                    sidebar.classList.add('translate-x-full');
                    
                    // Reset header hamburger state
                    if (window.HeaderController && window.HeaderController.elements.hamburger) {
                        window.HeaderController.elements.hamburger.classList.remove('header-hamburger-active');
                    }
                    
                    setTimeout(() => {
                        sidebar.classList.add('hidden');
                        backdrop.classList.add('hidden');
                    }, 300);
                },
                
                bindEvents() {
                    window.addEventListener('scroll', () => {
                        if (this.elements.sidebar && !this.elements.sidebar.classList.contains('hidden')) {
                            this.closeSidebar();
                        }
                    });
                    
                    document.addEventListener('livewire:navigate', () => this.closeSidebar());
                    
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            this.closeSidebar();
                        }
                    });
                }
            };
            
            const initSidebar = () => window.SidebarController.init();
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSidebar);
            } else {
                initSidebar();
            }
            
            document.addEventListener('livewire:navigated', initSidebar);
        })();
    </script>
    @endscript
</div>