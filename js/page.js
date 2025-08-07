const tab_buttons = document.querySelectorAll(".tab_button");
const tab_contents = document.querySelectorAll(".tab-content");
tab_buttons.forEach((tab_button,index) => {
    tab_button.addEventListener("click",()=>{
        for (let i = 0; i < tab_buttons.length; i++) {
            if(index == i){
                tab_contents[i].style.display = "block" 
                if(!tab_buttons[i].classList.contains("active"))
                    tab_buttons[i].classList.add("active")
            }
            else {
                tab_contents[i].style.display = "none"
                if(tab_buttons[i].classList.contains("active"))
                    tab_buttons[i].classList.remove("active")
            }
        }
    })
})
const select_entetes = document.querySelectorAll(".select-entete");
const select_contents = document.querySelectorAll(".select-content");
select_entetes.forEach((select_entete,index)=>{
    select_entete.addEventListener("click",()=>{
        select_contents[index].classList.toggle("display-select-content");
    })
})