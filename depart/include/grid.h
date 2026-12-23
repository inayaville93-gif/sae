#pragma once
#define MAX_SYMBOLES 50

typedef struct {
    int nb;
    char symbole[MAX_SYMBOLES][3];
    int poids[MAX_SYMBOLES];
    int total;
} Frequences;

typedef struct {
    char lettres[3];
} Case;

typedef struct {
    int hauteur;
    int largeur;
    Case* cases;
} Grille;

int lire_frequences(char* nom_fichier, Frequences* freq);

char* tirer_symbole(Frequences* freq);

int creer_grille(Grille* g, int hauteur, int largeur);

void liberer_grille(Grille* g);

void remplir_grille(Grille* g, Frequences* freq);

void afficher_grille(Grille* g);

int lire_grille(Grille* g, char* args[], int nb_args);

int voisines(Grille* g, int a, int b);
int chercher_mot(Grille* g, char* mot, int c, int visite[], int chemin[], int etape);
