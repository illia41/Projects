<!DOCTYPE html>
    <html>
        <head>
            <meta charset="utf-8" lang=""pl-PL"/>
            <title> Maszyny turniga</title>
        </head>
        <body>
            <a href="index.html" >Cofnij</a> <br>
            <form method="POST">
                <label for="slowo">Podaj dwie liczby binarne:</label>
                <input
                    type="text"
                    id="slowo"
                    name="slowo"
                    placeholder="110011_101"
                    pattern="[01]+_[01]+"
                    required
                >
                <button type="submit">Oblicz</button>
            </form>
                
            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $slowo = $_POST["slowo"] ?? "";

                if (preg_match('/^[01]+_[01]+$/', $slowo)) {

                    $tasma = " " . $slowo . " ";
                    $glowica = 1;
                    $stan = 0;

                    while ($stan != 5) {

                        if ($stan == 0) {
                            if ($tasma[$glowica] == 'X') {
                                $glowica++;
                            }
                            else if ($tasma[$glowica] == '0') {
                                $tasma[$glowica] = 'X';
                                $stan = 1;
                            }
                            else if ($tasma[$glowica] == '1') {
                                $tasma[$glowica] = 'X';
                                $stan = 2;
                            }
                            else {
                                $glowica--;
                                $stan = 4;
                            }
                        }

                        else if ($stan == 1 || $stan == 2) {
                            $bit = ($stan == 1) ? '0' : '1';

                            // Szukamy separatora liczb
                            while ($tasma[$glowica] != '_') {
                                $glowica++;
                            }

                            $glowica++;

                            // Szukamy konca drugiej liczby
                            while ($tasma[$glowica] != ' ') {
                                $glowica++;
                            }

                            // Dopisujemy zapamietany bit
                            $tasma[$glowica] = $bit;
                            $tasma .= " ";

                            $glowica--;
                            $stan = 3;
                        }

                        else if ($stan == 3) {
                            // Powrot na poczatek
                            while ($glowica > 0) {
                                $glowica--;
                            }

                            $glowica = 1;
                            $stan = 0;
                        }

                        else if ($stan == 4) {
                            // Usuwamy znaczniki X
                            if ($tasma[$glowica] == 'X') {
                                $tasma[$glowica] = ' ';
                                $glowica--;
                            }
                            else {
                                $stan = 5;
                            }
                        }
                    }

                    // Pobieramy wynik za separatorem
                    $pozycja = strpos($tasma, '_');
                    $wynik = trim(substr($tasma, $pozycja + 1));

                    echo "<p>Wynik: _" . htmlspecialchars($wynik) . "_</p>";
                }
                else {
                    echo "<p>Błąd: podaj dwie liczby binarne oddzielone _.</p>";
                }
            }
            ?>
        </body>
    </html>