document.addEventListener("DOMContentLoaded",function(){const c=document.getElementById("mobile-menu-btn"),i=document.getElementById("mobile-menu");c.addEventListener("click",function(){i.classList.toggle("hidden");const e=c.querySelector("svg");e.style.transform=i.classList.contains("hidden")?"rotate(0deg)":"rotate(90deg)"}),document.querySelectorAll('a[href^="#"]').forEach(e=>{e.addEventListener("click",function(t){t.preventDefault();const n=document.querySelector(this.getAttribute("href"));n&&(n.scrollIntoView({behavior:"smooth",block:"start"}),i.classList.add("hidden"))})});const d={threshold:.1,rootMargin:"0px 0px -50px 0px"},u=new IntersectionObserver(e=>{e.forEach(t=>{t.isIntersecting&&(t.target.style.opacity="1",t.target.style.transform="translateY(0)")})},d);document.querySelectorAll(".fade-in").forEach(e=>{u.observe(e)}),window.addEventListener("scroll",()=>{const e=window.pageYOffset;document.querySelectorAll(".fixed .absolute").forEach((n,o)=>{const r=.3+o*.1;n.style.transform=`translate(${n.style.left||"0"}, ${n.style.top||"0"}) translateY(${e*r}px)`})});const s=document.querySelector(".animate-float h2");if(s){const e=s.innerHTML;s.innerHTML="",setTimeout(()=>{s.innerHTML=e},500)}document.querySelectorAll(".feature-card").forEach(e=>{e.addEventListener("mouseenter",function(){this.style.background="color-mix(in srgb, white 15%, transparent)"}),e.addEventListener("mouseleave",function(){this.style.background="color-mix(in srgb, white 10%, transparent)"})}),document.querySelectorAll("button").forEach(e=>{e.addEventListener("click",function(t){const n=document.createElement("span"),o=this.getBoundingClientRect(),r=Math.max(o.width,o.height),p=t.clientX-o.left-r/2,h=t.clientY-o.top-r/2;n.style.cssText=`
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        left: ${p}px;
                        top: ${h}px;
                        width: ${r}px;
                        height: ${r}px;
                    `,this.style.position="relative",this.style.overflow="hidden",this.appendChild(n),setTimeout(()=>{n.remove()},600)})});const l=document.createElement("style");if(l.textContent=`
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                .nav-link {
                    position: relative;
                    overflow: hidden;
                }
                
                .nav-link::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: -100%;
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                    transition: left 0.5s;
                }
                
                .nav-link:hover::before {
                    left: 100%;
                }
            `,document.head.appendChild(l),window.addEventListener("scroll",()=>{const e=document.querySelector("header");window.scrollY>100?(e.style.background="color-mix(in srgb, white 20%, transparent)",e.style.backdropFilter="blur(20px)"):(e.style.background="color-mix(in srgb, white 10%, transparent)",e.style.backdropFilter="blur(16px)")}),"IntersectionObserver"in window){const e=new IntersectionObserver((t,n)=>{t.forEach(o=>{if(o.isIntersecting){const r=o.target;r.src=r.dataset.src,r.classList.remove("lazy"),e.unobserve(r)}})});document.querySelectorAll("img[data-src]").forEach(t=>{e.observe(t)})}let a=!1;function m(){a=!1}function f(){a||(requestAnimationFrame(m),a=!0)}if(window.addEventListener("scroll",f),document.addEventListener("keydown",function(e){if(e.key==="Escape"&&i.classList.add("hidden"),e.key==="Tab"){const t=document.querySelectorAll("a, button, input, textarea, select"),n=t[0],o=t[t.length-1];e.shiftKey&&document.activeElement===n?(e.preventDefault(),o.focus()):!e.shiftKey&&document.activeElement===o&&(e.preventDefault(),n.focus())}}),window.matchMedia("(prefers-reduced-motion: reduce)").matches){const e=document.createElement("style");e.textContent=`
                    *, *::before, *::after {
                        animation-duration: 0.01ms !important;
                        animation-iteration-count: 1 !important;
                        transition-duration: 0.01ms !important;
                    }
                `,document.head.appendChild(e)}console.log("ModernApp initialized with Tailwind CSS 4 🚀")});
