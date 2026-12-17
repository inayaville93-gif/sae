# sae
# Java (module L1 bis)

Auteur : Inaya Hamdaoui

## Ce que fait le module
Le module crée un dictionnaire de définitions à partir du dump du Wiktionnaire en français.
Il prend les définitions françaises de mots et les range par type (nom, verbe, etc..) et les enregistre dans un fichier de définitions et crée un index trié pour retrouver efficacement un mot.


## Compiler
```
mvn package
```

## Utilisation

Pour créer le dictionnaire (fichiers definition.dict et definitions.index) à partir du dump compressé :

cat frwiktionary-latest-pages-articles.xml.bz2 | java -cp target/jdict.jar fr.univ_eiffel.jdict.DictionaryMaker fr definitions

Pour chercher un mot :

java -cp target/jdict.jar fr.univ_eiffel.jdict.DictionarySearcher definitions plage

Chercher toutes les variantes d'une forme normalisée (en majuscules, sans accents) : 

java -cp target/jdict.jar fr.univ_eiffel.jdict.DictionarySearcher definitions CONGRES

Pour extraire la liste des mots normalisés (pour le moteur de jeu en C) :

java -cp target/jdict.jar fr.univ_eiffel.jdict.NormalizedExtractor definitions > words.txt

Un extrait de dump est fourni pour les tests : `exemples/petit.xml.bz2`.

## Fonctionnement
Lecture du dump : 
Le fichier est décompressé au fur et à mesure puis lu avec l'API StAX, page par page.
Les pages de l'espace de noms 0 (`<ns>0</ns>`) sont gardées.

Extraction des définitions : dans le texte de chaque page, on garde la section `== {{langue|fr}} ==`.
Le type de mot est lu dans les sous-titres de la forme `=== {{S|nom|fr}} ===`.
Une définition est une ligne qui commence par `#`, mais les exemples eux commencent par (`#*`) et les notes par (`#:`) sont ignorés.

Fichier de définitions (`.dict`) :
La première ligne est une en-tête JSON (description et langue), puis chaque mot est écrit sur une ligne JSON tel que {"title":"plage","definitions":{"nom":["..."],"verbe":["..."]}}
Le JSON est fait avec la bibliothèque org.json.

Index (`.index`) :
Il commence par DICTINDX, puis contient pour chaque mot la position du premier et du dernier octect de sa ligne dans le .dict. Les mots sont triés d'abord par la forme normalisée (maj, sans accents) ppuis par ordre normal de base.

Recherche : 
DictionarySearcher cherche le mot par dichotomie dans l'index, et lit seulement la ligne utile du `.dict` grâce à RandomAccessFile.
Si le mot est écrit en majuscules, il affiche tous les mots qui ont cette forme normalisée.

## Fonctionnalités réalisées / non réalisées

Réalisées :
- création du fichier de définitions et de son index (`DictionaryMaker`) ;
- recherche exacte et recherche par forme normalisée (`DictionarySearcher`) ;
- extraction des formes normalisées (`NormalizedExtractor`).

Non réalisées :
- table de fréquences des lettres (`CharTableMaker`) ;
- interface interactive (`InteractiveUI`) ;
- sortie au format YAML ;
- compression zlib du fichier de définitions ;
- Wiktionnaire anglais.