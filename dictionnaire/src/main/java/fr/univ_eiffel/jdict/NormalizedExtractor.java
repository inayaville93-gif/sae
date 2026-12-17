package fr.univ_eiffel.jdict;

import java.io.RandomAccessFile;
import org.json.JSONObject;

public class NormalizedExtractor {

    public static void main(String[] args) throws Exception {

        RandomAccessFile index = new RandomAccessFile(args[0] + ".index", "r");
        RandomAccessFile dict = new RandomAccessFile(args[0] + ".dict", "r");
        long nbWords = (index.length() - 8) / 8;
        String previous = "";

        for (int i = 0; i < nbWords; i++) {
            String line = DictionarySearcher.readLines(index, dict, i);  
            String title = new JSONObject(line).getString("title");
            String normalized = DictionaryMaker.normalize(title);
            
            if (!normalized.equals(previous)) {
                System.out.println(normalized);
                previous = normalized;
            }
        }

        index.close();
        dict.close();
    }
}