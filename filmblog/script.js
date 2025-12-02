//elementleri seç
const hamburgerMenu=document.querySelector(".hamburgerMenu");
const openMenu=document.querySelector(".openMenu");
const closeMenu=document.querySelector(".closeMenu");

//event ekleyelim
openMenu.addEventListener("click",() =>{
    hamburgerMenu.style.display="flex";
    hamburgerMenu.style.top="0";
});

closeMenu.addEventListener("click",()=>{
    hamburgerMenu.style.top="-100%"
});