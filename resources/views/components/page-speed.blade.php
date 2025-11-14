<!-- Critical CSS inlined for above-the-fold content -->
<style>
body{font-family:system-ui,-apple-system,sans-serif;margin:0;padding:0;font-display:swap}
.hero{background:#f9fafb;min-height:60vh}
.btn-primary{background:#156373;color:white;padding:12px 32px;border-radius:8px;text-decoration:none;display:inline-block;font-weight:600}
.text-primary{color:#156373}
.container{max-width:1280px;margin:0 auto;padding:0 16px}
.scroll-animate{opacity:0;transform:translateY(30px);transition:opacity 0.6s cubic-bezier(0.25,0.46,0.45,0.94),transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94)}
.scroll-animate.animate{opacity:1;transform:translateY(0)}
.tech-card{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);cursor:pointer;will-change:transform}
.tech-card:hover{transform:translateY(-4px) scale(1.02)}
.tech-card:hover .tech-shadow{transform:translate(3px,3px);opacity:0.8}
.tech-shadow{transition:all 0.25s cubic-bezier(0.4,0,0.2,1)}
.stats-card{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.stats-card:hover{transform:translateY(-2px) scale(1.05)}
.feature-card{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.feature-card:hover{transform:translateY(-3px)}
.feature-card:hover .feature-icon{transform:scale(1.1) rotate(5deg)}
.cta-card{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.cta-card:hover{transform:translateY(-5px);box-shadow:0 25px 50px -12px rgba(0,0,0,0.25)}
.cta-btn{transition:all 0.2s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.cta-btn:hover{transform:translateY(-1px) scale(1.05)}
.form-field{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.form-field:hover{transform:translateY(-1px)}
.form-field:focus-within{transform:translateY(-2px);box-shadow:0 10px 25px -5px rgba(21,99,115,0.1)}
.contact-form{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.contact-form:hover{transform:translateY(-3px);box-shadow:0 20px 40px -10px rgba(0,0,0,0.1)}
.service-card{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.service-card:hover{transform:translateY(-8px);box-shadow:0 25px 50px -12px rgba(0,0,0,0.15)}
.service-card:hover .service-icon{transform:scale(1.1) rotate(5deg)}
.service-icon{transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
.process-step{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.process-step:hover{transform:translateY(-3px) scale(1.05)}
.process-step:hover .step-number{transform:scale(1.2)}
.about-card{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.about-card:hover{transform:translateY(-5px);box-shadow:0 20px 40px -10px rgba(0,0,0,0.1)}
.value-card{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.value-card:hover{transform:translateY(-3px);box-shadow:0 15px 30px -5px rgba(0,0,0,0.1)}
.value-card:hover .value-icon{transform:scale(1.1) rotate(5deg)}
.value-icon{transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
.metric-card{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.metric-card:hover{transform:translateY(-4px) scale(1.02);box-shadow:0 15px 30px -5px rgba(21,99,115,0.15)}
.blog-card{transition:all 0.3s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.blog-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -10px rgba(0,0,0,0.15)}
.blog-card:hover .blog-image{transform:scale(1.05)}
.blog-image{transition:transform 0.3s cubic-bezier(0.4,0,0.2,1)}
.sidebar-card{transition:all 0.25s cubic-bezier(0.4,0,0.2,1);will-change:transform}
.sidebar-card:hover{transform:translateY(-2px);box-shadow:0 10px 20px -5px rgba(0,0,0,0.1)}
.article-content{transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
.tag-link{transition:all 0.2s cubic-bezier(0.4,0,0.2,1)}
.tag-link:hover{transform:translateY(-1px)}
</style>

<!-- Preload critical resources -->
<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="preconnect" href="https://d3jlee53a2unt8.cloudfront.net">
<link rel="preload" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/ts-logo-rm.png" as="image">

<!-- Non-blocking font loading -->
<script>
(function() {
  const link = document.createElement('link');
  link.rel = 'stylesheet';
  link.href = 'https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap';
  link.media = 'print';
  link.onload = function() { this.media = 'all'; };
  document.head.appendChild(link);
})();
</script>
<noscript><link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap"></noscript>