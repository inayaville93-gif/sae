#pragma once
#include <stdio.h>
#define NONE -1    /* pas de fils ou pas de frère */

typedef struct noeud {
    char elem;
    int num;
    struct noeud* fils;
    struct noeud* frere;
} TrieNode;

typedef TrieNode* Trie;
Trie newTrieNode(char elem);
Trie lookupInsert(Trie* t, char x);
int insertString(Trie* t, char* s);
void freeTrie(Trie t);
int readDictionary(char* nom_fichier, Trie* t, int* nb_mots);
typedef struct {
    int headerSize;
    int wordCount;
    int cellCount;
    int cellSize;
} Header;

typedef struct {
    char elem;
    int fils;
    int frere;
} Cell;

/* Numérote les noeuds en ordre préfixe à partir de rootNumber.
 * Renvoie le nombre de noeuds. */
int setNums(Trie t, int rootNumber);

/* Recopie l'arbre dans le fichier .lex.
 * Renvoie 1 si tout va bien, 0 si le fichier ne peut pas être créé. */
int treeSave(Trie t, int nb_mots, char* nom_fichier);

/* Lit l'en-tête d'un fichier .lex ouvert. */
Header readHeader(FILE* f);

/* Lit la cellule numéro num, sans lire le reste du fichier (avec fseek). */
Cell readCell(FILE* f, Header h, int num);

/* Parmi la cellule num et ses frères, cherche celle qui contient x.
 * Renvoie son numéro, ou NONE si aucune ne contient x. */
int findSibling(FILE* f, Header h, int num, char x);

/* Cherche un mot dans le fichier .lex.*/
int lookupWord(FILE* f, Header h, char* mot);
