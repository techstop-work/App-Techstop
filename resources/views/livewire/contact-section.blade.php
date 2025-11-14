<section id="contact-form" class="py-16 bg-white">
    <style>
    input:focus, select:focus, textarea:focus {
        outline: none !important;
        border-color: transparent !important;
        box-shadow: 0 0 0 2px #156373 !important;
    }
    </style>
    
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 mb-6 rounded-full" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold leading-tight sm:text-4xl font-pj" style="color: #071013;">
                    Get In <span style="color: #156373;">Touch</span>
                </h2>
                <p class="mt-4 text-base leading-7 text-gray-600">Ready to start your project? Fill out the form below for a prompt response.</p>
            </div>
            
            @if(!$isSubmitted)
            <div class="bg-gray-50 rounded-2xl p-8 contact-form">
                <form wire:submit="submit" class="space-y-6">
                    <div class="form-field">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="name" wire:model="name" autocomplete="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors" placeholder="John Doe">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-field">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" id="email" wire:model="email" autocomplete="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors" placeholder="john@example.com">
                            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-field">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" wire:model="phone" autocomplete="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors" placeholder="+1 (555) 123-4567">
                            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-field">
                            <label for="company" class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                            <input type="text" id="company" wire:model="company" autocomplete="organization" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors" placeholder="Your Company">
                            @error('company') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-field">
                            <label for="service" class="block text-sm font-medium text-gray-700 mb-2">Service Interested In *</label>
                            <select id="service" wire:model="service" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors">
                                <option value="">Select a service</option>
                                <option value="web-development">Web Development</option>
                                <option value="virtual-assistance">Virtual Assistance</option>
                                <option value="cloud-solutions">Cloud Solutions</option>
                                <option value="it-consulting">IT Consulting</option>
                                <option value="data-management">Data Management</option>
                                <option value="other">Other</option>
                            </select>
                            @error('service') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="form-field">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Project Details *</label>
                        <textarea id="message" wire:model="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-900 focus:border-transparent transition-colors resize-none" placeholder="Describe your project, goals, timeline, and any specific requirements..."></textarea>
                        @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" 
                                wire:loading.attr="disabled" 
                                class="inline-flex items-center px-8 py-3 text-base font-semibold text-white rounded-lg cta-btn" 
                                style="background-color: #156373;" 
                                onmouseover="this.style.backgroundColor='#0d4f5c'" 
                                onmouseout="this.style.backgroundColor='#156373'">
                            <svg wire:loading.remove class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            <svg wire:loading class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove>Send Message</span>
                            <span wire:loading>Sending...</span>
                        </button>
                    </div>
                </form>
            </div>
            @else
            <div class="bg-gray-50 rounded-2xl p-8 text-center">
                <div class="mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-green-100">
                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Message Sent Successfully!</h3>
                    <p class="text-gray-600 mb-6">Thanks for getting in touch! A representative will contact you within 24 hours.</p>
                </div>
                <button wire:click="sendAnother" 
                        class="inline-flex items-center px-6 py-3 text-base font-semibold text-white rounded-lg" 
                        style="background-color: #156373;" 
                        onmouseover="this.style.backgroundColor='#0d4f5c'" 
                        onmouseout="this.style.backgroundColor='#156373'">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    Send Another Message
                </button>
            </div>
            @endif
        </div>
    </div>
</section>