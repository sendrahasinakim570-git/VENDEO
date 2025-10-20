// **aplication de openAside juste en résponssive**//
function openAside() {
    let aside = document.querySelector("aside")
    let outAside = document.querySelectorAll(".off")
    let bar = document.querySelector("i.fa-bars")

    bar.addEventListener("click",() =>{
        aside.classList.add("on")
    })
    outAside.forEach(el => {
        el.addEventListener("click", () => {
          aside.classList.remove("on");
        });
      });
  }
const mediaQuery = window.matchMedia("(max-width: 500px)")
function verifierTaille(e) {
    if (e.matches) {
      openAside(); // quand c’est ≤ 500px
    } else {
      console.log("Trop grand, fonction non exécutée");
    }
}
// Vérifie au chargement
verifierTaille(mediaQuery);
// Réagit aux changements de taille d’écran
mediaQuery.addEventListener("change", verifierTaille);




// **switcher de section**//
function switchPage() {
    const sections = {
        dashboardBtn: ".dashboardSec",
        shopBtn: ".shopSec",
        produceBtn: ".produceSec",
        userBtn: ".userSec",
        cmdBtn: ".cmdSec",
        paramBtn: ".paramSec"
    };

    // Pour chaque bouton
    Object.keys(sections).forEach(btnClass => {
        const btn = document.querySelector(`.${btnClass}`);
        const secSelector = sections[btnClass];
        const sec = document.querySelector(secSelector);

        btn.addEventListener("click", () => {
            // On retire 'active' de toutes les sections
            Object.values(sections).forEach(s => {
                document.querySelector(s).classList.remove("active");
            });
            // On active la section correspondante
            sec.classList.add("active");
        });
    });
}

setTimeout(switchPage, 1000);

