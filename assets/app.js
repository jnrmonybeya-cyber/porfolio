
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
let en=false;
$$("[data-en]").forEach(e=>e.dataset.fr=e.innerHTML);
const words=window.WORDS;
let wi=0,ci=0,del=false;
(function type(){const w=words[en?"en":"fr"][wi%words[en?"en":"fr"].length];ci+=del?-1:1;$("#typed").textContent=w.slice(0,ci);
let t=del?35:80;if(!del&&ci>=w.length){del=true;t=1400}else if(del&&ci<=0){del=false;wi++;t=300}setTimeout(type,t)})();
$("#lang").onclick=()=>{en=!en;document.documentElement.lang=en?"en":"fr";$("#lang").textContent=en?"FR":"EN";
$$("[data-en]").forEach(e=>e.innerHTML=en?e.dataset.en:e.dataset.fr);wi=0;ci=0;del=false};
$("#mq").innerHTML=[..."x".repeat(2)].map(()=>["PHP","Laravel","JavaScript","MySQL","Java","Python","HTML","CSS","Git","Linux"].map((t,i,a)=>`<span>${t}</span>${i<a.length-1?'<span style="opacity:.3;font-size:18px">·</span>':''}`).join("")).join("");
addEventListener("pointermove",e=>{document.body.style.setProperty("--mx",e.clientX+"px");document.body.style.setProperty("--my",e.clientY+"px");
const m=$("#me"),r=m.getBoundingClientRect();m.style.transform=`translate(${(e.clientX/innerWidth-.5)*-12}px,${(e.clientY/innerHeight-.5)*-12}px)`});
addEventListener("scroll",()=>{$("#bar").style.width=scrollY/(document.body.scrollHeight-innerHeight)*100+"%"},{passive:true});
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}}),{threshold:.15});
$$(".rv").forEach(e=>io.observe(e));
const co=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;co.unobserve(e.target);const n=+e.target.dataset.n,s=e.target.dataset.s||"";let i=0;
const t=setInterval(()=>{i++;e.target.textContent=Math.round(n*i/30)+(i>=30?s:"");if(i>=30)clearInterval(t)},30)}),{threshold:.6});
$$("[data-n]").forEach(e=>co.observe(e));
const tr=$("#track"),cards=$$(".card"),dots=$("#dots");
cards.forEach((_,k)=>{const b=document.createElement("b");b.dataset.idx=k+1;dots.append(b)});
const step=()=>cards[0].offsetWidth+24;

/* mise à jour dots + flèches selon la position */
const upd=()=>{
  const i=Math.round(tr.scrollLeft/step());
  const cur=Math.min(i,cards.length-1);
  [...dots.children].forEach((d,k)=>d.classList.toggle("on",k===cur));
  $("#pv").classList.toggle("disabled",cur===0);
  $("#nx").classList.toggle("disabled",cur===cards.length-1);
};

/* ripple sur une flèche */
const fireBtn=btn=>{
  btn.classList.remove("fired");
  void btn.offsetWidth; // reflow pour relancer l'animation
  btn.classList.add("fired");
  setTimeout(()=>btn.classList.remove("fired"),500);
};

/* ripple sur un point */
const fireDot=dot=>{
  dot.classList.remove("pop");
  void dot.offsetWidth;
  dot.classList.add("pop");
  setTimeout(()=>dot.classList.remove("pop"),450);
};

$("#nx").onclick=()=>{fireBtn($("#nx"));tr.scrollBy({left:step(),behavior:"smooth"})};
$("#pv").onclick=()=>{fireBtn($("#pv"));tr.scrollBy({left:-step(),behavior:"smooth"})};

/* clic sur un point → aller directement à cette carte */
dots.addEventListener("click",e=>{
  const dot=e.target.closest("b");
  if(!dot)return;
  const idx=[...dots.children].indexOf(dot);
  if(idx<0)return;
  fireDot(dot);
  tr.scrollTo({left:idx*step(),behavior:"smooth"});
});

tr.addEventListener("scroll",upd,{passive:true});
upd();
let down=false,sx=0,sl=0;
tr.addEventListener("pointerdown",e=>{if(e.pointerType!=="mouse")return;down=true;sx=e.clientX;sl=tr.scrollLeft;tr.style.scrollSnapType="none";tr.style.cursor="grabbing"});
addEventListener("pointerup",()=>{if(!down)return;down=false;tr.style.scrollSnapType="";tr.style.cursor=""});
addEventListener("pointermove",e=>{if(down)tr.scrollLeft=sl-(e.clientX-sx)});
cards.forEach(c=>{c.addEventListener("pointermove",e=>{if(down||e.pointerType!=="mouse")return;const r=c.getBoundingClientRect();
c.style.transform=`perspective(800px) rotateY(${((e.clientX-r.left)/r.width-.5)*8}deg) rotateX(${-((e.clientY-r.top)/r.height-.5)*8}deg) translateY(-6px)`});
c.addEventListener("pointerleave",()=>c.style.transform="")});
