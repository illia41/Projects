<!DOCTYPE html>
    <html>
        <head>
            <meta charset="utf-8" lang="pl-PL"/>
            <title> Maszyny turniga</title>
        </head>
        <body>
            <a href="index.html" >Cofnij</a> <br>
            <form method="POST">
                <label for="liczba">Podaj slowo z liter A, B, C:</label>
                <input
                    type="text"
                    id="slowo"
                    name="slowo"
                >
                <button type="submit">Oblicz</button>
            </form>
            <?php
                if($_SERVER["REQUEST_METHOD"] === "POST"){
                    $slowo = $_POST["slowo"] ?? "";
                    if (preg_match('/^[ABC]+$/', $slowo)) {
                        $tasma = " ".$slowo." ";
                        $stan = 0;
                        $glowica = 1;
                        while($stan!=2){
                            if($stan == 0){
                                if ($tasma[$glowica] == "A" || $tasma[$glowica] == "B" || $tasma[$glowica] == "C" || $tasma[$glowica] == "D") {
                                    $glowica++;
                                } else {
                                    $glowica--;
                                    $stan = 1;
                                }
                            }
                            else if ($stan == 1) {
                                // Dodajemy 1 do liczby binarnej
                                if ($tasma[$glowica] == 'A') {
                                    $tasma[$glowica] = 'C';
                                    $glowica--;
                                }
                                else if ($tasma[$glowica] == 'B' ||
                                    $tasma[$glowica] == 'C' ||
                                    $tasma[$glowica] == 'D') 
                                    {
                                        $glowica--;
                                    }

                                else {
                                    $stan = 2;
                                }
                            }
                    }
                    $slowo_edit = trim($tasma);
                    echo "$slowo_edit";    
                    }
                     else {
                        echo "String zawiera niedozwolone znaki";
                    }
                }
            ?>
        </body>
    </html>