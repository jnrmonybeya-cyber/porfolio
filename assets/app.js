const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];

/* ── CURSEUR PERSONNALISÉ ── */
const cur=$("#cursor"),ring=$("#cursor-ring");
let curX=innerWidth/2,curY=innerHeight/2,ringX=curX,ringY=curY;

if(cur&&ring){
  (function lerpRing(){
    requestAnimationFrame(lerpRing);
    ringX+=(curX-ringX)*.14;
    ringY+=(curY-ringY)*.14;
    ring.style.left=ringX+"px";
    ring.style.top=ringY+"px";
  })();
  document.addEventListener("mouseleave",()=>{cur.style.opacity="0";ring.style.opacity="0"});
  document.addEventListener("mouseenter",()=>{cur.style.opacity="1";ring.style.opacity="1"});
}

/* ── LANGUE ── */
let en=false;
$$("[data-en]").forEach(e=>e.dataset.fr=e.innerHTML);
const words=window.WORDS||{fr:[""],en:[""]};
let wi=0,ci=0,del=false;
(function type(){
  const list=words[en?"en":"fr"];
  const w=list[wi%list.length];
  ci+=del?-1:1;
  const typed=$("#typed");
  if(typed) typed.textContent=w.slice(0,ci);
  let t=del?35:80;
  if(!del&&ci>=w.length){del=true;t=1400}
  else if(del&&ci<=0){del=false;wi++;t=300}
  setTimeout(type,t);
})();

const langBtn=$("#lang");
if(langBtn) langBtn.onclick=()=>{
  en=!en;
  document.documentElement.lang=en?"en":"fr";
  langBtn.textContent=en?"FR":"EN";
  $$("[data-en]").forEach(e=>e.innerHTML=en?e.dataset.en:e.dataset.fr);
  wi=0;ci=0;del=false;
};

/* ── HAMBURGER ── */
const burger=$("#burger"),drawer=$("#nav-drawer");
if(burger&&drawer){
  burger.onclick=()=>{
    const open=burger.classList.toggle("open");
    burger.setAttribute("aria-expanded",String(open));
    drawer.classList.toggle("open",open);
  };
  drawer.querySelectorAll("a").forEach(a=>a.addEventListener("click",()=>{
    burger.classList.remove("open");
    burger.setAttribute("aria-expanded","false");
    drawer.classList.remove("open");
  }));
}

/* ── MARQUEE LOGOS ── */
const TECHS=[
  {l:"PHP",c:"#777BB4",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.286.164H5.37l-.39 2h-1.24l1.166-6h2.675c.874 0 1.536.2 1.985.6.45.4.614 1.003.491 1.81-.072.464-.221.858-.448 1.183-.221.316-.49.555-.807.714zm4.159.126l.365-1.836c.085-.41.051-.703-.101-.878-.152-.176-.448-.264-.89-.264H11.1l-.509 2.978H9.37l1.167-6h1.219l-.321 1.665h1.249c.779 0 1.345.158 1.698.474s.47.809.351 1.48l-.38 1.904h-1.254zm4.212.773l.519-2.648h-.945c-.524 0-.872.097-1.047.29-.174.193-.216.525-.123.995.094.49.277.839.549 1.049.272.209.686.314 1.242.314h.839zm.455-3.668c.374.186.639.479.793.878l.306-1.577h1.22l-1.167 6h-1.22l.117-.6c-.29.253-.605.441-.944.561-.336.116-.713.175-1.132.175-.672 0-1.206-.201-1.603-.603-.397-.402-.54-.949-.427-1.641.113-.695.42-1.249.919-1.661.5-.413 1.136-.619 1.91-.619.498 0 .904.096 1.229.287z" fill="currentColor"/></svg>`},
  {l:"Laravel",c:"#FF2D20",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.642 5.43a.364.364 0 0 1 .014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 0 1-.188.326L9.93 23.949a.316.316 0 0 1-.066.027.299.299 0 0 1-.076.024.348.348 0 0 1-.152-.024.316.316 0 0 1-.066-.027L.534 18.755a.376.376 0 0 1-.189-.326V3.945c0-.033.005-.066.014-.098a.352.352 0 0 1 .028-.084.33.33 0 0 1 .05-.072c.015-.018.034-.034.056-.049L4.808.277a.374.374 0 0 1 .378 0l4.316 2.487a.38.38 0 0 1 .189.326v4.907l3.946-2.277V.602a.38.38 0 0 1 .188-.326L18.142.011a.374.374 0 0 1 .378 0l4.316 2.487c.023.015.04.03.056.049a.33.33 0 0 1 .05.072.352.352 0 0 1 .028.084zm-.732 5.029V6.198l-1.66.959-2.286 1.317v4.261zm-4.971 8.568V15.02l-2.248 1.287-6.419 3.672v4.317zM1.093 4.219v14.188l9.282 5.349V19.44L5.071 16.61l-.002-.002-.002-.003a.323.323 0 0 1-.05-.069.312.312 0 0 1-.029-.082.317.317 0 0 1-.011-.086v-9.5zm4.516-3.198L1.59 3.408l3.967 2.29 3.966-2.29zm4.335 7.556L7.077 6.291 5.108 7.425 3.14 8.558l3.966 2.29zm-1.286 11.826 6.476-3.705 3.237-1.851-3.966-2.289-4.249 2.45-3.154 1.817zm7.971-9.167 2.285-1.317 1.66-.958-3.966-2.289-1.66.959-2.286 1.317zm-1.286-7.03V.602L10.38 3.21v4.261z" fill="currentColor"/></svg>`},
  {l:"JavaScript",c:"#F7DF1E",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z" fill="currentColor"/></svg>`},
  {l:"MySQL",c:"#4479A1",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16.405 5.501c-.115 0-.193.014-.274.033v.013h.014c.054.104.146.19.256.274l.145.145c.015-.005.029-.009.044-.009.071 0 .135.027.19.07l.009-.004c.045-.034.094-.065.147-.094l.004-.002c-.01-.093-.04-.176-.09-.25-.07-.099-.168-.171-.29-.173h-.014zm-.748-.187c-.07 0-.14.01-.21.03a2.44 2.44 0 0 0-.238.079l-.007.002v.009l.164.084.013.006c.067.033.136.064.207.09.08.03.16.054.24.072l.016.004c.09-.085.148-.206.148-.34v-.012a.608.608 0 0 0-.333-.024zm2.636.4c-.04.013-.075.03-.11.05v.003h.004a.44.44 0 0 0 .089.09l.012.009.027.025c.027-.025.054-.05.08-.077a.37.37 0 0 0-.102-.1zM0 0v24h24V0zm20.86 18.76c-.362.284-.802.459-1.277.46l-.05.001c-.362 0-.704-.086-1.001-.24l-.024-.013a2.045 2.045 0 0 1-.747-.707l-.013-.022c-.168-.298-.265-.643-.265-1.01v-.05c.003-.355.093-.69.249-.982l.014-.026a2.025 2.025 0 0 1 .727-.724l.025-.014c.299-.162.642-.255 1.006-.255h.047c.374.004.726.102 1.03.274l.027.016c.302.176.552.427.73.731l.016.028a1.99 1.99 0 0 1 .272 1.008v.05c-.003.481-.165.924-.445 1.278l-.32.197zM3.44 10.98H2.097L2.09 8.044H.906L.9 11.985h2.54zm2.69 1.005H4.796v-3.94H3.597v3.94H2.397V7.044H6.13zm2.69 0H7.49V8.044H6.3v3.94zm4.47 0h-1.09V8.044h-1.19v3.94h-1.19V7.044h3.47zm4.47 0h-3.47V7.044h1.19v3.94h1.09V7.044h1.19z" fill="currentColor"/></svg>`},
  {l:"Java",c:"#007396",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M8.851 18.56s-.917.534.653.714c1.902.218 2.874.187 4.969-.211 0 0 .552.346 1.321.646-4.699 2.013-10.633-.118-6.943-1.149M8.276 15.933s-1.028.761.542.924c2.032.209 3.636.227 6.413-.308 0 0 .384.389.987.602-5.679 1.661-12.007.13-7.942-1.218M13.116 11.475c1.158 1.333-.304 2.533-.304 2.533s2.939-1.518 1.589-3.418c-1.261-1.772-2.228-2.652 3.007-5.688 0-.001-8.216 2.051-4.292 6.573M19.33 20.504s.679.559-.747.991c-2.712.822-11.288 1.069-13.669.033-.856-.373.75-.89 1.254-.998.527-.114.828-.093.828-.093-.953-.671-6.156 1.317-2.643 1.887 9.58 1.553 17.462-.7 14.977-1.82M9.292 13.21s-4.362 1.036-1.544 1.412c1.189.159 3.561.123 5.77-.062 1.806-.152 3.618-.477 3.618-.477s-.637.272-1.098.587c-4.429 1.165-12.986.623-10.522-.568 2.082-1.006 3.776-.892 3.776-.892M17.116 17.584c4.503-2.34 2.421-4.589.968-4.285-.355.074-.515.138-.515.138s.132-.207.385-.297c2.875-1.011 5.086 2.981-.928 4.562 0-.001.07-.062.09-.118M14.401 0s2.494 2.494-2.365 6.33c-3.896 3.077-.888 4.832-.001 6.836-2.274-2.053-3.943-3.858-2.824-5.542 1.644-2.469 6.197-3.665 5.19-7.624M9.734 23.924c4.322.277 10.959-.153 11.116-2.198 0 0-.302.775-3.572 1.391-3.688.694-8.239.613-10.937.168 0-.001.553.457 3.393.639" fill="currentColor"/></svg>`},
  {l:"Python",c:"#3776AB",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14.25.18l.9.2.73.26.59.3.45.32.34.34.25.34.16.33.1.3.04.26.02.2-.01.13V8.5l-.05.63-.13.55-.21.46-.26.38-.3.31-.33.25-.35.19-.35.14-.33.1-.3.07-.26.04-.21.02H8.77l-.69.05-.59.14-.5.22-.41.27-.33.32-.27.35-.2.36-.15.37-.1.35-.07.32-.04.27-.02.21v3.06H3.17l-.21-.03-.28-.07-.32-.12-.35-.18-.36-.26-.36-.36-.35-.46-.32-.59-.28-.73-.21-.88-.14-1.05-.05-1.23.06-1.22.16-1.04.24-.87.32-.71.36-.57.4-.44.42-.33.42-.24.4-.16.36-.1.32-.05.24-.01h.16l.06.01h8.16v-.83H6.18l-.01-2.75-.02-.37.05-.34.11-.31.17-.28.25-.26.31-.23.38-.2.44-.18.51-.15.58-.12.64-.1.71-.06.77-.04.84-.02 1.27.05zm-6.3 1.98l-.23.33-.08.41.08.41.23.34.33.22.41.09.41-.09.33-.22.23-.34.08-.41-.08-.41-.23-.33-.33-.22-.41-.09-.41.09zm13.09 3.95l.28.06.32.12.35.18.36.27.36.35.35.47.32.59.28.73.21.88.14 1.04.05 1.23-.06 1.23-.16 1.04-.24.86-.32.71-.36.57-.4.45-.42.33-.42.24-.4.16-.36.09-.32.05-.24.02-.16-.01h-8.22v.82h5.84l.01 2.76.02.36-.05.34-.11.31-.17.29-.25.25-.31.24-.38.2-.44.17-.51.15-.58.13-.64.09-.71.07-.77.04-.84.01-1.27-.04-1.07-.14-.9-.2-.73-.25-.59-.3-.45-.33-.34-.34-.25-.34-.16-.33-.1-.3-.04-.25-.02-.2.01-.13v-5.34l.05-.64.13-.54.21-.46.26-.38.3-.32.33-.24.35-.2.35-.14.33-.1.3-.06.26-.04.21-.02.13-.01h5.84l.69-.05.59-.14.5-.21.41-.28.33-.32.27-.35.2-.36.15-.36.1-.35.07-.32.04-.28.02-.21V6.07h2.09l.14.01zm-6.47 14.25l-.23.33-.08.41.08.41.23.33.33.23.41.08.41-.08.33-.23.23-.33.08-.41-.08-.41-.23-.33-.33-.23-.41-.08-.41.08z" fill="currentColor"/></svg>`},
  {l:"HTML5",c:"#E34F26",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z" fill="currentColor"/></svg>`},
  {l:"CSS3",c:"#1572B6",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.565-2.438L1.5 0zm17.09 4.413L5.41 4.41l.213 2.622 10.125.002-.255 2.716h-6.64l.24 2.573h6.182l-.366 3.523-2.91.804-2.956-.81-.188-2.11h-2.61l.29 3.855L12 19.288l5.373-1.53L18.59 4.414z" fill="currentColor"/></svg>`},
  {l:"Git",c:"#F05032",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.546 10.93L13.067.452c-.604-.603-1.582-.603-2.188 0L8.708 2.627l2.76 2.76c.645-.215 1.379-.07 1.889.441.516.515.658 1.258.438 1.9l2.658 2.66c.645-.223 1.387-.078 1.9.435.721.72.721 1.884 0 2.604-.719.719-1.881.719-2.6 0-.539-.541-.674-1.337-.404-1.996L12.86 8.955v6.525c.176.086.342.203.488.348.713.721.713 1.883 0 2.6-.719.721-1.889.721-2.609 0-.719-.719-.719-1.879 0-2.598.182-.18.387-.316.605-.406V8.835c-.217-.091-.424-.222-.6-.401-.545-.545-.676-1.342-.396-2.009L7.636 3.7.45 10.881c-.6.605-.6 1.584 0 2.189l10.48 10.477c.604.604 1.582.604 2.186 0l10.43-10.43c.605-.603.605-1.582 0-2.187" fill="currentColor"/></svg>`},
  {l:"Linux",c:"#f5a623",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.504 0c-.155 0-.315.008-.48.021-4.226.333-3.105 4.807-3.17 6.298-.076 1.092-.3 1.953-1.05 3.02-.885 1.051-2.127 2.75-2.716 4.521-.278.832-.41 1.684-.287 2.489a.424.424 0 00-.11.135c-.26.268-.45.6-.663.839-.199.199-.485.267-.797.4-.313.136-.658.269-.864.68-.09.189-.136.394-.132.602 0 .199.027.4.055.536.058.399.116.728.04.97-.249.68-.28 1.145-.106 1.484.174.334.535.47.94.601.81.2 1.91.135 2.774.6.926.466 1.866.67 2.616.47.526-.116 1.001-.464 1.267-1.025.265-.533.279-1.293.209-2.069-.126-1.521-.325-3.247.455-4.35C11.088 9.58 11.822 8.267 12 7.294c.178.973.912 2.286 1.804 3.65.78 1.103.581 2.829.455 4.35-.07.776-.056 1.536.209 2.069.266.561.741.909 1.267 1.025.75.2 1.69-.004 2.616-.47.864-.465 1.963-.4 2.774-.6.405-.131.766-.267.94-.601.174-.339.143-.804-.106-1.484-.076-.242-.018-.571.04-.97.028-.136.055-.337.055-.536a1.086 1.086 0 00-.132-.602c.123-.805-.009-1.657-.287-2.489-.589-1.771-1.831-3.47-2.716-4.521-.75-1.067-.974-1.928-1.05-3.02-.065-1.491 1.056-5.965-3.17-6.298A6.964 6.964 0 0012.504 0z" fill="currentColor"/></svg>`},
  {l:"TypeScript",c:"#3178C6",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M1.125 0C.502 0 0 .502 0 1.125v21.75C0 23.498.502 24 1.125 24h21.75c.623 0 1.125-.502 1.125-1.125V1.125C24 .502 23.498 0 22.875 0zm17.363 9.75c.612 0 1.154.037 1.627.111a6.38 6.38 0 0 1 1.306.34v2.458a3.95 3.95 0 0 0-.643-.361 5.093 5.093 0 0 0-.717-.26 5.453 5.453 0 0 0-1.426-.2c-.3 0-.573.028-.819.086a2.1 2.1 0 0 0-.623.242c-.17.104-.3.229-.393.374a.888.888 0 0 0-.14.49c0 .196.053.373.156.529.104.156.252.304.443.444s.423.276.696.41c.273.135.582.274.926.416.47.197.892.407 1.266.628.374.222.695.473.963.753.268.279.472.598.614.957.142.359.214.776.214 1.253 0 .657-.125 1.21-.373 1.656a3.033 3.033 0 0 1-1.012 1.085 4.38 4.38 0 0 1-1.487.596c-.566.12-1.163.18-1.79.18a9.916 9.916 0 0 1-1.84-.164 5.544 5.544 0 0 1-1.512-.493v-2.63a5.033 5.033 0 0 0 3.237 1.2c.333 0 .624-.03.872-.09.249-.06.456-.144.623-.25.166-.108.29-.234.373-.38a1.023 1.023 0 0 0-.074-1.089 2.12 2.12 0 0 0-.537-.5 5.597 5.597 0 0 0-.807-.444 27.72 27.72 0 0 0-1.007-.436c-.918-.383-1.602-.852-2.053-1.405-.45-.553-.676-1.222-.676-2.005 0-.614.123-1.141.369-1.582.246-.441.58-.804 1.004-1.089a4.494 4.494 0 0 1 1.47-.629 7.536 7.536 0 0 1 1.77-.201zm-15.113.188h9.563v2.166H9.506v9.646H6.789v-9.646H3.375z" fill="currentColor"/></svg>`},
  {l:"Docker",c:"#2496ED",s:`<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.983 11.078h2.119a.186.186 0 00.186-.185V9.006a.186.186 0 00-.186-.186h-2.119a.185.185 0 00-.185.185v1.888c0 .102.083.185.185.185m-2.954-5.43h2.118a.186.186 0 00.186-.186V3.574a.186.186 0 00-.186-.185h-2.118a.185.185 0 00-.185.185v1.888c0 .102.082.185.185.185m0 2.716h2.118a.187.187 0 00.187-.186V6.29a.186.186 0 00-.187-.185h-2.118a.185.185 0 00-.185.185v1.887c0 .102.082.185.185.186m-2.93 0h2.12a.186.186 0 00.184-.186V6.29a.185.185 0 00-.185-.185H8.1a.185.185 0 00-.185.185v1.887c0 .102.083.185.185.186m-2.964 0h2.119a.186.186 0 00.185-.186V6.29a.185.185 0 00-.185-.185H5.136a.186.186 0 00-.186.185v1.887c0 .102.084.185.186.186m5.893 2.715h2.118a.186.186 0 00.187-.185V9.006a.186.186 0 00-.187-.186h-2.118a.185.185 0 00-.185.185v1.888c0 .102.082.185.185.185m-2.93 0h2.12a.185.185 0 00.184-.185V9.006a.185.185 0 00-.184-.186h-2.12a.185.185 0 00-.184.185v1.888c0 .102.083.185.185.185m-2.964 0h2.119a.185.185 0 00.185-.185V9.006a.185.185 0 00-.184-.186h-2.12a.186.186 0 00-.186.186v1.887c0 .102.084.185.186.185m-2.92 0h2.12a.185.185 0 00.184-.185V9.006a.185.185 0 00-.184-.186h-2.12a.185.185 0 00-.184.185v1.888c0 .102.082.185.185.185M23.763 9.89c-.065-.051-.672-.51-1.954-.51-.338.001-.676.03-1.01.087-.248-1.7-1.653-2.53-1.716-2.566l-.344-.199-.226.327c-.284.438-.49.922-.612 1.43-.23.97-.09 1.882.403 2.661-.595.332-1.55.413-1.744.42H.751a.751.751 0 00-.75.748 11.376 11.376 0 00.692 4.062c.545 1.428 1.355 2.483 2.408 3.138 1.18.731 3.1 1.148 5.275 1.148 1.055.005 2.107-.108 3.136-.339 1.445-.32 2.77-.977 3.872-1.927 1.003-.905 1.774-2.049 2.267-3.374h.197c1.253 0 2.023-.498 2.453-1.139.3-.432.491-.915.556-1.42l.013-.056c.015-.09.015-.168 0-.239z" fill="currentColor"/></svg>`},
];

const mqEl=$("#mq");
if(mqEl){
  [...TECHS,...TECHS].forEach(t=>{
    const d=document.createElement("div");
    d.className="mq-item";
    d.dataset.label=t.l;
    d.style.color=t.c;
    d.innerHTML=t.s;
    mqEl.appendChild(d);
  });
}

/* ── SCROLL ── */
addEventListener("scroll",()=>{
  const bar=$("#bar");
  if(bar) bar.style.width=scrollY/(document.body.scrollHeight-innerHeight)*100+"%";
  /* lien actif */
  let active="";
  $$("section[id]").forEach(s=>{if(scrollY>=s.offsetTop-80)active=s.id});
  $$("nav a[href]").forEach(a=>a.classList.toggle("active",a.getAttribute("href")==="#"+active));
},{passive:true});

/* ── POINTERMOVE (halo + photo) ── */
addEventListener("pointermove",e=>{
  const x=e.clientX,y=e.clientY;
  curX=x;curY=y;
  if(cur) {cur.style.left=x+"px";cur.style.top=y+"px";}
  document.body.style.setProperty("--mx",x+"px");
  document.body.style.setProperty("--my",y+"px");
  const m=$("#me");
  if(m){m.style.transform=`translate(${(x/innerWidth-.5)*-12}px,${(y/innerHeight-.5)*-12}px)`}
});

/* ── SCROLL REVEAL ── */
const io=new IntersectionObserver(es=>es.forEach(e=>{
  if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}
}),{threshold:.15});
$$(".rv").forEach(e=>io.observe(e));

/* ── COMPTEURS ── */
const co=new IntersectionObserver(es=>es.forEach(e=>{
  if(!e.isIntersecting)return;
  co.unobserve(e.target);
  const n=+e.target.dataset.n,s=e.target.dataset.s||"";
  let i=0;
  const t=setInterval(()=>{
    i++;
    e.target.textContent=Math.round(n*i/30)+(i>=30?s:"");
    if(i>=30)clearInterval(t);
  },30);
}),{threshold:.6});
$$("[data-n]").forEach(e=>co.observe(e));

/* ── TIMELINE ANIMÉE ── */
const tlWrap=$(".tl-wrap");
if(tlWrap){
  const tlItems=$$(".tl div");
  const tlObs=new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(!e.isIntersecting)return;
      const idx=[...tlItems].indexOf(e.target);
      setTimeout(()=>e.target.classList.add("tl-in"),idx*120);
      tlObs.unobserve(e.target);
    });
  },{threshold:.3});
  tlItems.forEach(el=>tlObs.observe(el));
  /* ligne animée */
  const lineObs=new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(!e.isIntersecting)return;
      const tl=tlWrap.querySelector(".tl");
      if(!tl)return;
      tl.style.borderLeftColor="transparent";
      const line=document.createElement("div");
      line.style.cssText="position:absolute;left:0;top:0;width:2px;border-radius:2px;background:linear-gradient(to bottom,var(--blue),var(--sky));height:0;transition:height 1.4s ease;pointer-events:none";
      tlWrap.style.position="relative";
      tlWrap.prepend(line);
      requestAnimationFrame(()=>requestAnimationFrame(()=>line.style.height=tl.scrollHeight+"px"));
      lineObs.unobserve(e.target);
    });
  },{threshold:.1});
  lineObs.observe(tlWrap);
}

/* ── CARROUSEL PILE DE CARTES ── */
const stackEl=$("#stack"),dotsEl=$("#dots"),counterEl=$("#stack-counter");
if(stackEl){
  const cards=[...stackEl.querySelectorAll(".card")];
  const total=cards.length;
  let cur=0;

  /* Crée les points */
  cards.forEach((_,k)=>{const b=document.createElement("b");b.dataset.idx=k+1;dotsEl.append(b)});

  const CLASSES=["s-active","s-behind-1","s-behind-2","s-hidden","s-exit-left","s-enter-right"];

  function applyStack(active){
    cards.forEach((c,i)=>{
      CLASSES.forEach(cl=>c.classList.remove(cl));
      const diff=(i-active+total)%total;
      if(diff===0)       c.classList.add("s-active");
      else if(diff===1)  c.classList.add("s-behind-1");
      else if(diff===2)  c.classList.add("s-behind-2");
      else               c.classList.add("s-hidden");
    });
    /* dots */
    [...dotsEl.children].forEach((d,k)=>d.classList.toggle("on",k===active));
    /* flèches */
    const pv=$("#pv"),nx=$("#nx");
    if(pv) pv.classList.toggle("disabled",total<=1);
    if(nx) nx.classList.toggle("disabled",total<=1);
    /* compteur */
    if(counterEl) counterEl.textContent=(active+1)+" / "+total;
  }

  function goTo(next,dir){
    const prev=cur;
    if(next===prev)return;
    cur=next;
    /* animation sortie */
    cards[prev].classList.remove("s-active");
    cards[prev].classList.add(dir>0?"s-exit-left":"s-enter-right");
    setTimeout(()=>{
      cards[prev].classList.remove("s-exit-left","s-enter-right");
      applyStack(cur);
    },480);
    applyStack(cur);
  }

  /* Ripple flèche */
  const fireBtn=btn=>{btn.classList.remove("fired");void btn.offsetWidth;btn.classList.add("fired");setTimeout(()=>btn.classList.remove("fired"),500)};
  const fireDot=dot=>{dot.classList.remove("pop");void dot.offsetWidth;dot.classList.add("pop");setTimeout(()=>dot.classList.remove("pop"),450)};

  const nx=$("#nx"),pv=$("#pv");
  if(nx) nx.onclick=()=>{fireBtn(nx);goTo((cur+1)%total,1)};
  if(pv) pv.onclick=()=>{fireBtn(pv);goTo((cur-1+total)%total,-1)};

  /* clic sur dots */
  dotsEl.addEventListener("click",e=>{
    const dot=e.target.closest("b");if(!dot)return;
    const idx=[...dotsEl.children].indexOf(dot);if(idx<0||idx===cur)return;
    fireDot(dot);goTo(idx,idx>cur?1:-1);
  });

  /* swipe tactile */
  let tsx=0;
  stackEl.addEventListener("touchstart",e=>{tsx=e.touches[0].clientX},{passive:true});
  stackEl.addEventListener("touchend",e=>{
    const dx=e.changedTouches[0].clientX-tsx;
    if(Math.abs(dx)>50){if(dx<0)goTo((cur+1)%total,1);else goTo((cur-1+total)%total,-1);}
  },{passive:true});

  /* init */
  applyStack(0);

  /* ── MODAL DÉTAILS ── */
  const modal=$("#proj-modal");
  const svgLink=`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>`;
  const svgGH=`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>`;

  function esc(s){const d=document.createElement("div");d.textContent=s;return d.innerHTML;}

  function openModal(idx){
    if(!modal||!window.PROJECTS)return;
    const p=window.PROJECTS[idx];if(!p)return;
    const lang=en?"en":"fr";
    const t   =p["title_"+lang]   ||p.title_fr;
    const sub =p["sub_"+lang]     ||p.sub_fr;
    const role=p["role_"+lang]    ||p.role_fr;
    const prob=p["problem_"+lang] ||p.problem_fr;
    const sol =p["solution_"+lang]||p.solution_fr;
    const res =p["result_"+lang]  ||p.result_fr;

    /* visuel */
    const vis=$("#modal-vis");
    vis.className="modal-vis "+(p.image?"":p.vis_class);
    vis.querySelector("img")?.remove();
    if(p.image){const img=new Image();img.src="uploads/"+p.image;img.alt="";vis.prepend(img);}

    /* textes */
    $("#modal-title").textContent=t;
    $("#modal-sub").textContent=sub;
    const roleEl=$("#modal-role");
    if(role){roleEl.style.display="inline-flex";$("#modal-role-text").textContent=role;}
    else roleEl.style.display="none";

    /* PSR */
    const psrEl=$("#modal-psr");psrEl.innerHTML="";
    const lbls=en?["Problem","My solution","Result"]:["Problème","Ma solution","Résultat"];
    [prob,sol,res].forEach((txt,i)=>{
      if(!txt)return;
      psrEl.innerHTML+=`<div class="modal-psr-block"><strong>${esc(lbls[i])}</strong><p>${esc(txt)}</p></div>`;
    });

    /* tags */
    const chipsEl=$("#modal-chips");chipsEl.innerHTML="";
    (p.tags||"").split(",").map(t=>t.trim()).filter(Boolean).forEach(t=>{
      chipsEl.innerHTML+=`<span>${esc(t)}</span>`;
    });

    /* liens */
    const linksEl=$("#modal-links");linksEl.innerHTML="";
    if(p.url) linksEl.innerHTML+=`<a href="${esc(p.url)}" target="_blank" rel="noopener" class="demo">${svgLink}<span>${en?"Live demo":"Démo en ligne"}</span></a>`;
    if(p.repo) linksEl.innerHTML+=`<a href="${esc(p.repo)}" target="_blank" rel="noopener">${svgGH} GitHub</a>`;

    modal.classList.add("open");
    document.body.style.overflow="hidden";
  }

  function closeModal(){
    if(!modal)return;
    modal.classList.remove("open");
    document.body.style.overflow="";
  }

  /* clic sur carte active → ouvrir */
  stackEl.addEventListener("click",e=>{
    const card=e.target.closest(".card");
    if(!card||!card.classList.contains("s-active"))return;
    if(e.target.closest("a,button"))return;
    openModal(cur);
  });

  /* Enter/Espace */
  stackEl.addEventListener("keydown",e=>{
    if((e.key==="Enter"||e.key===" ")&&e.target.closest(".card.s-active")){
      e.preventDefault();openModal(cur);
    }
  });

  /* fermer */
  if(modal){
    const closeBtn=$("#modal-close");
    if(closeBtn) closeBtn.onclick=closeModal;
    modal.addEventListener("click",e=>{if(e.target===modal)closeModal();});
    document.addEventListener("keydown",e=>{if(e.key==="Escape")closeModal();});
  }
}
