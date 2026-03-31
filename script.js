//przygotuj tablice jako zmienna stala o wartosciach 2 3 16 48 97 2137 420 34 
//funkcja orzymuje tablice jako argument  nastepnie wylicza sume skladnikow tablicy
//i ja zwraca po zadeklarowaniu funkcji nalezy ja wywolac w metodzei consol log i przekazac wczesniejsza tablice 





const arr = [2, 3, 16, 48, 97, 2137, 420, 34];

function sumArray(array) {
    return array.reduce((sum, num) => sum + num, 0);
}

console.log(sumArray(arr));

//funkcja parzysta przyjmuje 1 argument który jest liczba i zwraca true jesli liczba jest parzysta a false jesli jest nieparzysta

function isEven(number) {
    return number % 2 === 0;
}

// Tabliczka mnożenia 1-100 (10x10) - komentarz opisujący kod
for (let i = 1; i <= 10; i++) { // zewnętrzna pętla dla wierszy (i od 1 do 10)
    let row = ''; // inicjalizacja pustego ciągu dla wiersza
    for (let j = 1; j <= 10; j++) { // wewnętrzna pętla dla kolumn (j od 1 do 10)
        row += (i * j).toString().padStart(4) + ' '; // obliczenie iloczynu, konwersja na string, wyrównanie i dodanie do wiersza
    } // koniec wewnętrznej pętli
    console.log(row); // wydrukowanie kompletnego wiersza w konsoli
} // koniec zewnętrznej pętli



