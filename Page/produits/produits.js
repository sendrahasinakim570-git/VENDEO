function open_close_asides() {
    let open_aside = document.querySelector(".open-aside")
    let logs = document.querySelector(".logs")

    open_aside.addEventListener("click", () =>{
        logs.classList.add("view")
    })


    let close_aside = document.querySelector(".close-aside")

    close_aside.addEventListener("click",() =>{
        logs.classList.remove("view")
    })
}
setTimeout(open_close_asides,2000)




function switch_log_sign(){
    let otherOption1 = document.querySelector(".otherOption1")
    let inscription = document.querySelector(".inscription")

    otherOption1.addEventListener("click" , () =>{
        inscription.classList.add("on")
    })

    let otherOption2 = document.querySelector(".otherOption2")

    otherOption2.addEventListener("click" , () =>{
        inscription.classList.remove("on")
    })
}
setTimeout(switch_log_sign,2000);


function changeQty(delta) {
    const input = document.getElementById('qty');
    let value = parseInt(input.value) || 1;
    value = Math.min(99, Math.max(1, value + delta)); // limite entre 1 et 99
    input.value = value;
}