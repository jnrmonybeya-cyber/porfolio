
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];

/* ── CURSEUR PERSONNALISÉ ── */
const cur=$("#cursor"),ring=$("#cursor-ring");
let rx=innerWidth/2,ry=innerHeight/2;
addEventListener("pointermove",e=>{
  const x=e.clientX,y=e.clientY;
  cur.style.left=x+"px";cur.style.top=y+"px";
  /* le ring suit avec un léger décalage (lerp en RAF) */
  document.body.style.setProperty("--mx",x+"px");
  document.body.style.setProperty("--my",y+"px");
  const m=$("#me");if(m){const r=m.getBoundingClientRect();
    m.style.transform=`translate(${(x/innerWidth-.5)*-12}px,${(y/innerHeight-.5)*-12}px)`}
});
(function lerpRing(){requestAnimationFrame(lerpRing);
  rx+=(parseFloat(cur.style.left||0)-rx)*.14;
  ry+=(parseFloat(cur.style.top||0)-ry)*.14;
  ring.style.left=rx+"px";ring.style.top=ry+"px";
})();
document.addEventListener("mouseleave",()=>{cur.style.opacity="0";ring.style.opacity="0"});
document.addEventListener("mouseenter",()=>{cur.style.opacity="1";ring.style.opacity="1"});

let en=false;
$$("[data-en]").forEach(e=>e.dataset.fr=e.innerHTML);
const words=window.WORDS;
let wi=0,ci=0,del=false;
(function type(){const w=words[en?"en":"fr"][wi%words[en?"en":"fr"].length];ci+=del?-1:1;$("#typed").textContent=w.slice(0,ci);
let t=del?35:80;if(!del&&ci>=w.length){del=true;t=1400}else if(del&&ci<=0){del=false;wi++;t=300}setTimeout(type,t)})();
$("#lang").onclick=()=>{en=!en;document.documentElement.lang=en?"en":"fr";$("#lang").textContent=en?"FR":"EN";
$$("[data-en]").forEach(e=>e.innerHTML=en?e.dataset.en:e.dataset.fr);wi=0;ci=0;del=false};

/* ── HAMBURGER MOBILE ── */
const burger=$("#burger"),drawer=$("#nav-drawer");
burger.onclick=()=>{
  const open=burger.classList.toggle("open");
  burger.setAttribute("aria-expanded",open);
  drawer.classList.toggle("open",open);
};
drawer.querySelectorAll("a").forEach(a=>a.addEventListener("click",()=>{
  burger.classList.remove("open");burger.setAttribute("aria-expanded","false");
  drawer.classList.remove("open");
}));

/* ── MARQUEE LOGOS ── */
const TECHS=[
  {l:"PHP",      c:"#777BB4", s:`<svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.286.164H5.37l-.39 2h-1.24l1.166-6h2.675c.874 0 1.536.2 1.985.6.45.4.614 1.003.491 1.81-.072.464-.221.858-.448 1.183-.221.316-.49.555-.807.714zm4.159.126l.365-1.836c.085-.41.051-.703-.101-.878-.152-.176-.448-.264-.89-.264H11.1l-.509 2.978H9.37l1.167-6h1.219l-.321 1.665h1.249c.779 0 1.345.158 1.698.474s.47.809.351 1.48l-.38 1.904h-1.254zm4.212.773l.519-2.648h-.945c-.524 0-.872.097-1.047.29-.174.193-.216.525-.123.995.094.49.277.839.549 1.049.272.209.686.314 1.242.314h.839zm.455-3.668c.374.186.639.479.793.878l.306-1.577h1.22l-1.167 6h-1.22l.117-.6c-.29.253-.605.441-.944.561-.336.116-.713.175-1.132.175-.672 0-1.206-.201-1.603-.603-.397-.402-.54-.949-.427-1.641.113-.695.42-1.249.919-1.661.5-.413 1.136-.619 1.91-.619.498 0 .904.096 1.229.287z" fill="currentColor"/></svg>`},