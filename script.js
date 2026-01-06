alert("Hello World");
document.getElementById("themeButton").addEventListener("click", toggleTheme);
document.getElementById("greetButton").addEventListener("click", greetUser);
let isDarkMode = false;
function toggleTheme() {
    const body = document.body;
        if (isDarkMode) {
            body.style.backgroundColor = "#ffffff";
            body.style.color = "#000000ff";
            isDarkMode = false;
        }
        else {
            body.style.backgroundColor = "#000000ff";
            body.style.color = "#ffffff";
            isDarkMode = true;
        }
    console.log(`Tombol tema diklik: Mode sekarang` + (isDarkMode ? `gelap` : `terang`));
}

function greetUser() {
    const name = prompt("Masukkan nama Anda");
        if (name) {
            const greetingElement = document.getElementById("greeting");
            greetingElement.innerText = `Halo, ${name}! Selamat datang di portofolio jumartina.`;
        }
        else {
            const greetingElement = document.getElementById("greeting");
            greetingElement.innerText = "Halo, pengunjung! Selamat datang di portofolio jumartina.";
        }
    console.log(`Tombol sapa diklik: Sapaan ditampilkan untuk ` + (name || `pengunjung anonim`));
}


