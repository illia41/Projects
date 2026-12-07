const params = new URLSearchParams(window.location.search);

// Pobieranie wartości
const pytanie2 = parseInt(params.get("pytanie2")) || 0; // przejrzystość strony
const pytanie3 = params.get("pytanie3") || ""; // łatwość znajdowania produktów
const pytanie5 = parseInt(params.get("pytanie5")) || 0; // wyszukiwarka
const pytanie6 = params.get("pytanie6") || ""; // korzystanie z filtrów
const pytanie7 = parseInt(params.get("pytanie7")) || 0; // czytelność kart produktu
const pytanie9 = params.get("pytanie9") || ""; // intuicyjność zakupu
const pytanie11 = params.get("pytanie11") || ""; // mobilność

let punkty = 0;
let maxPunkty = 25;

// Pytanie 2: skala 1-5
punkty += pytanie2;

// Pytanie 3
if (pytanie3 === "tak") punkty += 4;
else if (pytanie3 === "raczej_tak") punkty += 3;
else if (pytanie3 === "raczej_nie") punkty += 2;
else if (pytanie3 === "nie") punkty += 1;

// Pytanie 5: skala 1-5
punkty += pytanie5;

// Pytanie 6
if (pytanie6 === "zawsze") punkty += 3;
else if (pytanie6 === "czesto") punkty += 2;
else if (pytanie6 === "rzadko") punkty += 1;
else if (pytanie6 === "nigdy") punkty += 0;

// Pytanie 7: skala 1-5
punkty += pytanie7;

// Pytanie 9
if (pytanie9 === "tak") punkty += 4;
else if (pytanie9 === "raczej_tak") punkty += 3;
else if (pytanie9 === "raczej_nie") punkty += 2;
else if (pytanie9 === "nie") punkty += 1;

// Pytanie 11
if (pytanie11 === "tak_glownie_mobilnie") punkty += 2;
else if (pytanie11 === "tak_ale_rzadziej") punkty += 1;
else if (pytanie11 === "nie") punkty += 0;

// Wynik procentowy
const procent = Math.round((punkty / maxPunkty) * 100);

let opis = "";

if (procent >= 81) {
  opis = "Bardzo lubisz Allegro i oceniasz jego UI/UX bardzo wysoko.";
} else if (procent >= 61) {
  opis = "Ogólnie dobrze oceniasz Allegro, ale widzisz kilka rzeczy do poprawy.";
} else if (procent >= 41) {
  opis = "Masz mieszane odczucia wobec UI/UX Allegro.";
} else if (procent >= 21) {
  opis = "UI/UX Allegro raczej Ci nie odpowiada.";
} else {
  opis = "Bardzo nisko oceniasz korzystanie z Allegro.";
}

document.getElementById("wynikProcent").textContent = procent + "%";
document.getElementById("wynikOpis").textContent = opis;
document.getElementById("szczegoly").textContent =
  `Zdobyte punkty: ${punkty} / ${maxPunkty}`;