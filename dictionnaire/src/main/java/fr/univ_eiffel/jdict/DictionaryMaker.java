package fr.univ_eiffel.jdict;

import javax.xml.stream.XMLInputFactory;
import javax.xml.stream.XMLStreamConstants;
import javax.xml.stream.XMLStreamReader;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import org.json.JSONObject;

public class DictionaryMaker {
    public static void main(String[] args) throws Exception {
        // on crée le reader qui va lire le XML arrivant sur l'entrée standard
        XMLStreamReader reader = XMLInputFactory.newInstance().createXMLStreamReader(System.in, "UTF-8");

        String title = ""; //stocke le mot de la page
        int ns = -1;
        String text = "";  //de la page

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
                        System.out.println(obj.toString());

                    }
                }
            }
        }
    }
}