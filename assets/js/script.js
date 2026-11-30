const $=(s,root=document)=>root.querySelector(s), $$=(s,root=document)=>[...root.querySelectorAll(s)];
const menuToggle=$("#menuToggle"),navLinks=$("#navLinks");
menuToggle.addEventListener("click",()=>{const open=navLinks.classList.toggle("open");menuToggle.setAttribute("aria-expanded",open)});
$$(".nav-link").forEach(link=>link.addEventListener("click",()=>{navLinks.classList.remove("open");menuToggle.setAttribute("aria-expanded","false")}));
const themeToggle=$("#themeToggle"),themeIcon=$("#themeIcon");
themeToggle.addEventListener("click",()=>{document.body.classList.toggle("light");const light=document.body.classList.contains("light");themeIcon.textContent=light?"☾":"☼";localStorage.setItem("yolin-theme",light?"light":"dark")});
if(localStorage.getItem("yolin-theme")==="light"){document.body.classList.add("light");themeIcon.textContent="☾"}
$("#year").textContent=new Date().getFullYear();
const progress=$("#scrollProgress");
const onScroll=()=>{const max=document.documentElement.scrollHeight-innerHeight;progress.style.width=(max>0?scrollY/max*100:0)+"%"};
addEventListener("scroll",onScroll,{passive:true});onScroll();
const revealObserver=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add("visible");revealObserver.unobserve(e.target)}}),{threshold:.12});
$$(".reveal").forEach(el=>revealObserver.observe(el));
const sections=$$("main section[id]"),navItems=$$(".nav-link");
const sectionObserver=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)navItems.forEach(a=>a.classList.toggle("active",a.getAttribute("href")==="#"+e.target.id))}),{rootMargin:"-35% 0px -55% 0px"});
sections.forEach(s=>sectionObserver.observe(s));
$$(".filter-btn").forEach(btn=>btn.addEventListener("click",()=>{$$(".filter-btn").forEach(b=>b.classList.remove("active"));btn.classList.add("active");const filter=btn.dataset.filter;$$(".project-card").forEach(card=>card.classList.toggle("hide",filter!=="all"&&card.dataset.category!==filter))}));
const lightbox=$("#lightbox"),lightboxImage=$("#lightboxImage");
$$(".gallery-item").forEach(item=>item.addEventListener("click",()=>{lightboxImage.src=item.dataset.image;lightboxImage.alt=item.querySelector("img").alt;$("#lightboxCaption").textContent=item.dataset.caption;lightbox.classList.add("open");lightbox.setAttribute("aria-hidden","false")}));
function closeLightbox(){lightbox.classList.remove("open");lightbox.setAttribute("aria-hidden","true");lightboxImage.src=""}
$("#lightboxClose").addEventListener("click",closeLightbox);lightbox.addEventListener("click",e=>{if(e.target===lightbox)closeLightbox()});
const modal=$("#projectModal");
$$(".project-open").forEach(btn=>btn.addEventListener("click",()=>{$("#modalTitle").textContent=btn.dataset.title;$("#modalDescription").textContent=btn.dataset.description;modal.classList.add("open");modal.setAttribute("aria-hidden","false")}));
function closeModal(){modal.classList.remove("open");modal.setAttribute("aria-hidden","true")}
$("#modalClose").addEventListener("click",closeModal);modal.addEventListener("click",e=>{if(e.target===modal)closeModal()});
addEventListener("keydown",e=>{if(e.key==="Escape"){closeLightbox();closeModal()}});
// Envío del formulario al backend PHP. La base de datos guarda cada contacto.
$("#contactForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const form = e.currentTarget;
  if (!form.reportValidity()) return;
  const button = form.querySelector('button[type="submit"]');
  const feedback = $("#formFeedback");
  const originalButton = button.innerHTML;
  button.disabled = true;
  button.innerHTML = "Enviando…";
  feedback.textContent = "Guardando tu mensaje…";
  try {
    const response = await fetch("guardar_contacto.php", {
      method: "POST",
      body: new FormData(form),
      headers: { "Accept": "application/json" }
    });
    const result = await response.json().catch(() => ({success:false, message:'Respuesta no válida del servidor. Comprueba que estás usando Apache y PHP.'}));
    if (!response.ok || !result.success) {
      throw new Error(result.message || "No se pudo guardar el mensaje.");
    }
    feedback.textContent = result.message || "¡Mensaje enviado correctamente! Gracias por contactar.";
    form.reset();
  } catch (error) {
    feedback.textContent = error.message || "No se pudo enviar. Comprueba que abriste el sitio desde http://localhost/ y que Apache y MySQL están encendidos.";
  } finally {
    button.disabled = false;
    button.innerHTML = originalButton;
  }
});

