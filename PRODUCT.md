# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Potvrđeno: Educa je Moodle tema koju PROJEKTRA prodaje pod vlastitim brendom. Namijenjena je korisnicima Edumy teme koji zbog nje ne mogu nadograditi Moodle, i ostalim korisnicima Moodlea. Povod je klijent PROJEKTRA-e u upravo takvoj situaciji.

Pretpostavke (nisu potvrđene):

- Kupac: administrator ili vlasnik Moodle sajta u školi, fakultetu, firmi ili akademiji. Instalira temu, postavlja brend i slaže stranice od blokova.
- Krajnji korisnici: polaznici koji traže i prolaze kurseve, te nastavnici koji ih uređuju.

## Product Purpose

Moodle tema za Moodle 4.5, 5.0 i novije, nastala kao fork teme Edumy 4.0.4 (autor Cocoon) i dalje razvijana pod brendom Educa. Uspjeh: sve funkcije originala postoje, identične ili bolje, rade na podržanim verzijama Moodlea, a dizajn je vlastiti i ljepši od originalnog.

## Positioning

Otvorena odluka. Ne tvrditi prednosti dok nisu provjerene.

## Operating Context

- Instalira se kao skup Moodle dodataka (tema, blokovi, local i report dodaci) na parent temu Boost.
- Administrator podešava temu kroz Moodle postavke i blokove kroz uređivanje stranica.

## Capabilities and Constraints

- Sve funkcije originalne teme ulaze u opseg (popis: `docs/analysis/FEATURES.md`).
- Preuzima se sve što je legalno: PHP i ugrađeni HTML pod GPL-om, uz zadržane napomene o autorstvu.
- CSS, slike, fontovi ikona i dizajn originala se ne preuzimaju; biblioteke trećih strana uzimaju se iz njihovih izvora pod njihovim licencama.
- Originalni paket nikada ne ulazi u git.
- Za sada samo nove instalacije. Alat za migraciju i import sa Edumy sajtova (sadržaj, konfiguracija, postavke) moguća je kasnija faza ako bude zainteresovanih.
- Web tekst (bosanski prvi, zatim engleski): `docs/web/`.
- Tehnički nazivi: `theme_educa`, `block_educa_*`; Form Builder je "Projektra Form Builder" (`local_projektra_formbuilder`). Nazivi "cocoon" i "ccn" ne koriste se u nazivima komponenti; autorske napomene i atribucija ostaju.
- Tuđi dodaci (Contact, coursestats, overviewstats) se ne preimenuju i ne forkuju bez potrebe; instaliraju se iz izvora njihovih autora.
- Testni Moodle server naručilac dodaje kasnije.

## Brand Commitments

- Ime proizvoda: Educa. Firma: PROJEKTRA.
- Mora biti jasno i vidljivo da je Educa fork teme Edumy, a ne djelo nastalo od nule (`NOTICE.md`).
- Nazivi "Edumy" i "Cocoon" koriste se samo u atribuciji, nikad kao dio brenda.
- Jezici firme: bosanski i engleski.

## Evidence on Hand

Nema vlastitih korisnika, referenci, mjerenja ni demo sadržaja. Ne izmišljati recenzije, brojke ni logotipe klijenata. Demo sadržaj, slike i SQL iz originalnog paketa ne koriste se.

## Product Principles

1. Legalnost prije brzine: svaki preuzeti fajl ima poznato porijeklo i licencu.
2. Parnost funkcija: ništa se ne ispušta bez izričite odluke.
3. Jedna baza koda za sve podržane verzije Moodlea.
4. Sigurnosni nedostaci iz originala se popravljaju, ne prenose.
5. Kompatibilnost se tvrdi samo za verzije na kojima su testovi stvarno prošli.

## Accessibility & Inclusion

Prijedlog, nije potvrđeno: WCAG 2.1 AA, kao i Moodle jezgro.
