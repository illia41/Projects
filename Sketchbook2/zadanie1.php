<!DOCTYPE html>
    <html>
        <head>
            <meta charset="utf-8" lang=""pl-PL"/>
            <title> Maszyny turniga</title>
        </head>
        <body>
            <a href="index.html" >Cofnij</a> <br>
            <form method="POST">
                <label for="liczba">Podaj liczbę binarną:</label>
                <input
                    type="text"
                    id="liczba"
                    name="liczba"
                    pattern="[01]+"
                    required
                >
                <button type="submit">Oblicz</button>
            </form>

            <?php 
                if($_SERVER["REQUEST_METHOD"] === "POST"){
                    $liczba = $_POST["liczba"] ?? "";

                    if(preg_match('/^[01]+$/', $liczba)){
                        echo "<p>Wprowadzona liczba: " . htmlspecialchars($liczba) . "</p>";
                        
                        $tasma = " " . $liczba . " ";

                        $glowica = 1;
                        $stan = 0;

                        while ($stan != 2) {

                            if ($stan == 0) {
                                // Szukamy końca liczby
                                if ($tasma[$glowica] == '0' || $tasma[$glowica] == '1') {
                                    $glowica++;
                                } else {
                                    $glowica--;
                                    $stan = 1;
                                }
                            }

                            else if ($stan == 1) {
                                // Dodajemy 1 do liczby binarnej
                                if ($tasma[$glowica] == '1') {
                                    $tasma[$glowica] = '0';
                                    $glowica--;
                                }
                                else if ($tasma[$glowica] == '0') {
                                    $tasma[$glowica] = '1';
                                    $stan = 2;
                                }
                                else {
                                    $tasma[$glowica] = '1';
                                    $stan = 2;
                                }
                            }
                        }

                        $wynik = trim($tasma);

                        echo "<p>Wynik: " . htmlspecialchars($wynik) . "</p>";

                    }
                    else {
                        echo "<p>Błąd: podaj wyłącznie cyfry 0 i 1.</p>";
                    }
                }
            ?>
        </body>
    </html>