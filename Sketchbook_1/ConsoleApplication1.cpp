
#include <iostream>
#include <vector>
#include <string>
#include <cctype>
using namespace std;

class Alfabet {
private:
    vector<char> alfabetUkryty;

    void podstawianie() {
        for (int i = 0; i < 26; i++) {
            int pozycja = (i * 5 + 2) % 26;
            alfabetUkryty.push_back('A' + pozycja);
        }
    }

public:
    vector<char> alfabetJawny;

    Alfabet() {
        for (char litera = 'A'; litera <= 'Z'; litera++) {
            alfabetJawny.push_back(litera);
        }

        podstawianie();
    }

    char zamienZnak(char znak) {
        for (int i = 0; i < 26; i++) {
            if (znak == alfabetJawny[i]) {
                return alfabetUkryty[i];
            }
        }
        return znak;
    }

    char odwrocZnak(char znak) {
        for (int i = 0; i < 26; i++) {
            if (znak == alfabetUkryty[i]) {
                return alfabetJawny[i];
            }
        }
        return znak;
    }

    string odczyt(string slowo) {
        string wynik = "";

        for (char znak : slowo) {
            znak = toupper(znak);
            wynik += zamienZnak(znak);
        }

        return wynik;
    }

    string odszyfruj(string slowo) {
        string wynik = "";

        for (char znak : slowo) {
            znak = toupper(znak);
            wynik += odwrocZnak(znak);
        }

        return wynik;
    }
};

int main() {
    Alfabet alfabet;
    string slowo;
    char wybor;

    cout << "In or Out? Y/N" << endl;
    cout << "Y - szyfrowanie, N - odszyfrowanie: ";
    cin >> wybor;

    cin.ignore();

    cout << "Wprowadz tekst: ";
    getline(cin, slowo);

    if (toupper(wybor) == 'Y') {
        cout << "Zaszyfrowane: "
            << alfabet.odczyt(slowo) << endl;
    }
    else if (toupper(wybor) == 'N') {
        cout << "Odszyfrowane: "
            << alfabet.odszyfruj(slowo) << endl;
    }
    else {
        cout << "Nieprawidlowy wybor!" << endl;
    }

    return 0;
}
