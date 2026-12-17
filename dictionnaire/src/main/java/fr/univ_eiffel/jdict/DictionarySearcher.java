package fr.univ_eiffel.jdict;

import java.io.RandomAccessFile;

public class DictionarySearcher {
    public static void main(String[] args) throws Exception {
        RandomAccessFile index = new RandomAccessFile(args[0] + ".index", "r");
        RandomAccessFile dict = new RandomAccessFile(args[0] + ".dict", "r");

        long nbWords = (index.length() - 8) / 8;      // nombre de mots dans l'index

        // test : on affiche tous les mots, dans l'ordre de l'index
        for (int i = 0; i < nbWords; i++) {
            System.out.println(lireLigne(index, dict, i));
        }

        index.close();
        dict.close();
    }

    // lit la ligne JSON du mot numéro i
    static String lireLigne(RandomAccessFile index, RandomAccessFile dict, int i) throws Exception {
        index.seek(8 + i * 8);                 // on va à la case du mot n°i dans l'index
        int start = index.readInt();          // on lit sa position
        int end = index.readInt();

        byte[] octets = new byte[end - start + 1];   // de quoi stocker la ligne
        dict.seek(start);                       // on va au début du mot dans le .dict
        dict.readFully(octets);               // on lit la ligne
        return new String(octets, "UTF-8").trim();   // on la transforme en texte
    }
}