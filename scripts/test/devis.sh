#!/usr/bin/env bash
URL=http://localhost:8000/devis

# t "texte attendu" bungalow arrivee depart adultes enfants [jour]
t() {
  out=$(curl -s "$URL" \
    -d id_bungalow="$2" -d nom_client="Rakoto Andrianina" -d email="rakoto@exemple.mg" \
    -d arrivee="$3" -d depart="$4" -d adultes="$5" -d enfants="$6" -d jour="${7:-2026-12-18}")
  if echo "$out" | grep -q "$1"; then echo "OK    $2 $3 -> $4 ($5a+$6e)"
  else echo "ECHEC $2 $3 -> $4 ($5a+$6e) : attendu « $1 »"; fi
}

# Disponibilité (R2)
t "disponible"          1 2027-01-12 2027-01-15 2 0
t "Demande acceptable"  1 2027-01-08 2027-01-10 2 0
t "Demande acceptable"  1 2027-01-16 2027-01-18 2 0
t "disponible"          2 2027-02-28 2027-03-02 2 0
t "Demande acceptable"  2 2027-02-26 2027-03-01 2 0
t "Demande acceptable"  2 2027-03-08 2027-03-10 2 0
t "disponible"          3 2027-02-02 2027-02-09 2 0

# Dates (R1)
t "Date invalide"       1 2027-02-30 2027-03-02 2 0
t "passé"               1 2026-12-17 2026-12-19 2 0
t "Demande acceptable"  1 2026-12-18 2026-12-20 2 0
t "Demande acceptable"  1 2026-12-17 2026-12-19 2 0 2026-12-17   # simulation de la date du jour
t "strictement après"   1 2027-05-10 2027-05-10 2 0

# Capacité (R3) et durée / adulte (R4)
t "Capacité"            1 2027-05-10 2027-05-12 2 1
t "Demande acceptable"  1 2027-05-10 2027-05-12 1 2
t "au moins un adulte"  1 2027-05-10 2027-05-12 0 0
t "Demande acceptable"  3 2027-06-01 2027-07-01 2 0    # 30 nuits
t "30 nuits"            3 2027-06-01 2027-07-02 2 0    # 31 nuits


# R9 : fidélité selon la date du jour
t "aucune"             3 2027-02-16 2027-02-20 2 0 2025-11-05 faly@exemple.mg
t "fidélité (5 %)"     3 2027-02-16 2027-02-20 2 0 2025-11-06 faly@exemple.mg
t "997 500"            3 2027-02-16 2027-02-20 2 0 2026-09-09 faly@exemple.mg
t "fidélité (8 %)"     3 2027-02-16 2027-02-20 2 0 2026-09-10 faly@exemple.mg
t "fidélité (8 %)"     3 2027-02-16 2027-02-20 2 0 2026-12-18 "  FALY@Exemple.MG "
t "aucune"             1 2027-05-10 2027-05-12 2 0 2026-12-18 rasoa@exemple.mg