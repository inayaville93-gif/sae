#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include "grid.h"
#include "dico.h"

typedef struct {
    Grille* g;
    FILE* f;             
    Header h;
    int taille_min;
    int* visite;
    char* mot;
    int longueur;
    char** trouves;
    int nb_trouves;
    int capacite;
    int erreur;
} Recherche;

int deja_trouve(Recherche* r, char* mot) {
    for (int i = 0; i < r->nb_trouves; i++) {
        if (strcmp(r->trouves[i], mot) == 0) {
            return 1;
        }
    }
    return 0;
}

/* Ajoute une copie du mot à la liste des mots trouvés. */
void ajouter_trouve(Recherche* r, char* mot) {
    if (r->nb_trouves == r->capacite) {
        int nouvelle_capacite = r->capacite * 2;  /* si liste pleine on double sa taille */
        char** nouveau = realloc(r->trouves, nouvelle_capacite * sizeof(char*));
        if (nouveau == NULL) {
            r->erreur = 1;
            return;
        }
        r->trouves = nouveau;
        r->capacite = nouvelle_capacite;
    }
    char* copie = malloc(strlen(mot) + 1);
    if (copie == NULL) {
        r->erreur = 1;
        return;
    }
    strcpy(copie, mot);
    r->trouves[r->nb_trouves] = copie;
    r->nb_trouves = r->nb_trouves + 1;
}

void explorer(Recherche* r, int c, int num) {
    char* lettres = r->g->cases[c].lettres; 
    int taille = strlen(lettres);

    for (int i = 0; i < taille; i++) { /* 1. on cherche la lettre dans le dictionnaire */
        num = findSibling(r->f, r->h, num, lettres[i]);
        if (num == NONE) {
            return;
        }
        num = readCell(r->f, r->h, num).fils;
    }

    r->visite[c] = 1; /* on ajoute les lettres de la case au mot en cours */
    strcpy(r->mot + r->longueur, lettres);
    r->longueur = r->longueur + taille;

    if (r->longueur >= r->taille_min && findSibling(r->f, r->h, num, '\0') != NONE) {/*si un mot se termine ici on garde */
        if (!deja_trouve(r, r->mot)) {
            ajouter_trouve(r, r->mot);
        }
    }

    int nb_cases = r->g->hauteur * r->g->largeur; /* idem sur chaque voisine libre */
    for (int v = 0; v < nb_cases; v++) {
        if (voisines(r->g, c, v) && r->visite[v] == 0) {
            explorer(r, v, num);
        }
    }
    r->visite[c] = 0; /* on retire les lettres de la case du mot en cours */
    r->longueur = r->longueur - taille;
    r->mot[r->longueur] = '\0';
}

int main(int argc, char* argv[]) {
    if (argc == 2 && strcmp("author", argv[1]) == 0) {
        printf("Auteur: Inaya Hamdaoui\n");
        return 0;
    }
    if (argc < 5) {
        printf("Erreur d'arguments.\n");
        return 255;
    }

    int taille_min;
    if (sscanf(argv[2], "%d", &taille_min) != 1 || taille_min < 1) {
        printf("Erreur : taille minimum incorrecte.\n");
        return 255;
    }

    Grille g;
    if (lire_grille(&g, &argv[3], argc - 3) != 0) {
        printf("Erreur : grille incorrecte.\n");
        return 255;
    }

    FILE* f = fopen(argv[1], "rb");
    if (f == NULL) {
        printf("Erreur : fichier %s introuvable.\n", argv[1]);
        liberer_grille(&g);
        return 254;
    }
    Header h = readHeader(f);
    if (h.headerSize != sizeof(Header) || h.cellSize != sizeof(Cell)) {
        printf("Erreur : fichier %s incorrect.\n", argv[1]);
        fclose(f);
        liberer_grille(&g);
        return 254;
    }

    int nb_cases = g.hauteur * g.largeur;
    Recherche r;
    r.g = &g;
    r.f = f;
    r.h = h;
    r.taille_min = taille_min;
    r.visite = malloc(nb_cases * sizeof(int));
    r.mot = malloc(2 * nb_cases + 1);         /* au pire, toutes les cases sont "QU" */
    r.longueur = 0;
    r.capacite = 100;
    r.trouves = malloc(r.capacite * sizeof(char*));
    r.nb_trouves = 0;
    r.erreur = 0;

    int code_retour = 0;
    if (r.visite == NULL || r.mot == NULL || r.trouves == NULL) {
        printf("Erreur : plus de memoire.\n");
        code_retour = 253;
    } else {
        for (int i = 0; i < nb_cases; i++) {
            r.visite[i] = 0;
        }
        r.mot[0] = '\0';

        /* on essaie de commencer un mot sur chaque case ;
         * dans le dictionnaire, on part de la racine (cellule 0) */
        if (h.cellCount > 0) {
            for (int c = 0; c < nb_cases; c++) {
                explorer(&r, c, 0);
            }
        }

        if (r.erreur) {
            printf("Erreur : plus de memoire.\n");
            code_retour = 253;
        } else {
            /* affichage des mots trouvés, séparés par des espaces */
            for (int i = 0; i < r.nb_trouves; i++) {
                printf("%s", r.trouves[i]);
                if (i < r.nb_trouves - 1) {
                    printf(" ");
                }
            }
            printf("\n");
        }
    }

    /* libération mémoire */
    if (r.trouves != NULL) {
        for (int i = 0; i < r.nb_trouves; i++) {
            free(r.trouves[i]);
        }
    }
    free(r.trouves);
    free(r.mot);
    free(r.visite);
    fclose(f);
    liberer_grille(&g);
    return code_retour;
}
