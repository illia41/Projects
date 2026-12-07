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
                    placeholder="1011"
                    pattern="[01]+"
                    required
                >

                <p>Wybierz operację:</p>

                <input type="radio" id="a" name="operacja" value="a" required>
                <label for="a">A: Pomnóż przez 2</label>

                <input type="radio" id="b" name="operacja" value="b">
                <label for="b">B: Dodaj 1</label>

                <input type="radio" id="c" name="operacja" value="c">
                <label for="c">C: Odejmij 1</label>

                <p>
                    <button type="submit">Oblicz</button>
                </p>
            </form>

            
            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {

                $liczba = $_POST["liczba"] ?? "";
                $operacja = $_POST["operacja"] ?? "";

                if (preg_match('/^[01]+$/', $liczba  &&
    strspn($liczba, '0') != strlen($liczba)) {

                    $tasma = " " . $liczba . " ";
                    $glowica = 1;
                    $stan = 0;

                    if ($operacja == "a") {
                        // Maszyna Turinga: mnozenie przez 2
                        if ($operacja == "a") {

                            $stan = 0;

                            while ($stan != 1) {

                                if ($stan == 0) {

                                    if ($tasma[$glowica] == '0' ||
                                        $tasma[$glowica] == '1') {

                                        $glowica++;
                                    }
                                    else {
                                        $tasma[$glowica] = '0';
                                        $stan = 1;
                                    }
                                }
                            }

                            $wynik = trim($tasma);
                            echo "<p>Wynik: " . htmlspecialchars($wynik) . "</p>";
                        }
                    }
                    else if ($operacja == "b") {
                        // Maszyna Turinga: dodawanie 1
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
                    else if ($operacja == "c") {
                        // Maszyna Turinga: odejmowanie 1
                        $stan = 0;

                        while ($stan != 2) {

                            if ($stan == 0) {
                                // Szukamy konca liczby
                                if ($tasma[$glowica] == '0' ||
                                    $tasma[$glowica] == '1') {

                                    $glowica++;
                                }
                                else {
                                    $glowica--;
                                    $stan = 1;
                                }
                            }

                            else if ($stan == 1) {
                                // Odejmujemy 1
                                if ($tasma[$glowica] == '0') {
                                    $tasma[$glowica] = '1';
                                    $glowica--;
                                }
                                else if ($tasma[$glowica] == '1') {
                                    $tasma[$glowica] = '0';
                                    $stan = 2;
                                }
                                else {
                                    // Doszlismy do poczatku bez znalezienia 1
                                    // Liczba wejsciowa byla zerem
                                    $stan = 2;
                                }
                            }
                        }

                        $wynik = ltrim(trim($tasma), '0');

                        if ($wynik == '') {
                            $wynik = '0';
                        }

                        echo "<p>Wynik: " . htmlspecialchars($wynik) . "</p>";
                    }

                    // Tutaj wyswietlimy wynik
                }
                else {
                    echo "Niepoprawna liczba lub operacja.";
                }
            }
            ?>

        </body>
    </html>