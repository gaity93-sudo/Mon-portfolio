// Typing effect Accueil
const titre = document.querySelector('.titre');
const text = "Meba Alubati Gaity";
let i=0;
titre.textContent="";
function type(){
  if(i<text.length){
    titre.textContent += text[i];
    i++;
    setTimeout(type,100);
  }
}
window.onload = type;

// Fade-in sections + barres compétences
const faders = document.querySelectorAll('.apropos p, .skill, .card');
window.addEventListener('scroll',()=>{
  faders.forEach(el=>{
    const top = el.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    if(top<windowHeight-100){
      el.style.opacity = 1;
      el.style.transform = "translateY(0)";
      if(el.classList.contains('skill')){
        const bar = el.querySelector('div');
        if(bar.classList.contains('web')) bar.style.width="85%";
        if(bar.classList.contains('java')) bar.style.width="75%";
        if(bar.classList.contains('python')) bar.style.width="70%";
      }
    }
  })
});