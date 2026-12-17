package fr.univ_eiffel.jdict;

import java.io.RandomAccessFile;
import org.json.JSONObject;

public class DictionarySearcher {
    public static void main(String[] args) throws Exception {
        RandomAccessFile index = new RandomAccessFile(args[0] + ".index", "r");
        RandomAccessFile dict = new RandomAccessFile(args[0] + ".dict", "r");

        long nbWords = (index.length() - 8) / 8;      // nombre de mots dans l'index
        String word = args[1];
        boolean maj = word.equals(DictionaryMaker.normalize(word));                              // mot à chercher
        int left= 0;
        int right = (int) nbWords - 1;
        while (left <= right ){
            int mid= (left + right) / 2;
            String line = readLines(index, dict, mid);
            String title = new JSONObject(line).getString("title");
            int comp;
            if(maj){
                comp= DictionaryMaker.normalize(title).compareTo(word);
            } else {
                comp= compare(title, word);
            }

            if(comp==0){
                if (maj){
                    int i = mid;
                    while( i > 0 && DictionaryMaker.normalize(new JSONObject(readLines(index, dict, i - 1)).getString("title")).equals(word)){
                        i--;
                    }
                    while(i< nbWords && DictionaryMaker.normalize(new JSONObject(readLines(index, dict, i)).getString("title")).equals(word)){
                        System.out.println(readLines(index, dict, i));
                        i++;
                    }
                    } else {
                        System.out.println(line);
                    }
                
                break;
                
                    } else if(comp<0){
                        left = mid + 1;
                    } else {
                        right = mid - 1;
                    }
            
        }
        index.close();
        dict.close();
    }

    // lit la ligne JSON du mot numéro i
    static String readLines(RandomAccessFile index, RandomAccessFile dict, int i) throws Exception {
        index.seek(8 + i * 8);                 // on va à la case du mot n°i dans l'index
        int start = index.readInt();          // on lit sa position
        int end = index.readInt();

        byte[] octets = new byte[end - start + 1];   // de quoi stocker la ligne
        dict.seek(start);                       // on va au début du mot dans le .dict
        dict.readFully(octets);               // on lit la ligne
        return new String(octets, "UTF-8").trim();   // on la transforme en texte
    }

    static int compare(String a, String b){
        int comp= DictionaryMaker.normalize(a).compareTo(DictionaryMaker.normalize(b));
        if(comp != 0){
            return comp;
        }
        return a.compareTo(b);
    }
}