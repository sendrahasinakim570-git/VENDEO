//swich page on section

function swichPage() {
    let dashBtn = document.querySelector(".dashBtn")
    let shopBtn = document.querySelector(".shopBtn")
    let produceBtn = document.querySelector(".produceBtn")
    let userBtn = document.querySelector(".userBtn")
    let cmdBtn = document.querySelector(".cmdBtn")
    let paramBtn = document.querySelector(".paramBtn")
    
    //dashboard
    let dashboardSec = document.querySelector(".dashboardSec")
    dashBtn.addEventListener("click", () =>{
        dashboardSec.classList.add("active")
    })

    shopBtn.addEventListener("click", () =>{
        dashboardSec.classList.remove("active")
    })
    produceBtn.addEventListener("click", () =>{
        dashboardSec.classList.remove("active")
    })
    userBtn.addEventListener("click", () =>{
        dashboardSec.classList.remove("active")
    })
    cmdBtn.addEventListener("click", () =>{
        dashboardSec.classList.remove("active")
    })
    paramBtn.addEventListener("click", () =>{
        dashboardSec.classList.remove("active")
    })



    //Shop
    let shopSec = document.querySelector(".shopSec")
    shopBtn.addEventListener("click", () =>{
        shopSec.classList.add("active")
    })

    dashBtn.addEventListener("click", () =>{
        shopSec.classList.remove("active")
    })
    produceBtn.addEventListener("click", () =>{
        shopSec.classList.remove("active")
    })
    userBtn.addEventListener("click", () =>{
        shopSec.classList.remove("active")
    })
    cmdBtn.addEventListener("click", () =>{
        shopSec.classList.remove("active")
    })
    paramBtn.addEventListener("click", () =>{
        shopSec.classList.remove("active")
    })

    //Produce
    let produceSec = document.querySelector(".produceSec")
    produceBtn.addEventListener("click", () =>{
        produceSec.classList.add("active")
    })

    dashBtn.addEventListener("click", () =>{
        produceSec.classList.remove("active")
    })
    shopBtn.addEventListener("click", () =>{
        produceSec.classList.remove("active")
    })
    userBtn.addEventListener("click", () =>{
        produceSec.classList.remove("active")
    })
    cmdBtn.addEventListener("click", () =>{
        produceSec.classList.remove("active")
    })
    paramBtn.addEventListener("click", () =>{
        produceSec.classList.remove("active")
    })


    //User
    let userSec = document.querySelector(".userSec")
    userBtn.addEventListener("click", () =>{
        userSec.classList.add("active")
    })

    dashBtn.addEventListener("click", () =>{
        userSec.classList.remove("active")
    })
    shopBtn.addEventListener("click", () =>{
        userSec.classList.remove("active")
    })
    produceBtn.addEventListener("click", () =>{
        userSec.classList.remove("active")
    })
    cmdBtn.addEventListener("click", () =>{
        userSec.classList.remove("active")
    })
    paramBtn.addEventListener("click", () =>{
        userSec.classList.remove("active")
    })
  //commande
    let cmdSec = document.querySelector(".cmdSec")
    cmdBtn.addEventListener("click", () =>{
        cmdSec.classList.add("active")
    })

    dashBtn.addEventListener("click", () =>{
        cmdSec.classList.remove("active")
    })
    shopBtn.addEventListener("click", () =>{
        cmdSec.classList.remove("active")
    })
    produceBtn.addEventListener("click", () =>{
        cmdSec.classList.remove("active")
    })
    userBtn.addEventListener("click", () =>{
        cmdSec.classList.remove("active")
    })
    paramBtn.addEventListener("click", () =>{
        cmdSec.classList.remove("active")
    })

  //setting
  let paramSec = document.querySelector(".paramSec")
  paramBtn.addEventListener("click", () =>{
      paramSec.classList.add("active")
  })

  dashBtn.addEventListener("click", () =>{
      paramSec.classList.remove("active")
  })
  shopBtn.addEventListener("click", () =>{
      paramSec.classList.remove("active")
  })
  produceBtn.addEventListener("click", () =>{
      paramSec.classList.remove("active")
  })
  userBtn.addEventListener("click", () =>{
      paramSec.classList.remove("active")
  })
  paramBtn.addEventListener("click", () =>{
      paramSec.classList.remove("active")
  })
}
setTimeout(swichPage,1000)
