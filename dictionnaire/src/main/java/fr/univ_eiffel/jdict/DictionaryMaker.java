package fr.univ_eiffel.jdict;

import javax.xml.stream.XMLInputFactory;
import javax.xml.stream.XMLStreamConstants;
import javax.xml.stream.XMLStreamReader;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import org.json.JSONObject;
import java.io.PrintWriter;
import java.io.DataOutputStream;
import java.io.FileOutputStream;
import org.apache.commons.compress.compressors.bzip2.BZip2CompressorInputStream;

public class DictionaryMaker {
    public static void main(String[] args) throws Exception {
        // on crée le reader qui va lire le XML arrivant sur l'entrée standard
        BZip2CompressorInputStream decompressed = new BZip2CompressorInputStream(System.in, true);
        XMLStreamReader reader = XMLInputFactory.newInstance().createXMLStreamReader(decompressed, "UTF-8");        
        PrintWriter out = new PrintWriter(args[1] + ".dict", "UTF-8");
        long position = 0;

        JSONObject header = new JSONObject();
        header.put("description", "definition file");
        header.put("language",args[0]);
        String lineHeader = header.toString() + "\n";
        out.print(lineHeader);
        position = position + lineHeader.getBytes("UTF-8").length;

        String title = ""; //stocke le mot de la page
        int ns = -1;
        String text = "";  //de la page
        List<Entry> entries = new ArrayList<>();

        while (reader.hasNext()) {
            int event = reader.next();     // le reader avance d'un cran tant qu'il y a qql chose a lire

            if (event == XMLStreamConstants.START_ELEMENT && "title".equals(reader.getLocalName())) {
                title = reader.getElementText(); //on garde le mot de la page
            }
            if (event == XMLStreamConstants.START_ELEMENT && "text".equals(reader.getLocalName())) {
                text = reader.getElementText(); //on garde le texte de la page
            }
            if (event == XMLStreamConstants.START_ELEMENT && "ns".equals(reader.getLocalName())) {
                ns = Integer.parseInt(reader.getElementText()); //on garde le numero 
            }
            if (event == XMLStreamConstants.END_ELEMENT && "page".equals(reader.getLocalName())) {
                if (ns == 0) { //si c'est un mot du dictionnaire
                    String[] lines = text.split("\n"); 
                    boolean inFrench = false; 
                    String type = "";

                    Map<String, List<String>> definitions = new HashMap<>();
                    for (String line : lines){
                        if (line.startsWith("== ")){
                            inFrench = line.contains("{{langue|fr}}");
                            }
                            if (line.startsWith("===")){
                                if (line.contains("{{S|") && line.contains("|fr")){
                                    int start = line.indexOf("{{S|") + 4;
                                    int end = line.indexOf("|", start);
                                    type = line.substring(start, end);
                                } else{
                                    type = "";
                                }
                            }

                        if (line.startsWith("#") && !line.startsWith("#*") && !line.startsWith("#:") && inFrench && !type.isEmpty()) { //si c'est une définition car une def starts with #, #* exemple et #: notes
                            String def = line.substring(2);
                            if (!definitions.containsKey(type)) {
                                definitions.put(type, new ArrayList<>());
                            }
                            definitions.get(type).add(def);
                        }
                        
                    }
                    if (!definitions.isEmpty()){
                        JSONObject obj = new JSONObject();
                        obj.put("title", title);
                        obj.put("definitions", definitions);
                        String line = obj.toString() + "\n";
                        long start = position;
                        out.print(line);
                        position += line.getBytes("UTF-8").length;
                        entries.add(new Entry(title, start, position - 1));
                    }
                }
            }
        }
        entries.sort((a,b) ->{ //on trie les mots dabord avec accents et en maj et apres on departage noramlement
            int comp = normalize(a.title()).compareTo(normalize(b.title()));
            if(comp != 0){
                return comp;
            }
            return a.title().compareTo(b.title());
        });
        
        DataOutputStream index = new DataOutputStream(new FileOutputStream(args[1] + ".index"));
        index.writeBytes("DICTINDX");
        for(Entry entry : entries){
            index.writeInt((int) entry.start()); //debut du mot
            index.writeInt((int) entry.end()); //fin du mot
        }
        index.close();
        out.close();

    }



    static String normalize(String word){
        String with = "àâäéèêëîïôöùûüÿç";
        String without = "aaaeeeeiioouuuyc";
        String result ="";
        for (int i = 0; i < word.length(); i++){
            char c = Character.toLowerCase(word.charAt(i));
            int pos = with.indexOf(c);
            if (pos != -1) {
                c = without.charAt(pos);
            }
            result += c;
        }
        return result.toUpperCase().replace("Œ", "OE").replace("Æ", "AE");
    }
}