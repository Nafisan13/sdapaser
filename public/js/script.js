
// JavaScript for Dropdown Menu Toggle

let dropdown = document.querySelector(".dropdown");
let dropdownContent = document.querySelector(".dropdown-content");
let dropbtn = document.querySelector(".dropbtn");

let dropdown2 = document.querySelector(".dropdown2");
let dropdownContent2 = document.querySelector(".dropdown-content2");
let dropbtn2 = document.querySelector(".dropbtn2");

let isMouseIn = false;

// Tampilkan dropdown saat diklik
dropdown2.addEventListener("click", () => {
    dropdownContent2.style.display = "block";
    setTimeout(() => {
        dropdownContent2.style.opacity = "1";
    }, 100);
});

// Saat mouse masuk, tampilkan dropdown
dropdown2.addEventListener("mouseover", () => {
    dropdownContent2.style.display = "block";
    setTimeout(() => {
        dropdownContent2.style.opacity = "1";
    }, 100);
    isMouseIn = true;
});

// Saat mouse keluar, sembunyikan dropdown
dropdown2.addEventListener("mouseleave", () => {
    isMouseIn = false;
    setTimeout(() => {
        if (!isMouseIn){
             dropdownContent2.style.opacity = "0";
             
             setTimeout(() => {
                 dropdownContent2.style.display = "none";
                },100);
            } 
        }, 100);
        dropbtn2.classList.remove("active");
});



// Dropdown 2

let isMouseIn2 = false;
// Tampilkan dropdown saat diklik
dropdown.addEventListener("click", () => {
    dropdownContent.style.display = "block";
    setTimeout(() => {
        dropdownContent.style.opacity = "1";
    }, 100);
    dropbtn.classList.add("active");
});

// Saat mouse masuk, tampilkan dropdown
dropdown.addEventListener("mouseover", () => {
    dropdownContent.style.display = "block";
    setTimeout(() => {
        dropdownContent.style.opacity = "1";
    }, 100);
    dropbtn.classList.add("active");
    isMouseIn2 = true;
});

// Saat mouse keluar, sembunyikan dropdown
dropdown.addEventListener("mouseleave", () => {
    isMouseIn2 = false;
    setTimeout(() => {
        if (!isMouseIn2){
             dropdownContent.style.opacity = "0";
             
             setTimeout(() => {
                 dropdownContent.style.display = "none";
                },100);
            } 
        }, 100);
        dropbtn.classList.remove("active");
});


// ketika link pada dropdown di klik, maka dropdown akan hilang
let dropdownLinks = document.querySelectorAll(".dropdown-content a");
dropdownLinks.forEach(link => { 
    link.addEventListener("click", () => {
        dropdownContent.style.opacity = "0";
        setTimeout(() => {
            dropdownContent.style.display = "none";
        }, 100);
        dropbtn.classList.remove("active");
    });
});

let dropdownLinks2 = document.querySelectorAll(".dropdown-content2 a");
dropdownLinks2.forEach(link => { 
    link.addEventListener("click", () => {
        dropdownContent2.style.opacity = "0";
        setTimeout(() => {
            dropdownContent2.style.display = "none";
        }, 100);
        dropbtn2.classList.remove("active");
    });
});

